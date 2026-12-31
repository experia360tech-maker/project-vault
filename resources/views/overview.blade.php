<div class="row title">
    <div class="grow">
        <div class="eyebrow">{{ $active?'Parent project':now('Asia/Kolkata')->format('l, j F Y') }}</div>
        <h1>{{ $active?$parents[$active]['name']:'Dashboard' }}</h1>

    </div>
    @unless($readOnly)
    @if(!$active)<a class="action" href="{{ route('parent.create') }}"><svg><use href="#folder"/></svg>New parent</a>@endif
    @endunless
    @if(isset($parents[$active]['github']))<a class="action" href="{{ $parents[$active]['github'] }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>@endif
    @unless($readOnly)
    @if($active)<a class="action" href="{{ route('parent.edit',$active) }}">Edit parent</a>@endif
    @endunless
    @unless($readOnly)
    <a class="action primary" href="{{ route('website.create',['group'=>$active]) }}"><svg><use href="#plus"/></svg>Add website</a>
    @endunless
</div>
@if($active && ($parents[$active]['notes']??null)!==null)
<details class="project-notes"><summary>Parent notes</summary><div>{{ $parents[$active]['notes'] }}</div></details>
@endif
@if(!$active)
<div class="stats" role="group" aria-label="Vault totals">
    @foreach([['folder','Parent projects',count($parents)],['globe','Websites',count($projects)],['key','Role logins',$logins]] as [$icon,$title,$total])
    <div class="stat"><svg><use href="#{{ $icon }}"/></svg><div><strong>{{ $total }}</strong><small>{{ $title }}</small></div></div>
    @endforeach
</div>
@endif
<dialog id="notifications" aria-labelledby="notice-heading">
    <form method="dialog" class="row"><h2 class="grow" id="notice-heading">Notifications</h2><button>Close</button></form>
    <p>{{ $active?$parents[$active]['name']:'All projects' }} · Renewals within 30 days and overdue items</p>
@if(count($reminders))
<section class="renewals">
    <h2><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 17h16l-2-4V9a6 6 0 0 0-12 0v4zM10 20q2 2 4 0"/></svg>Expiry reminders ({{ count($reminders) }})</h2>
    @foreach($reminders as $reminder)
    <a class="row" href="{{ $reminder['url'] }}">
        <span class="grow">{{ $reminder['name'] }} · {{ $reminder['label'] }}</span>
        <time datetime="{{ $reminder['date'] }}">{{ $reminder['date'] }}</time>
        <b @class(['urgent'=>$reminder['days']<=7])>{{ match(true) {
            $reminder['days']<0 => 'Expired',
            $reminder['days']===0 => 'Expires today',
            $reminder['days']===1 => 'Expires tomorrow',
            default => 'Expires in '.$reminder['days'].' days',
        } }}</b>
    </a>
    @endforeach
</section>
@endif
<h3>Backend alerts</h3>
<div id="failures">Checking saved results…</div>
</dialog>
<div class="insights">
    <section class="coverage">
        <div id="ring"><strong></strong></div>
        <div class="grow"><h2>Login coverage</h2><small id="coverage"></small></div>
    </section>
    <section class="deployments">
        <h2>Deployment links</h2>
        @foreach(['Frontend','Backend'] as $label)
        <div><span>{{ $label }}</span><progress aria-label="{{ $label }} URLs"></progress><b></b></div>
        @endforeach
    </section>
</div>
@include('monitor')
<div class="sites">
    <div class="row toolbar">
        <h2 class="grow">Websites <span id="count"></span></h2>
        <label class="search"><svg><use href="#search-icon"/></svg>
        <input id="search" type="search" placeholder="{{ $readOnly?'Search websites or roles…':'Search websites or logins…' }}" aria-label="Search websites, branches or logins"></label>
    </div>
    <div class="row filters">
        <select id="health" aria-label="Filter by backend status">
            <option value="">All statuses</option>
            @foreach(['Online','Failed','Pending','Unchecked','Not configured'] as $state)
            <option>{{ $state }}</option>
            @endforeach
        </select>
        <select id="access" aria-label="Filter by login availability">
            <option value="">All logins</option><option value="yes">Has logins</option><option value="no">No logins</option>
        </select>
        <select id="sort" aria-label="Sort websites">
            <option value="name">Name A–Z</option><option value="reverse">Name Z–A</option>
            <option value="logins">Most logins</option><option value="expiry">Next expiry</option>
        </select>
        <button id="reset">Reset</button>
        <div class="row modes">
            <button data-mode="list" aria-label="List view" title="List view"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
            <button data-mode="grid" aria-label="Grid view" title="Grid view"><svg><use href="#grid"/></svg></button>
        </div>
    </div>
    <div id="records">
    <div class="columns headings"><span>Website</span><span>Frontend</span><span>Backend</span><span>Logins</span><span>Actions</span></div>
    @foreach($projects as $project)
    @php($groupKey=App\Vault::groupKey($project))
    @continue($active && $groupKey!==$active)
    <section class="card" data-expiry="{{ min($project['domain_expiry']??'9999-12-31',$project['hosting_expiry']??'9999-12-31') }}" data-site="{{ $project['id'] }}">
        <div class="columns">
            <div class="row identity">
                <span class="tile">{{ mb_strtoupper(mb_substr($project['name'],0,2)) }}</span>
                <div class="grow"><strong>{{ $project['name'] }}</strong><small>{{ $parents[$groupKey]['name'] }}</small>
                @if(isset($project['github']))<a class="repo" href="{{ $project['github'] }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>@endif
                </div>
            </div>
            @foreach(['frontend','backend'] as $side)
            <div class="deployment">
                <span class="mobile">{{ ucfirst($side) }}</span>
                @if(!empty($project[$side]['url']))
                <a href="{{ $project[$side]['url'] }}" data-launch @if(!$readOnly && $side==='frontend' && ($project['auto_wake']??true)) data-auto-wake @endif title="{{ $project[$side]['url'] }}" target="_blank" rel="noopener noreferrer">{{ parse_url($project[$side]['url'],PHP_URL_HOST) }} ↗</a>
                @if(!empty($project[$side]['platform']))<small>{{ $project[$side]['platform'] }}</small>@endif
                @else
                @unless($readOnly)
                <a class="missing" href="{{ route('website.edit',$project['id']) }}#{{ $side }}">＋ Add URL</a>
                @else
                <small>Not configured</small>
                @endunless
                @endif
                @if(!empty($project[$side]['branch']))<small>{{ $project[$side]['branch'] }}</small>@endif
                @if(isset($project[$side.'_github']))<a class="repo" href="{{ $project[$side.'_github'] }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>@endif
                @if($side==='backend')
                <div class="api-controls">
                    <button type="button" class="api-result" title="View last 10 checks">Loading…</button>
                    @unless($readOnly)
                    <button type="button" class="wake-one" disabled>Wake up</button>
                    @endunless
                </div>
                @endif
            </div>
            @endforeach
            <button class="logins" aria-expanded="false" aria-controls="roles-{{ $loop->index }}" aria-label="Toggle logins for {{ $project['name'] }}">
                <svg><use href="#key"/></svg>{{ count($project['accounts']) }}<span>⌄</span>
            </button>
            <div class="site-actions">
                <a class="edit" title="View details" aria-label="View {{ $project['name'] }} details" href="{{ route('website.show',$project['id']) }}"><svg><use href="#eye-icon"/></svg></a>
                @unless($readOnly)
                <a class="edit" title="Edit website" aria-label="Edit {{ $project['name'] }}" href="{{ route('website.edit',$project['id']) }}"><svg><use href="#edit-icon"/></svg></a>
                @endunless
            </div>
        </div>
        @if(isset($project['notes']))
        <details class="project-notes"><summary>Website notes</summary><div>{{ $project['notes'] }}</div></details>
        @endif
        <div id="roles-{{ $loop->index }}" class="roles" hidden>
            @foreach($project['accounts'] as $key=>$item)
            <div class="row login-row">
                <div class="grow"><b>{{ $item['role'] }}</b><span class="identifier">{{ $item['login']??'' }}</span></div>
                @unless($readOnly)
                @include('copy-actions',['websiteId'=>$project['id']])
                @endunless
                @unless($readOnly)
                <a class="edit" title="Edit login" aria-label="Edit {{ $item['role'] }} login" href="{{ route('role.edit',[$project['id'],$key]) }}"><svg><use href="#edit-icon"/></svg></a>
                @endunless
            </div>
            @endforeach
            @unless($readOnly)
            <a class="action" href="{{ route('role.create',$project['id']) }}">＋ Add role</a>
            @endunless
        </div>
    </section>
    @endforeach
    </div>
    <div id="empty" hidden>
        <svg aria-hidden="true"><use href="#globe"/></svg>
        <h2>{{ ($active?$parents[$active]['count']:count($projects))?'No matches':'No websites yet' }}</h2>
        <p>{{ ($active?$parents[$active]['count']:count($projects))?'Try another website, branch or login.':'Add a website to track its deployments and logins here.' }}</p>
    </div>
</div>
<script>
document.querySelectorAll('[data-launch]').forEach(link => {
    link.addEventListener('click', () => toggleRoles(link.closest('.card').querySelector('.logins'), true))
})
const search = document.querySelector('#search')
function toggleRoles(button, open) {
    document.getElementById(button.getAttribute('aria-controls')).hidden = !open
    button.setAttribute('aria-expanded', String(open))
}
document.querySelectorAll('.logins').forEach(button => {
    button.onclick = () => toggleRoles(button, button.getAttribute('aria-expanded') !== 'true')
})
</script>
@include('website-list')
