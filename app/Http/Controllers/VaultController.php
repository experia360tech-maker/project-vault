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
    public function unlock(Request $request, Vault $vault): RedirectResponse
    {
        $owner = $vault->owner();
        $password = $request->input('password');
        $email = $request->input('email');
        if (! is_string($email) || strcasecmp($email, $owner['email']) !== 0 || ! $owner['hash'] || ! is_string($password) || strlen($password) > 72 || ! Hash::check($password, $owner['hash'])) {
            return to_route('home')->withErrors(['password' => 'Incorrect email or password.']);
        }
        $request->session()->regenerate();
        $request->session()->put('owner', $owner['fingerprint']);

        return to_route('projects');
    }

    public function lock(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }

    public function index(Request $request, Vault $vault, ?string $id = null, ?string $account = null): View
    {
        $projects = $vault->all();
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

        $schedule = $active && $page === 'projects' ? app(BackendMonitor::class)->settings($active) : null;

        return view('vault', compact('schedule', 'projects', 'parents', 'page', 'id', 'site', 'account', 'active', 'logins'));
    }

    public function parent(Request $request, Vault $vault, ?string $id = null): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:80', 'version' => 'required|integer|min:0']);
        $parents = $vault->groups($vault->all());
        abort_if($id !== null && ! isset($parents[$id]), 404);
        foreach ($parents as $key => $group) {
            if ($key !== $id && mb_strtolower($group['name']) === mb_strtolower($data['name'])) {
                return back()->withErrors(['name' => 'This parent already exists.'])->withInput();
            }
        }
        $key = $id ?? (string) Str::uuid();
        $vault->writeGroup($key, $data['name'], (int) $data['version']);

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
        $rules = ['parent_id' => 'sometimes|required|string|max:64', 'parent' => 'sometimes|required|string|max:80', 'name' => 'required|string|max:120', 'accounts' => 'sometimes|array|max:40', 'accounts.*' => 'array:role,login,password,clear', 'accounts.*.role' => 'required|string|max:60', 'accounts.*.login' => 'required|string|max:180', 'accounts.*.password' => 'nullable|string|max:500', 'accounts.*.clear' => 'sometimes|accepted'];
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
            return to_route($id ? 'website.edit' : 'website.create', $id ? [$id] : [])->withErrors($validator)->withInput($request->only('name', 'frontend', 'backend', 'parent_id', 'version', 'auto_wake', 'scheduled', 'health_path'));
        }
        $data = $validator->validated();
        $current = $id ? $vault->find($id) : [];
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
