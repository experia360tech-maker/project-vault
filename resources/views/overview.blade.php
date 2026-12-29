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
    <section class="card">
        <div class="columns">
            <div class="row identity">
                <span class="tile">{{ mb_strtoupper(mb_substr($project['name'],0,2)) }}</span>
                <div class="grow"><strong>{{ $project['name'] }}</strong><small>{{ $parents[$groupKey]['name'] }}</small></div>
            </div>
            @foreach(['frontend','backend'] as $side)
            <div class="deployment">
                <span class="mobile">{{ ucfirst($side) }}</span>
                @if(!empty($project[$side]['url']))
                <a href="{{ $project[$side]['url'] }}" title="{{ $project[$side]['url'] }}" target="_blank" rel="noopener noreferrer">{{ $project[$side]['platform']??parse_url($project[$side]['url'],PHP_URL_HOST) }} ↗</a>
                @else
                <small>{{ $project[$side]['platform']??'Not set' }}</small>
                @endif
                @if(!empty($project[$side]['branch']))<small>{{ $project[$side]['branch'] }}</small>@endif
            </div>
            @endforeach
            <button class="logins" aria-expanded="false" aria-controls="roles-{{ $loop->index }}" aria-label="Toggle logins for {{ $project['name'] }}">
                <svg><use href="#key"/></svg>{{ count($project['accounts']) }}<span>⌄</span>
            </button>
            <a class="edit" title="Edit website" aria-label="Edit {{ $project['name'] }}" href="{{ route('website.edit',$project['id']) }}"><svg><use href="#edit-icon"/></svg></a>
        </div>
        <div id="roles-{{ $loop->index }}" class="roles" hidden>
            @foreach($project['accounts'] as $key=>$item)
            <div class="row login-row"><b>{{ $item['role'] }}</b><span class="grow">{{ $item['login'] }}</span>
                <a href="{{ route('role.edit',[$project['id'],$key]) }}">Edit login</a>
            </div>
            @endforeach
            <a class="action" href="{{ route('role.create',$project['id']) }}">＋ Add role</a>
        </div>
    </section>
    @endforeach
    <p id="empty" hidden>No websites found.</p>
</div>
<script>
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
        const roleMatch = query && card.querySelector('.roles').textContent.toLowerCase().includes(query)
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
