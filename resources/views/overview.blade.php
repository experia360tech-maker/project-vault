<div class="hero row">
<div class="grow"><small>PROJECT VAULT　 /　 {{ $active?'PARENT PROJECT':'OVERVIEW' }}</small>
<h1>{{ $active?$parents[$active]['name']:'Dashboard' }}</h1></div>
@if($active)<a class="action" href="{{ route('parent.edit',$active) }}">Edit parent</a>@endif
<a class="action primary" href="{{ route('website.create',['group'=>$active]) }}">＋ Add website</a>
</div>
@if(!$active)
<div class="stats">
@foreach([['folder','Parent projects',count($parents)],['globe','Websites',count($projects)],['key','Role logins',$logins]] as [$icon,$title,$total])
<div class="stat"><svg fill="none" stroke="currentColor" stroke-width="1.7"><use href="#{{ $icon }}"/></svg><div><small>{{ $title }}</small><strong>{{ $total }}</strong></div></div>
@endforeach
</div>
@endif
<div class="row toolbar"><h2 class="grow">{{ $active?'Websites':'All websites' }}</h2>
<input id="search" type="search" placeholder="Search websites, branches or logins…" aria-label="Search websites"></div>
<div class="sites">
@foreach($projects as $project)
@php($groupKey=App\Vault::groupKey($project))
@continue($active && $groupKey!==$active)
<section class="card">
<div class="row"><i class="tile">{{ mb_strtoupper(mb_substr($project['name'],0,2)) }}</i>
<div class="grow"><strong>{{ $project['name'] }}</strong><br><small>{{ $parents[$groupKey]['name'] }}</small></div>
<a class="action" href="{{ route('website.edit',$project['id']) }}">Edit website</a></div>
@foreach(['frontend','backend'] as $side)
<div class="row deployment"><small>{{ ucfirst($side) }}</small>
<span class="grow">{{ $project[$side]['platform']??'—' }} {{ $project[$side]['branch']??'' }}</span>
@if(!empty($project[$side]['url']))<a href="{{ $project[$side]['url'] }}" target="_blank" rel="noopener noreferrer">Open ↗</a>@endif
</div>
@endforeach
<div class="row"><b class="grow">{{ count($project['accounts']) }} role logins</b><a href="{{ route('role.create',$project['id']) }}">＋ Add role</a></div>
@foreach($project['accounts'] as $key=>$item)
<div class="row login-row"><small>{{ $item['role'] }}</small><span class="grow">{{ $item['login'] }}</span>
<a href="{{ route('role.edit',[$project['id'],$key]) }}" aria-label="Edit {{ $item['role'] }} for {{ $project['name'] }}">Edit</a></div>
@endforeach
</section>
@endforeach
</div>
<p id="empty" hidden>No websites found.</p>
<script>
const search=document.querySelector('#search')
function filterSites(){
 let matches=0
 for(const card of document.querySelectorAll('.card')){
  card.hidden=!card.textContent.toLowerCase().includes(search.value.trim().toLowerCase())
  if(!card.hidden)matches++
 }
 document.querySelector('#empty').hidden=matches>0
}
search.oninput=filterSites
filterSites()
</script>
