<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Project Vault</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f4f6fa;color:#18243c;font:15px/1.5 system-ui}main,nav{width:min(1100px,92%);margin:auto}header{background:#13223b;color:white}nav,.row,summary{display:flex;align-items:center;gap:12px;flex-wrap:wrap}nav{height:72px;font-size:19px}nav b,summary strong,h1,.grow{flex:1}main{padding:36px 0}h1{letter-spacing:-1px;margin:0}small,p,label{color:#54647c}button,input{font:inherit;border-radius:8px;padding:9px 13px;border:1px solid #d6deea;background:white;color:inherit}button,summary{cursor:pointer;font-weight:600}button{color:#234396;font-size:14px}button:hover{border-color:#365eef}.primary,nav button{background:#3659d7;border-color:#3659d7;color:white}details,article{background:white;border:1px solid #dde4ef;border-radius:14px;margin:13px 0;padding:20px;box-shadow:0 3px 8px #20345b05}summary strong{font-size:18px}summary:before{content:'＋';color:#3659d7}details[open]>summary:before{content:'−'}summary span{font-weight:500;font-size:13px;color:#52647c;background:#f0f4fa;padding:4px 10px;border-radius:20px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,218px),1fr));gap:12px;margin:14px 0}label{display:block;font-size:13px;font-weight:600}input:not([type=checkbox]){display:block;width:100%;margin-top:4px;color:#14213c;font-size:15px;font-weight:400}section{border-top:1px solid #e7ebf3;padding:12px 0}a{color:#3659d7}.danger,.error{color:#ad2541}article{max-width:410px;margin:10vh auto;padding:30px}output{overflow-wrap:anywhere;white-space:pre-wrap;font-family:monospace}#search{margin:22px 0}h3{margin-bottom:0}
</style>
@include('workspace-style')
</head><body class="{{ isset($projects)?'dashboard':'login' }}">
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="folder" viewBox="0 0 24 24"><path d="M2 6a2 2 0 0 1 2-2h6l3 3h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z"/></symbol>
<symbol id="globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></symbol>
<symbol id="key" viewBox="0 0 24 24"><circle cx="8" cy="15" r="5"/><path d="M12 12l9-9m-5 5 3 3m-1-5 3 3"/></symbol>
</defs></svg>
@isset($projects)
<aside>
<div class="brand"><span class="mark">PV</span>Project Vault</div>
<a class="side {{ !$active && $page==='projects'?'active':'' }}" href="{{ route('projects') }}">▦　Dashboard</a>
<a class="side {{ $page==='website'&&!$id?'active':'' }}" href="{{ route('website.create') }}">＋　Add website</a>
<h2>Parent projects</h2>
@foreach($parents as $key=>$group)
<a class="side {{ $active===$key?'active':'' }}" href="{{ route('projects',['group'=>$key]) }}"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6"><use href="#folder"/></svg>{{ $group['name'] }}<b>{{ $group['count'] }}</b></a>
@endforeach
<a class="side" href="{{ route('parent.create') }}">＋　New parent</a>
</aside>
<div class="workspace">
<header><nav><b>Workspace</b><span class="avatar">SA</span><small>{{ config('services.vault.email') }}</small>
<button onclick="document.getElementById('logout').showModal()">Sign out</button></nav></header>
<dialog id="logout" aria-labelledby="confirm-title">
<h2 id="confirm-title">Are you sure you want to sign out?</h2>
<p>Any unsaved changes will be lost.</p>
<div class="row"><form method="dialog"><button autofocus>Cancel</button></form>
<form method="post" action="{{ route('lock') }}">@csrf<button class="exit">Sign out</button></form></div>
</dialog>
@endisset
<main>
@if($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
@isset($projects)
@if(session('message'))<p class="success" role="status">{{ session('message') }}</p>@endif
@include(['projects'=>'overview','website'=>'website','role'=>'role','parent'=>'parent-form'][$page])
<script>
async function reveal(button){
 const out=button.nextElementSibling
 if(button.textContent==='Hide'){out.textContent='';button.textContent='Reveal';return}
 button.disabled=true
 try{
 const response=await fetch(button.dataset.url,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'}})
 if(!response.ok||response.redirected)throw Error()
 out.textContent=(await response.json()).password
 button.textContent='Hide'
 setTimeout(()=>{out.textContent='';button.textContent='Reveal'},15000)
 }catch{out.textContent='Unlock again and retry.'}finally{button.disabled=false}
}
window.onpageshow=e=>{if(e.persisted)location.reload()}
</script>
@else
<article><div class="brand"><span class="mark">PV</span>Project Vault</div>
<h1>Welcome back</h1>
@if(App\Vault::owner())
<p>Sign in to manage your websites and logins.</p>
<form method="post" action="{{ route('unlock') }}">@csrf
<label>Email address<input type="email" name="email" autocomplete="username" placeholder="you@example.com" required autofocus></label>
@include('password-field',['fieldName'=>'password','hint'=>'Enter your password','purpose'=>'current-password'])
<button class="primary">Sign in</button></form>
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
