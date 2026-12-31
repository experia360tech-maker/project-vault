<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Project Vault</title>
<script>
function preference(key, value) {
    try {
        if (value !== undefined) localStorage.setItem('vault.' + key, value)
        return localStorage.getItem('vault.' + key)
    } catch { return null }
}
const root = document.documentElement
root.dataset.theme = preference('theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
root.classList.toggle('collapsed', preference('sidebar') === 'closed')
</script>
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
<symbol id="eye-icon" viewBox="0 0 24 24"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></symbol>
<symbol id="edit-icon" viewBox="0 0 24 24"><path d="m4 16 13-13 4 4L8 20H4zM14 6l4 4"/></symbol>
<symbol id="copy" viewBox="0 0 24 24"><rect x="8" y="8" width="13" height="13" rx="3"/><path d="M15 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h1"/></symbol>
</defs></svg>
@isset($projects)
<aside id="sidebar" aria-label="Workspace navigation">
    <a class="brand" href="{{ route('projects') }}"><svg class="mark"><use href="#logo"/></svg>Project Vault</a>
    <div class="side-scroll">
        <a class="side {{ !$active && $page==='projects'?'active':'' }}" href="{{ route('projects') }}"><svg><use href="#grid"/></svg>Dashboard</a>
        @unless($readOnly)
        <a class="side {{ $page==='website'&&!$id?'active':'' }}" href="{{ route('website.create') }}"><svg><use href="#globe"/></svg>Add website<svg class="add-mark"><use href="#plus"/></svg></a>
        @endunless
        <h2>Parent projects <span>{{ count($parents) }}</span></h2>
        <div class="folders">
            @foreach($parents as $key=>$group)
            <a class="side {{ $active===$key?'active':'' }}" href="{{ route('projects',['group'=>$key]) }}">
                <svg><use href="#folder"/></svg><span class="grow">{{ $group['name'] }}</span><b>{{ $group['count'] }}</b>
            </a>
            @endforeach
        </div>
        @unless($readOnly)
        <a class="side new-parent" href="{{ route('parent.create') }}"><svg><use href="#plus"/></svg>New parent</a>
        @endunless
    </div>
    @if($viewerAccess)
    <button class="side viewer-access" aria-haspopup="dialog" aria-controls="viewer-dialog" onclick="document.getElementById('viewer-dialog').showModal()">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 6 0 0 1 16 0v2"/></svg>
        Viewer access <b>{{ $viewerAccess['blocked']?'Blocked':'Active' }}</b>
    </button>
    @endif
    <div class="profile"><span class="avatar">{{ $readOnly?'V':'SA' }}</span><div class="grow">{{ $readOnly?'Viewer':'Super Admin' }}<small>{{ request()->attributes->get('account_email') }}</small></div></div>
</aside>
<div class="drawer-shade" aria-hidden="true"></div>
<div class="workspace">
<header><nav aria-label="Workspace controls">
    <button class="menu" aria-label="Toggle navigation" title="Toggle navigation (B)" aria-controls="sidebar" aria-expanded="false">
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M10 4v16M6 8h1m-1 4h1"/></svg>
    </button>
    <a href="{{ route('projects') }}">Workspace</a>
    <svg class="crumb" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg>
    <b>{{ ['projects'=>$active?$parents[$active]['name']:'Dashboard','role'=>'Role login','website'=>$site['name']??'Add website','parent'=>$active?$parents[$active]['name']:'New parent'][$page] }}</b>
    <div class="utilities">
        @if($page==='projects')
        <button id="jump-search"><svg><use href="#search-icon"/></svg>Search websites<kbd>/</kbd></button>
        @endif
        <button id="help" title="Keyboard shortcuts (?)" aria-label="Keyboard shortcuts">
            <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M6 9h.1M10 9h.1M14 9h.1M18 9h.1M6 12h.1M10 12h.1M14 12h.1M18 12h.1M9 15h6"/></svg>
        </button>
        <button id="theme" aria-label="Toggle dark mode" title="Toggle dark mode (T)">
            <svg viewBox="0 0 24 24"><path d="M21 13A9 9 0 0 1 11 3a9 9 0 1 0 10 10Z"/></svg>
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/></svg>
        </button>
        @if($page==='projects')
        <button id="bell" title="Notifications (N)" aria-label="Notifications"><svg viewBox="0 0 24 24"><path d="M4 17h16l-2-4V9a6 6 0 0 0-12 0v4zM10 20q2 2 4 0"/></svg><span id="alerts" @if(!count($reminders)) hidden @endif>{{ count($reminders) }}</span></button>
        @endif
    </div>
    <button class="logout" aria-label="Sign out" title="Sign out" onclick="document.getElementById('logout').showModal()"><svg><use href="#leave"/></svg>Sign out</button>
</nav></header>
@if($viewerAccess)
<dialog id="viewer-dialog" aria-labelledby="viewer-title">
    <h2 id="viewer-title">Viewer access</h2>
    <p><strong>{{ $viewerAccess['email'] }}</strong><br>Read-only · {{ $viewerAccess['blocked']?'Blocked':'Active' }}</p>
    <p>{{ $viewerAccess['blocked']?'Unblocking allows this viewer to sign in again with their existing password.':'Blocking denies new sign-ins and revokes existing sessions on their next request.' }}</p>
    <div class="row">
        <form method="dialog"><button autofocus>Cancel</button></form>
        <form method="post" action="{{ route('viewer.access') }}">
            @csrf
            <button name="blocked" value="{{ $viewerAccess['blocked']?0:1 }}" class="{{ $viewerAccess['blocked']?'primary':'danger' }}">{{ $viewerAccess['blocked']?'Unblock viewer':'Block viewer' }}</button>
        </form>
    </div>
</dialog>
@endif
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
@include(['projects'=>'overview','website'=>request()->routeIs('website.show')?'website-details':'website','role'=>'role','parent'=>'parent-form'][$page])
@include('workspace-controls')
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
<p>Sign in to manage your websites and logins.</p>
<form method="post" action="{{ route('unlock') }}">@csrf
<label>Email address<input type="email" name="email" autocomplete="username" placeholder="you@example.com" required autofocus></label>
@include('password-field',['fieldName'=>'password','hint'=>'Enter your password','purpose'=>'current-password'])
<button class="primary">Sign in <span aria-hidden="true">→</span></button></form>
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
