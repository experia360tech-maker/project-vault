<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Project Vault</title>
@include('workspace-style')
</head><body class="{{ isset($projects)?'dashboard':'login' }}">
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="folder" viewBox="0 0 24 24"><path d="M2 6a2 2 0 0 1 2-2h6l3 3h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z"/></symbol>
<symbol id="globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></symbol>
<symbol id="key" viewBox="0 0 24 24"><circle cx="8" cy="15" r="5"/><path d="M12 12l9-9m-5 5 3 3m-1-5 3 3"/></symbol>
<symbol id="logo" viewBox="0 0 32 32"><path fill="currentColor" stroke="none" d="M1 6h8l7 14 7-14h8L19 29h-6zM11 3h10l-5 10z"/></symbol>
<symbol id="grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></symbol>
<symbol id="plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
<symbol id="leave" viewBox="0 0 24 24"><path d="M10 4H4v16h6m-1-8h12m-5-5 5 5-5 5"/></symbol>
<symbol id="search-icon" viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></symbol>
<symbol id="edit-icon" viewBox="0 0 24 24"><path d="m4 16 13-13 4 4L8 20H4zM14 6l4 4"/></symbol>
<symbol id="copy" viewBox="0 0 24 24"><rect x="8" y="8" width="13" height="13" rx="3"/><path d="M15 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h1"/></symbol>
</defs></svg>
@isset($projects)
<aside id="sidebar">
<div class="brand"><svg class="mark"><use href="#logo"/></svg>Project Vault</div>
<a class="side {{ !$active && $page==='projects'?'active':'' }}" href="{{ route('projects') }}"><svg><use href="#grid"/></svg>Dashboard</a>
<a class="side {{ $page==='website'&&!$id?'active':'' }}" href="{{ route('website.create') }}"><svg><use href="#plus"/></svg>Add website</a>
<h2>Parent projects</h2>
@foreach($parents as $key=>$group)
<a class="side {{ $active===$key?'active':'' }}" href="{{ route('projects',['group'=>$key]) }}"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6"><use href="#folder"/></svg>{{ $group['name'] }}<b>{{ $group['count'] }}</b></a>
@endforeach
<a class="side" href="{{ route('parent.create') }}"><svg><use href="#plus"/></svg>New parent</a>
<div class="profile"><span class="avatar">SA</span><div>Super Admin<small>{{ config('services.vault.email') }}</small></div></div>
</aside>
<div class="workspace">
<header><nav>
<button class="menu" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false" onclick="this.setAttribute('aria-expanded',document.body.classList.toggle('expanded'))">☰</button>
<a href="{{ route('projects') }}">Workspace</a><span class="crumb">/</span>
<b>{{ ['projects'=>$active?'Parent project':'Dashboard','role'=>'Role login','website'=>'Website','parent'=>'Parent project'][$page] }}</b>
<button class="logout" onclick="document.getElementById('logout').showModal()"><svg><use href="#leave"/></svg>Sign out</button></nav></header>
<dialog id="logout" aria-labelledby="confirm-title">
<h2 id="confirm-title">Are you sure you want to sign out?</h2>
<p>Any unsaved changes will be lost.</p>
<div class="row"><form method="dialog"><button autofocus>Cancel</button></form>
<form method="post" action="{{ route('lock') }}">@csrf<button class="exit">Sign out</button></form></div>
</dialog>
@endisset
<main>
@unless(isset($projects))
<div class="scenery"><div class="brand"><svg class="mark"><use href="#logo"/></svg>Project Vault</div>
<div><h2>Every project.<br>One home.</h2><p>Websites, deployments and logins, together.</p></div></div>
<article>
@endunless
@if($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
@isset($projects)
@if(session('message'))<p class="success" role="status">{{ session('message') }}</p>@endif
@include(['projects'=>'overview','website'=>'website','role'=>'role','parent'=>'parent-form'][$page])
<script>
async function loadPassword(url) {
    const response = await fetch(url, {
        method: 'POST',
        cache: 'no-store',
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json'}
    })
    if (!response.ok || response.redirected) throw Error('Password unavailable')
    const {password} = await response.json()
    if (typeof password !== 'string') throw Error('Password unavailable')
    return password
}
async function reveal(button){
 const out=button.nextElementSibling
 if(button.textContent==='Hide'){out.textContent='';button.textContent='Reveal';return}
 button.disabled=true
 try{
 out.textContent=await loadPassword(button.dataset.url)
 button.textContent='Hide'
 setTimeout(()=>{out.textContent='';button.textContent='Reveal'},15000)
 }catch{out.textContent='Unlock again and retry.'}finally{button.disabled=false}
}
window.onpageshow=e=>{if(e.persisted)location.reload()}
</script>
@else
<div class="brand"><svg class="mark"><use href="#logo"/></svg>Project Vault</div>
<h1>Welcome back</h1>
@if(App\Vault::owner())
<p>Sign in to manage your websites and logins.</p>
<form method="post" action="{{ route('unlock') }}">@csrf
<label>Email address<input type="email" name="email" autocomplete="username" placeholder="you@example.com" required autofocus></label>
@include('password-field',['fieldName'=>'password','hint'=>'Enter your password','purpose'=>'current-password'])
<button class="primary">Sign in <span aria-hidden="true">→</span></button></form>
@else
<p>Set your owner password from the project directory.</p><code>php artisan vault:password</code>
@endif
</article>
@endisset
</main>
@isset($projects)
</div>
@endisset
<script>
document.addEventListener('click',event=>{
 const button=event.target.closest('.toggle')
 if(!button)return
 const field=button.closest('.secret').querySelector('input')
 const show=field.type==='password'
 field.type=show?'text':'password'
 button.textContent=show?'Hide':'Show'
 button.setAttribute('aria-label',button.textContent+' password')
 button.setAttribute('aria-pressed',String(show))
})
</script>
</body></html>
