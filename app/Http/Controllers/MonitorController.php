<?php

namespace App\Http\Controllers;

use App\BackendMonitor;
use App\Vault;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    public function __construct(private Vault $vault, private BackendMonitor $monitor) {}

    private function selected(Request $request): array
    {
        $data = $request->validate(['scope' => 'required|in:all,parent,site', 'key' => 'required_unless:scope,all|nullable|string|max:80']);
        $projects = $this->vault->all();
        if ($data['scope'] === 'all') {
            return $projects;
        }
        $sites = array_filter($projects, fn (array $site): bool => ($data['scope'] === 'site' ? $site['id'] : Vault::groupKey($site)) === $data['key']);
        abort_unless($sites || ($data['scope'] === 'parent' && isset($this->vault->groups($projects)[$data['key']])), 404);

        return $sites;
    }

    public function run(Request $request): JsonResponse
    {
        $mode = $request->validate(['mode' => 'required|in:wake,check,launch'])['mode'];
        $sites = $this->selected($request);
        if ($mode === 'launch') {
            abort_unless($request->input('scope') === 'site' && (reset($sites)['auto_wake'] ?? true), 422);
        }
        $count = $this->monitor->request($sites, $mode);

        return response()->json(['queued' => $count, 'sites' => $this->monitor->status($sites)]);
    }

    public function status(Request $request): JsonResponse
    {
        return response()->json(['sites' => $this->monitor->status($this->selected($request))]);
    }

    public function schedule(Request $request, string $group): RedirectResponse
    {
        abort_unless(isset($this->vault->groups($this->vault->all())[$group]), 404);
        $data = $request->validate(['enabled' => 'sometimes|boolean', 'days' => 'required_if:enabled,1|array|max:7', 'days.*' => 'integer|between:1,7|distinct', 'times' => 'required|array|max:4', 'times.*' => 'nullable|date_format:H:i', 'times.0' => 'required']);
        $this->monitor->schedule($group, ['enabled' => $request->boolean('enabled'), 'days' => array_map('intval', array_values($data['days'] ?? [])), 'times' => array_values(array_unique(array_filter($data['times'])))]);

        return to_route('projects', ['group' => $group])->with('message', 'Schedule saved.');
    }
}
