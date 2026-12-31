<style>
:root{--ink:#0f172a;--muted:#596980;--line:#e2e8f0;--accent:#4f46e5;--primary:#4f46e5;--surface:#fff;--soft:#eef2ff;--header:#fff;--paper:#f8fafc;--shadow:0 2px 4px #0f172a04,0 8px 24px #0f172a06}
*{box-sizing:border-box}
body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.5 Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased}
[hidden],.mobile,.menu{display:none!important}
a,button,input,select,textarea{font:inherit;color:inherit}
a{color:var(--accent);font-weight:600;text-decoration:none}
a:hover{text-decoration:underline}
button,a.action,.edit{display:inline-flex;justify-content:center;align-items:center;gap:8px;font-weight:600;font-size:14px;border:1px solid #e2e8f0;border-radius:10px;background:white;cursor:pointer;padding:10px 16px;transition:background .16s,box-shadow .16s}
button:hover,a.action:hover,.edit:hover{background:#eef2ff;text-decoration:none}
button.primary,a.primary{background:var(--primary);color:white;border-color:transparent;box-shadow:0 2px 3px #4f46e524}
button.primary:hover,a.primary:hover{background:#4338ca}
:focus-visible{outline:3px solid #818cf8;outline-offset:2px}
svg{width:19px;height:19px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linejoin:round;stroke-linecap:round;flex:none}
.row,.brand,.profile,nav,.side,.stat{display:flex;align-items:center;gap:12px}
.row{flex-wrap:wrap}
.grow{flex:1;min-width:0;overflow-wrap:anywhere}
p,small{color:var(--muted)}
small{font-size:13px}
h1,h2,p{margin:0}
h1{font-size:clamp(30px,3vw,40px);line-height:1.2;letter-spacing:-1.6px}
h2{font-size:20px;letter-spacing:-.6px}
h1+p{margin-top:7px}
.brand{font-size:21px;letter-spacing:-.8px;font-weight:720;gap:10px}
.mark{width:33px;height:33px;color:#e0e7ff}
aside{width:245px;position:fixed;inset:0 auto 0 0;display:flex;flex-direction:column;background:#0f172a;color:#fff;padding:30px 16px 18px;overflow-y:auto;z-index:3}
aside .brand{margin:0 10px 44px}
.side{color:#cbd5e1;padding:12px 14px;border-radius:10px;font-weight:500;margin-bottom:5px;overflow-wrap:anywhere}
.side:hover{background:#1e293b;text-decoration:none}
.side.active{color:#ffffff;background:var(--primary);font-weight:650}
.side b{margin-left:auto;font-size:12px;background:#ffffff20;border-radius:6px;padding:1px 7px}
aside h2{color:#94a3b8;font-size:11px;text-transform:uppercase;letter-spacing:1.5px;padding:29px 14px 12px;margin:20px 0 0;border-top:1px solid #ffffff1c}
.profile{margin-top:auto;border-top:1px solid #ffffff21;padding:20px 5px 6px;font-size:13px;font-weight:600;overflow-wrap:anywhere}
.profile small{display:block;color:#cbd5e1;font-size:12px;font-weight:400}
.avatar,.tile{display:grid;place-items:center;width:40px;height:40px;border-radius:12px;font-weight:650;font-size:14px;background:#eef2ff;color:#4338ca;flex:none}
.avatar{border-radius:50%;background:#f9d9b2}
.workspace{margin-left:245px}
header{background:white;border-bottom:1px solid var(--line)}
nav,main{width:min(91%,1250px);margin:auto}
nav{height:73px;font-size:13px}
nav a,.crumb{font-weight:500;color:var(--muted)}
.logout{margin-left:auto;border:none;color:#475569;font-size:13px;padding:9px}
main{padding:30px 0 60px}
main>a+h1{margin-top:18px}
.title{margin-bottom:20px}
.eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:1.4px;color:#475569;font-weight:650;margin-bottom:5px}
.title .action{min-height:44px}
.renewals h2{display:flex;align-items:center;gap:9px;font-size:17px}
.dashboard .side.active{box-shadow:0 3px 14px #0f172a26}
.dashboard .side:not(.active) b{background:#ffffff12;color:#e0e7ff}
.dashboard .logout{background:#f1f5f9}
.dashboard .logout:hover{background:#ffe4e6;color:#be123c}
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:20px}
.stat{gap:16px;padding:22px 24px;border-radius:18px;border:1px solid var(--line);background:linear-gradient(120deg,color-mix(in srgb,var(--primary) 5%,var(--surface)),var(--surface) 75%);box-shadow:var(--shadow)}
.stat svg{width:46px;height:46px;padding:11px;border-radius:14px;background:#e0e7ff;color:#4338ca}
.stat:nth-child(2) svg{background:#dbeafe;color:#1d4ed8}
.stat:last-child svg{background:#ede9fe;color:#6d28d9}
.stat strong{display:block;font-size:34px;letter-spacing:-1px;line-height:1.1;font-variant-numeric:tabular-nums}
.stat small{display:block;margin-top:4px;font-weight:500;color:var(--muted)}
.sites,.panel,dialog{background:white;border-radius:18px;border:1px solid var(--line);box-shadow:var(--shadow)}
.sites{overflow:hidden}
.toolbar{padding:21px 24px}
#count{display:inline-block;border-radius:8px;background:#eef2ff;color:#4338ca;font-size:13px;padding:1px 8px;vertical-align:3px;margin-left:5px}
.search{position:relative;width:min(325px,100%)}
.search svg{position:absolute;left:13px;top:11px;color:var(--muted)}
#search{margin:0;padding:10px 14px 10px 41px;background:#f8fafc}
.columns{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr) minmax(0,1.3fr) 85px 84px;gap:20px;align-items:center;padding:16px 24px}
.headings{font-size:11px;text-transform:uppercase;letter-spacing:1.1px;font-weight:650;color:#475569;background:#f8fafc;padding-block:12px;border-top:1px solid var(--line)}
.card{border-top:1px solid #e2e8f0}
:where(.card:nth-of-type(even)) .columns{background:color-mix(in srgb,var(--surface) 55%,var(--paper))}
.card .columns:is(:hover,:focus-within){background:#eef2ff;box-shadow:inset 3px 0 #4f46e5}
.identity strong{font-size:15px;letter-spacing:-.25px}
.identity small{margin-top:2px}
.card .tile{border:1px solid #0f172a08}
.card .project-notes{margin:0 18px 14px}
#empty svg{width:38px;height:38px;color:var(--accent);margin-bottom:8px}
#empty p{margin-top:6px}
.identity small,.deployment small{display:block;font-size:12px}
.card:nth-of-type(4n+2) .tile{color:#805234;background:#f9e8d7}
.card:nth-of-type(4n+3) .tile{color:#65538a;background:#ece7f7}
.card:nth-of-type(4n) .tile{color:#355a7a;background:#e0edf8}
.deployment,.login-row,.panel,output{overflow-wrap:anywhere}
.deployment a{font-size:13px;display:block;white-space:nowrap;text-overflow:ellipsis;overflow:hidden}
.logins,.edit{font-size:13px;padding:7px 9px;gap:6px;border-color:transparent;background:#f1f5f9}
.logins svg,.edit svg{width:16px;height:16px}
.logins span{transform:translateY(-2px)}
.logins[aria-expanded=true] span{transform:rotate(180deg)}
.logins[aria-expanded=true]{background:#e0e7ff}
.edit{color:#475569;background:transparent}
.roles{padding:5px 26px 18px 76px;background:#f8fafc}
.login-row{padding:13px 0;font-size:13px;border-bottom:1px solid var(--line)}
.identifier{display:block;color:#475569;margin-top:2px;user-select:all}
.copy-actions{display:flex;gap:8px;flex-wrap:wrap}
.copy-actions .copy,.roles .copy-actions .action{margin:0;font-size:13px;padding:9px 12px;gap:6px}
.copy svg{width:16px;height:16px}
.copy:disabled{opacity:.6;cursor:progress}
.copy-notice:not(:empty){position:fixed;bottom:24px;left:50%;transform:translateX(-50%);padding:13px 21px;background:#0f172a;color:white;font-size:14px;font-weight:600;border-radius:14px;width:max-content;max-width:90vw;z-index:6;box-shadow:0 6px 30px #0f172a33}
.deployment .missing{font-weight:500;color:#475569}
.panel section:target{background:#eef2ff;scroll-margin-top:24px}
@media(max-width:1050px){
.login-row .copy-actions{flex-basis:100%;order:3}
.copy-actions .copy,.roles .copy-actions .action{flex:1;padding:10px 5px;font-size:12px}
}
.roles .action{margin-top:13px;font-size:13px;padding:7px 12px}
#empty{padding:40px;text-align:center}
.panel{padding:clamp(20px,3vw,34px);margin:24px 0}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,210px),1fr));gap:20px;margin:16px 0 24px}
.panel>.grid:first-of-type{margin-top:0}
.panel section{border-top:1px solid var(--line);padding-top:22px;margin:18px 0}
.panel p{margin:12px 0 24px}
label{display:block;color:#334155;font-weight:600;font-size:13px}
input:not([type=checkbox]),select,textarea{display:block;width:100%;height:44px;margin-top:7px;padding:10px 13px;border:1px solid #cbd5e1;border-radius:10px;background:white;color:var(--ink);font-size:14px;font-weight:400}
.renewals{background:#fffbef;border:1px solid #eddfb6;border-radius:16px;padding:18px 22px;margin:20px 0;color:#764918}
.renewals a.row{flex-wrap:wrap;padding:12px 0 6px;margin-top:8px;border-top:1px solid #eddfb6;color:inherit;font-size:14px;overflow-wrap:anywhere}
.renewals a:hover,.repo:hover{text-decoration:underline}
.renewals .urgent{color:#a32c19}
.card a.repo{display:block;font-size:13px;color:var(--accent);margin-top:5px}
.notes-field{margin:18px 0}
.notes-field textarea{height:auto;resize:vertical;line-height:1.5}
.project-notes{padding:12px 18px;background:#eef2ff;border-radius:10px;margin:8px 0;font-size:14px}
.project-notes summary{cursor:pointer;color:var(--accent);font-weight:600}
.project-notes div{white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.55;margin-top:8px}
input[type=checkbox]{accent-color:var(--primary)}
input:focus,select:focus,textarea:focus{outline:3px solid #4f46e524;border-color:#4f46e5}
.secret{position:relative}
.secret input{padding-right:65px!important}
.toggle{position:absolute;right:5px;top:32px;color:var(--accent);border:0;font-size:13px;padding:7px 9px}
.success,.error{padding:13px 16px;border-radius:10px;background:#d1fae5;color:#065f46;margin-bottom:16px}
.error,.danger,button.exit{background:#ffe4e6;color:#be123c}
button.exit:hover{background:#ffdcd4}
dialog{padding:28px;color:var(--ink);width:min(420px,93%)}
dialog p{margin:12px 0 24px}
dialog .row{justify-content:flex-end}
dialog::backdrop{background:#0f172aa1;backdrop-filter:blur(5px)}
.login{background:#fff}
.login main{padding:18px;width:100%;min-height:100svh;display:grid;grid-template-columns:1.08fr 1fr;align-items:center}
.scenery{align-self:stretch;display:flex;flex-direction:column;justify-content:space-between;border-radius:24px;padding:clamp(32px,4vw,74px);background:linear-gradient(0deg,#0f172af5,#0f172a26 52%,#0f172abb),linear-gradient(145deg,#818cf8,#4f46e5 55%,#1e1b4b),url('/ridge.svg') 56% center/cover;background-blend-mode:normal,color,normal;color:white}
.scenery .brand{color:white}
.scenery .mark{color:#c7d2fe}
.scenery h2{font-size:clamp(44px,5vw,86px);letter-spacing:-.055em;line-height:1.02}
.scenery p{margin-top:16px;color:#eef2ff;font-size:16px}
article{width:min(78%,392px);margin:40px auto}
article .brand{display:none}
article h1{font-size:38px}
article p{margin-bottom:32px}
article label{margin-top:19px}
article input:not([type=checkbox]){height:49px}
article .toggle{top:34px}
article .primary{width:100%;height:49px;margin-top:26px;font-size:15px}
article .primary span{font-size:20px}
@media(max-width:1120px){
.stat{flex-direction:column;gap:7px;text-align:center}
.stat svg{width:30px;height:30px;padding:5px;border-radius:9px}
.columns{gap:12px;padding-inline:16px}
}
@media(max-width:960px){
.workspace{margin:0}
.menu{display:inline-flex!important;padding:6px 10px}
aside{display:none;top:66px;box-shadow:18px 12px 40px #0f172a26}
.expanded aside{display:flex}
nav{height:66px}
main{padding-top:26px}
}
@media(max-width:740px){
.login main{display:block;padding:0}
.scenery{height:195px;border-radius:0 0 28px 28px;background-position:50% 55%;padding:26px}
.scenery>div:last-child{display:none}
article{width:min(86%,420px)}
article h1{font-size:32px}
nav{gap:8px}
nav a,.crumb{display:none}
.title .grow{flex-basis:100%}
.title .primary{flex:1}
.stats{gap:8px}
.stat{padding:15px 4px;border-radius:14px}
.title .action{padding-inline:10px;font-size:13px}
.renewals .grow{flex-basis:100%}
.toolbar h2{flex-basis:100%}
.columns{grid-template-columns:minmax(0,1fr) 68px 84px}
.stat small{font-size:11px}
.stat strong{font-size:25px}
.toolbar{padding:17px}
.search{width:100%}
.headings{display:none}
.columns{gap:12px 6px}
.identity{gap:9px}
.tile{width:33px;height:33px;font-size:12px}
.logins{grid-area:1/2}
.site-actions{grid-area:1/3}
.deployment{grid-column:1/-1;display:flex;align-items:center;gap:10px;min-width:0}
.mobile{display:inline!important;min-width:66px;font-size:12px;color:var(--muted)}
.roles{padding-inline:16px}

input:not([type=checkbox]),select,textarea{font-size:16px}
}
</style>
@include('dashboard-style')
@include('navigation-style')
