<div class="row title">
    <div class="grow">
        <div class="eyebrow">{{ $active?'Parent project':now('Asia/Kolkata')->format('l, j F Y') }}</div>
        <h1>{{ $active?$parents[$active]['name']:'Dashboard' }}</h1>

    </div>
    @if(!$active)<a class="action" href="{{ route('parent.create') }}"><svg><use href="#folder"/></svg>New parent</a>@endif
    @if(isset($parents[$active]['github']))<a class="action" href="{{ $parents[$active]['github'] }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>@endif
    @if($active)<a class="action" href="{{ route('parent.edit',$active) }}">Edit parent</a>@endif
    <a class="action primary" href="{{ route('website.create',['group'=>$active]) }}"><svg><use href="#plus"/></svg>Add website</a>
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
@include('monitor')
<div class="sites">
    <div class="row toolbar">
        <h2 class="grow">Websites <span id="count"></span></h2>
        <label class="search"><svg><use href="#search-icon"/></svg>
        <input id="search" type="search" placeholder="Search websites or logins…" aria-label="Search websites, branches or logins"></label>
    </div>
    <div class="columns headings"><span>Website</span><span>Frontend</span><span>Backend</span><span>Logins</span><span></span></div>
    @foreach($projects as $project)
    @php($groupKey=App\Vault::groupKey($project))
    @continue($active && $groupKey!==$active)
    <section class="card" data-site="{{ $project['id'] }}">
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
                <a href="{{ $project[$side]['url'] }}" data-launch @if($side==='frontend' && ($project['auto_wake']??true)) data-auto-wake @endif title="{{ $project[$side]['url'] }}" target="_blank" rel="noopener noreferrer">{{ $project[$side]['platform']??parse_url($project[$side]['url'],PHP_URL_HOST) }} ↗</a>
                @else
                <a class="missing" href="{{ route('website.edit',$project['id']) }}#{{ $side }}">＋ Add URL</a>
                @endif
                @if(!empty($project[$side]['branch']))<small>{{ $project[$side]['branch'] }}</small>@endif
                @if(isset($project[$side.'_github']))<a class="repo" href="{{ $project[$side.'_github'] }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>@endif
                @if($side==='backend')
                <div class="api-controls">
                    <button type="button" class="api-result" title="View last 10 checks">Loading…</button>
                    <button type="button" class="wake-one" disabled>Wake up</button>
                </div>
                @endif
            </div>
            @endforeach
            <button class="logins" aria-expanded="false" aria-controls="roles-{{ $loop->index }}" aria-label="Toggle logins for {{ $project['name'] }}">
                <svg><use href="#key"/></svg>{{ count($project['accounts']) }}<span>⌄</span>
            </button>
            <a class="edit" title="Edit website" aria-label="Edit {{ $project['name'] }}" href="{{ route('website.edit',$project['id']) }}"><svg><use href="#edit-icon"/></svg></a>
        </div>
        @if(isset($project['notes']))
        <details class="project-notes"><summary>Website notes</summary><div>{{ $project['notes'] }}</div></details>
        @endif
        <div id="roles-{{ $loop->index }}" class="roles" hidden>
            @foreach($project['accounts'] as $key=>$item)
            <div class="row login-row">
                <div class="grow"><b>{{ $item['role'] }}</b><span class="identifier">{{ $item['login'] }}</span></div>
                <div class="copy-actions">
                    <button type="button" class="copy" data-copy="login">
                        <svg><use href="#copy"/></svg>Copy {{ str_contains($item['login'],'@')?'email':'username' }}
                    </button>
                    @if(isset($item['password']))
                    <button type="button" class="copy primary" data-copy="password" data-url="{{ route('reveal',[$project['id'],$key]) }}">
                        <svg><use href="#copy"/></svg>Copy password
                    </button>
                    @else
                    <a class="action" href="{{ route('role.edit',[$project['id'],$key]) }}">Set password</a>
                    @endif
                </div>
                <a class="edit" title="Edit login" aria-label="Edit {{ $item['role'] }} login" href="{{ route('role.edit',[$project['id'],$key]) }}"><svg><use href="#edit-icon"/></svg></a>
            </div>
            @endforeach
            <a class="action" href="{{ route('role.create',$project['id']) }}">＋ Add role</a>
        </div>
    </section>
    @endforeach
    <div id="empty" hidden>
        <svg aria-hidden="true"><use href="#globe"/></svg>
        <h2>{{ ($active?$parents[$active]['count']:count($projects))?'No matches':'No websites yet' }}</h2>
        <p>{{ ($active?$parents[$active]['count']:count($projects))?'Try another website, branch or login.':'Add a website to track its deployments and logins here.' }}</p>
    </div>
</div>
<div class="copy-notice" role="status" aria-live="polite"></div>
<script>
const notice = document.querySelector('.copy-notice')
let dismissNotice
function notifyCopy(message) {
    clearTimeout(dismissNotice)
    notice.textContent = message
    dismissNotice = setTimeout(() => notice.textContent = '', 3000)
}
async function copyCredential(button) {
    const row = button.closest('.login-row')
    const isPassword = button.dataset.copy === 'password'
    if (!navigator.clipboard) {
        notifyCopy('Clipboard unavailable. Open the vault on localhost or HTTPS.')
        return
    }
    button.disabled = true
    try {
        if (!isPassword) {
            await navigator.clipboard.writeText(row.querySelector('.identifier').textContent)
        } else if (window.ClipboardItem && navigator.clipboard.write) {
            const text = loadPassword(button.dataset.url).then(value => new Blob([value], {type:'text/plain'}))
            await navigator.clipboard.write([new ClipboardItem({'text/plain':text})])
        } else {
            await navigator.clipboard.writeText(await loadPassword(button.dataset.url))
        }
        notifyCopy(row.querySelector('b').textContent + ' · ' + button.textContent.trim().slice(5) + ' copied')
    } catch {
        notifyCopy('Copy failed. Check clipboard access or sign in again.')
    } finally {
        button.disabled = false
    }
}
document.querySelectorAll('[data-copy]').forEach(button => {
    button.onclick = () => copyCredential(button)
})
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
function filterSites(){
    const query = search.value.trim().toLowerCase()
    let matches = 0
    for(const card of document.querySelectorAll('.card')){
        const roleMatch = query && Array.from(card.querySelectorAll('.login-row .grow')).some(item => item.textContent.toLowerCase().includes(query))
        card.hidden = !roleMatch && !card.querySelector('.columns').textContent.toLowerCase().includes(query)
        if(!card.hidden) matches++
        toggleRoles(card.querySelector('.logins'), Boolean(roleMatch))
    }
    document.querySelector('#count').textContent = matches
    document.querySelector('#empty').hidden = matches > 0
}
search.oninput = filterSites
filterSites()
</script>
