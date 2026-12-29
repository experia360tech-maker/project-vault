<div class="row title">
    <div class="grow">
        <h1>{{ $active?$parents[$active]['name']:'Dashboard' }}</h1>
        <p>{{ $active?'Manage websites and logins in this project.':'Your projects, deployments and role logins.' }}</p>
    </div>
    @if($active)<a class="action" href="{{ route('parent.edit',$active) }}">Edit parent</a>@endif
    <a class="action primary" href="{{ route('website.create',['group'=>$active]) }}"><svg><use href="#plus"/></svg>Add website</a>
</div>
@if(!$active)
<div class="stats">
    @foreach([['folder','Parent projects',count($parents)],['globe','Websites',count($projects)],['key','Role logins',$logins]] as [$icon,$title,$total])
    <div class="stat"><svg><use href="#{{ $icon }}"/></svg><div><small>{{ $title }}</small><strong>{{ $total }}</strong></div></div>
    @endforeach
</div>
@endif
@include('monitor')
<div class="sites">
    <div class="row toolbar">
        <h2 class="grow">Websites <span id="count"></span></h2>
        <label class="search"><svg><use href="#search-icon"/></svg>
        <input id="search" type="search" placeholder="Search websites or logins" aria-label="Search websites, branches or logins"></label>
    </div>
    <div class="columns headings"><span>Website</span><span>Frontend</span><span>Backend</span><span>Logins</span><span></span></div>
    @foreach($projects as $project)
    @php($groupKey=App\Vault::groupKey($project))
    @continue($active && $groupKey!==$active)
    <section class="card" data-site="{{ $project['id'] }}">
        <div class="columns">
            <div class="row identity">
                <span class="tile">{{ mb_strtoupper(mb_substr($project['name'],0,2)) }}</span>
                <div class="grow"><strong>{{ $project['name'] }}</strong><small>{{ $parents[$groupKey]['name'] }}</small></div>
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
    <p id="empty" hidden>No websites found.</p>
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
