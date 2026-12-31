<?php

namespace App\Http\Controllers;

use App\BackendMonitor;
use App\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VaultController extends Controller
{
    private const GITHUB_RULES = ['nullable', 'string', 'max:255', 'regex:~\Ahttps://github\.com/[a-z0-9][a-z0-9-]*/(?!\.{1,2}/?\z)[a-z0-9_.-]+/?\z~i'];

    private const PROJECT_RULES = [
        'github' => self::GITHUB_RULES,
        'domain_expiry' => 'nullable|date_format:Y-m-d',
        'hosting_expiry' => 'nullable|date_format:Y-m-d',
    ];

    public function unlock(Request $request, Vault $vault): RedirectResponse
    {
        $account = $vault->owner();
        $password = $request->input('password');
        $email = $request->input('email');
        $viewer = is_string($email) && strcasecmp($email, $account['email']) !== 0;
        if ($viewer) {
            $account = $vault->viewer();
        }
        if (! $account || ! is_string($email) || strcasecmp($email, $account['email']) !== 0 || ! $account['hash'] || ! is_string($password) || strlen($password) > 72 || ! Hash::check($password, $account['hash'])) {
            return to_route('home')->withErrors(['password' => 'Incorrect email or password.']);
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put($viewer ? 'viewer' : 'owner', $account['fingerprint']);

        return to_route('projects');
    }

    public function updateViewerAccess(Request $request, Vault $vault): RedirectResponse
    {
        $request->validate(['blocked' => 'required|boolean']);
        $blocked = $request->boolean('blocked');
        $vault->setViewerBlocked($blocked);

        return to_route('projects')->with('message', $blocked ? 'Viewer blocked. Existing sessions revoked.' : 'Viewer unblocked. They can sign in again.');
    }

    public function lock(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }

    public function index(Request $request, Vault $vault, ?string $id = null, ?string $account = null): View
    {
        $readOnly = $request->attributes->get('read_only');
        $projects = $vault->all();
        if ($readOnly) {
            foreach ($projects as $index => $project) {
                $projects[$index]['accounts'] = array_map(
                    fn (array $account): array => ['role' => $account['role']],
                    $project['accounts']
                );
            }
        }
        $parents = $vault->groups($projects);
        $page = explode('.', $request->route()->getName())[0];
        $active = $request->query('group');
        if ($active !== null) {
            abort_unless(is_string($active) && isset($parents[$active]), 404);
        }
        $site = null;
        if ($id && $page === 'parent') {
            abort_unless(isset($parents[$id]), 404);
            $active = $id;
        } elseif ($id) {
            $site = collect($projects)->firstWhere('id', '===', $id);
            abort_unless($site, 404);
            $active = Vault::groupKey($site);
            if ($account !== null) {
                abort_unless(isset($site['accounts'][$account]), 404);
            }
        }
        $logins = collect($projects)->sum(fn (array $project): int => count($project['accounts']));

        $schedule = ! $readOnly && $active && $page === 'projects' ? app(BackendMonitor::class)->settings($active) : null;

        $reminders = [];
        if ($page === 'projects') {
            $today = now('Asia/Kolkata')->startOfDay();
            $cutoff = $today->copy()->addDays(30)->toDateString();
            foreach (['parent' => $parents, 'website' => $projects] as $type => $items) {
                foreach ($items as $key => $item) {
                    $group = $type === 'parent' ? $key : Vault::groupKey($item);
                    if ($active !== null && $active !== $group) {
                        continue;
                    }
                    foreach (['domain_expiry' => 'Domain', 'hosting_expiry' => 'Hosting'] as $field => $label) {
                        $date = $item[$field] ?? null;
                        if ($date && $date <= $cutoff) {
                            $days = (int) $today->diffInDays($today->copy()->setDateFrom($date), false);
                            $reminders[] = [
                                'date' => $date, 'days' => $days, 'label' => $label, 'name' => $item['name'],
                                'url' => $readOnly
                                    ? ($type === 'parent' ? route('projects', ['group' => $key]) : route('website.show', $item['id']))
                                    : route($type.'.edit', $type === 'parent' ? $key : $item['id']),
                            ];
                        }
                    }
                }
            }
            $reminders = collect($reminders)->sortBy('date');
        }

        $viewerAccess = ! $readOnly && $page === 'projects' ? $vault->viewerAccess() : null;

        return view('vault', compact('viewerAccess', 'readOnly', 'reminders', 'schedule', 'projects', 'parents', 'page', 'id', 'site', 'account', 'active', 'logins'));
    }

    public function parent(Request $request, Vault $vault, ?string $id = null): RedirectResponse
    {
        $data = $request->validate(self::PROJECT_RULES + ['notes' => 'nullable|string|max:5000', 'name' => 'required|string|max:80', 'version' => 'required|integer|min:0']);
        $parents = $vault->groups($vault->all());
        abort_if($id !== null && ! isset($parents[$id]), 404);
        foreach ($parents as $key => $group) {
            if ($key !== $id && mb_strtolower($group['name']) === mb_strtolower($data['name'])) {
                return back()->withErrors(['name' => 'This parent already exists.'])->withInput();
            }
        }
        $key = $id ?? (string) Str::uuid();
        $notes = array_key_exists('notes', $data) ? $data['notes'] : ($parents[$key]['notes'] ?? null);
        $details = array_intersect_key($data + ($parents[$key] ?? []), self::PROJECT_RULES);
        $vault->writeGroup($key, $data['name'], (int) $data['version'], $notes, $details);

        return to_route('projects', ['group' => $key])->with('message', 'Parent saved.');
    }

    public function role(Request $request, Vault $vault, string $id, ?string $account = null): RedirectResponse
    {
        $site = $vault->find($id);
        abort_if($account !== null && ! isset($site['accounts'][$account]), 404);
        $data = $request->validate(['version' => 'required|integer|min:1', 'role' => 'required|string|max:60', 'login' => 'required|string|max:180', 'password' => 'nullable|string|max:500', 'clear' => 'sometimes|accepted', 'remove' => 'sometimes|accepted']);
        if (isset($data['remove']) && $account) {
            unset($site['accounts'][$account]);
        } else {
            $password = isset($data['clear']) ? null : ($data['password'] ?? $site['accounts'][$account]['password'] ?? null);
            $site['accounts'][$account ?? (string) Str::uuid()] = ['role' => $data['role'], 'login' => $data['login'], 'password' => $password];
        }
        unset($site['version'],$site['id']);
        $vault->save($id, $site, (int) $data['version']);

        return to_route('website.edit', $id)->with('message', 'Logins updated.');
    }

    public function save(Request $request, Vault $vault, ?string $id = null): RedirectResponse
    {
        $details = self::PROJECT_RULES + ['frontend_github' => self::GITHUB_RULES, 'backend_github' => self::GITHUB_RULES];
        $rules = $details + ['notes' => 'nullable|string|max:5000', 'parent_id' => 'sometimes|required|string|max:64', 'parent' => 'sometimes|required|string|max:80', 'name' => 'required|string|max:120', 'accounts' => 'sometimes|array|max:40', 'accounts.*' => 'array:role,login,password,clear', 'accounts.*.role' => 'required|string|max:60', 'accounts.*.login' => 'required|string|max:180', 'accounts.*.password' => 'nullable|string|max:500', 'accounts.*.clear' => 'sometimes|accepted'];
        foreach (['frontend', 'backend'] as $side) {
            $rules[$side] = 'sometimes|array:url,branch,platform';
            $rules[$side.'.url'] = 'nullable|string|url:http,https|max:2048';
            $rules[$side.'.branch'] = $rules[$side.'.platform'] = 'nullable|string|max:120';
        }
        $rules['health_path'] = ['sometimes', 'required', 'string', 'max:160', 'regex:~\A/(?:[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*)?\z~'];
        $rules['auto_wake'] = 'sometimes|boolean';
        $rules['scheduled'] = 'sometimes|boolean';
        if ($id) {
            $rules['version'] = 'required|integer|min:1';
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return to_route($id ? 'website.edit' : 'website.create', $id ? [$id] : [])->withErrors($validator)->withInput($request->only('github', 'frontend_github', 'backend_github', 'domain_expiry', 'hosting_expiry', 'notes', 'name', 'frontend', 'backend', 'parent_id', 'version', 'auto_wake', 'scheduled', 'health_path'));
        }
        $data = $validator->validated();
        $current = $id ? $vault->find($id) : [];
        $data += array_intersect_key($current, $details);
        if (! array_key_exists('notes', $data)) {
            $data['notes'] = $current['notes'] ?? null;
        }
        foreach (['auto_wake', 'scheduled', 'health_path'] as $option) {
            $data[$option] ??= $current[$option] ?? ($option === 'health_path' ? '/api/v1/health' : true);
        }
        if (isset($data['parent_id'])) {
            $groups = $vault->groups($vault->all());
            abort_unless(isset($groups[$data['parent_id']]), 422);
            $data['parent'] = $groups[$data['parent_id']]['name'];
        } elseif (isset($current['parent_id'])) {
            $data['parent_id'] = $current['parent_id'];
        }
        $data['parent'] ??= $current['parent'] ?? 'General';
        $existing = $current['accounts'] ?? [];
        $accounts = isset($data['accounts']) ? [] : $existing;
        foreach ($data['accounts'] ?? [] as $key => $account) {
            $known = isset($existing[$key]);
            $password = isset($account['clear']) ? null : ($account['password'] ?? $existing[$key]['password'] ?? null);
            $accounts[$known ? $key : (string) Str::uuid()] = ['role' => $account['role'], 'login' => $account['login'], 'password' => $password];
        }
        $data['accounts'] = $accounts;
        unset($data['version']);
        $key = $id ?? (string) Str::uuid();
        $vault->save($key, $data, $id ? $request->integer('version') : null);

        if (! $id && isset($data['parent_id'])) {
            return to_route('website.edit', $key)->with('message', 'Website created. You can now add role logins.');
        }

        return to_route('projects')->with('message', 'Website saved.');
    }

    public function delete(Request $request, Vault $vault, string $id): RedirectResponse
    {
        $vault->delete($id, $request->integer('version'));

        return to_route('projects')->with('message', 'Project deleted.');
    }

    public function reveal(Vault $vault, string $id, string $account): JsonResponse
    {
        $password = $vault->find($id)['accounts'][$account]['password'] ?? null;
        abort_if($password === null, 404);

        return response()->json(compact('password'));
    }
}
