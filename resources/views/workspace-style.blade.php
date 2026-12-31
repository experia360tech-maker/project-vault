<style>
:root{--ink:#182f2a;--muted:#64736e;--line:#e1e6df;--green:#11634e;--dark:#102f29;--paper:#f5f7f4;--shadow:0 2px 4px #153a2a04,0 8px 24px #153a2a06}
*{box-sizing:border-box}
body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.5 -apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased}
[hidden],.mobile,.menu{display:none!important}
a,button,input,select,textarea{font:inherit;color:inherit}
a{color:var(--green);font-weight:600;text-decoration:none}
a:hover{text-decoration:underline}
button,a.action,.edit{display:inline-flex;justify-content:center;align-items:center;gap:8px;font-weight:600;font-size:14px;border:1px solid #dce3dd;border-radius:10px;background:white;cursor:pointer;padding:10px 16px;transition:background .16s,box-shadow .16s}
button:hover,a.action:hover,.edit:hover{background:#edf4ee;text-decoration:none}
button.primary,a.primary{background:var(--green);color:white;border-color:#115c49;box-shadow:0 2px 3px #0c483f1f}
button.primary:hover,a.primary:hover{background:#094e3e}
:focus-visible{outline:3px solid #7fcbb1;outline-offset:2px}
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
.mark{width:33px;height:33px;color:#d8f69e}
aside{width:245px;position:fixed;inset:0 auto 0 0;display:flex;flex-direction:column;background:linear-gradient(165deg,#103a31,#092923 78%);color:#fff;padding:30px 16px 18px;overflow-y:auto;z-index:3}
aside .brand{margin:0 10px 44px}
.side{color:#c4d7d0;padding:12px 14px;border-radius:10px;font-weight:500;margin-bottom:5px;overflow-wrap:anywhere}
.side:hover{background:#1b433a;text-decoration:none}
.side.active{color:#193e31;background:#dcf5ac;font-weight:650}
.side b{margin-left:auto;font-size:12px;background:#8da79725;border-radius:6px;padding:1px 7px}
aside h2{color:#92afa4;font-size:11px;text-transform:uppercase;letter-spacing:1.5px;padding:29px 14px 12px;margin:20px 0 0;border-top:1px solid #ffffff1c}
.profile{margin-top:auto;border-top:1px solid #ffffff21;padding:20px 5px 6px;font-size:13px;font-weight:600;overflow-wrap:anywhere}
.profile small{display:block;color:#b3c8c0;font-size:12px;font-weight:400}
.avatar,.tile{display:grid;place-items:center;width:40px;height:40px;border-radius:12px;font-weight:650;font-size:14px;background:#e1eee8;color:#205a46;flex:none}
.avatar{border-radius:50%;background:#f9d9b2}
.workspace{margin-left:245px}
header{background:white;border-bottom:1px solid var(--line)}
nav,main{width:min(91%,1250px);margin:auto}
nav{height:73px;font-size:13px}
nav a,.crumb{font-weight:500;color:var(--muted)}
.logout{margin-left:auto;border:none;color:#495c54;font-size:13px;padding:9px}
main{padding:30px 0 60px}
main>a+h1{margin-top:18px}
.title{margin-bottom:20px}
.eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:1.4px;color:#536c61;font-weight:650;margin-bottom:5px}
.title .action{min-height:44px}
.renewals h2{display:flex;align-items:center;gap:9px;font-size:17px}
.dashboard .side.active{box-shadow:0 3px 14px #041b1826}
.dashboard .side:not(.active) b{background:#ffffff12;color:#d5e8df}
.dashboard .logout{background:#f4f7f4}
.dashboard .logout:hover{background:#fcece7;color:#923729}
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));padding:34px 37% 34px 3%;margin-bottom:20px;border-radius:20px;color:white;background:linear-gradient(90deg,#103e35 0%,#164b3e 47%,#164b3ee8 58%,transparent 78%),url('/ridge.svg') right 50%/49% auto no-repeat,#164b3e;box-shadow:0 6px 16px #153a2a12}
.stat{gap:12px;justify-content:center}
.stat:first-child{justify-content:flex-start}
.stat+.stat{border-left:1px solid #ffffff30}
.stat svg{width:42px;height:42px;padding:10px;border-radius:13px;background:#dcf5ac1c;color:#dcf5ac}
.stat:nth-child(2) svg{background:#9de8e51c;color:#a6f0e3}
.stat:last-child svg{background:#ffcd961c;color:#ffce99}
.stat strong{display:block;font-size:34px;letter-spacing:-1px;line-height:1.1;font-variant-numeric:tabular-nums}
.stat small{display:block;margin-top:4px;font-weight:500;color:#deebe4}
.sites,.panel,dialog{background:white;border-radius:18px;border:1px solid var(--line);box-shadow:var(--shadow)}
.sites{overflow:hidden}
.toolbar{padding:21px 24px}
#count{display:inline-block;border-radius:8px;background:#edf3ea;color:#42674d;font-size:13px;padding:1px 8px;vertical-align:3px;margin-left:5px}
.search{position:relative;width:min(325px,100%)}
.search svg{position:absolute;left:13px;top:11px;color:#687970}
#search{margin:0;padding:10px 14px 10px 41px;background:#fbfcfa}
.columns{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr) minmax(0,1.3fr) 85px 84px;gap:20px;align-items:center;padding:16px 24px}
.headings{font-size:11px;text-transform:uppercase;letter-spacing:1.1px;font-weight:650;color:#65736b;background:#f6f8f5;padding-block:12px;border-top:1px solid var(--line)}
.card{border-top:1px solid #e9ede8}
.card .columns:hover,.card .columns:focus-within{background:#f6faf6;box-shadow:inset 3px 0 #218565}
.identity strong{font-size:15px;letter-spacing:-.25px}
.identity small{margin-top:2px}
.card .tile{border:1px solid #102f2908}
.card .project-notes{margin:0 18px 14px}
#empty svg{width:38px;height:38px;color:var(--green);margin-bottom:8px}
#empty p{margin-top:6px}
.identity small,.deployment small{display:block;font-size:12px}
.card:nth-of-type(4n+2) .tile{color:#805234;background:#f9e8d7}
.card:nth-of-type(4n+3) .tile{color:#65538a;background:#ece7f7}
.card:nth-of-type(4n) .tile{color:#355a7a;background:#e0edf8}
.deployment,.login-row,.panel,output{overflow-wrap:anywhere}
.deployment a{font-size:13px;display:block;white-space:nowrap;text-overflow:ellipsis;overflow:hidden}
.logins,.edit{font-size:13px;padding:7px 9px;gap:6px;border-color:transparent;background:#f2f5f1}
.logins svg,.edit svg{width:16px;height:16px}
.logins span{transform:translateY(-2px)}
.logins[aria-expanded=true] span{transform:rotate(180deg)}
.logins[aria-expanded=true]{background:#d9eddf}
.edit{color:#63756b;background:transparent}
.roles{padding:5px 26px 18px 76px;background:#f8faf7}
.login-row{padding:13px 0;font-size:13px;border-bottom:1px solid var(--line)}
.identifier{display:block;color:#52645b;margin-top:2px;user-select:all}
.copy-actions{display:flex;gap:8px;flex-wrap:wrap}
.copy-actions .copy,.roles .copy-actions .action{margin:0;font-size:13px;padding:9px 12px;gap:6px}
.copy svg{width:16px;height:16px}
.copy:disabled{opacity:.6;cursor:progress}
.copy-notice:not(:empty){position:fixed;bottom:24px;left:50%;transform:translateX(-50%);padding:13px 21px;background:#102f29;color:white;font-size:14px;font-weight:600;border-radius:14px;width:max-content;max-width:90vw;z-index:6;box-shadow:0 6px 30px #102f2933}
.deployment .missing{font-weight:500;color:#536d62}
.panel section:target{background:#f4f9eb;scroll-margin-top:24px}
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
label{display:block;color:#344a40;font-weight:600;font-size:13px}
input:not([type=checkbox]),select,textarea{display:block;width:100%;height:44px;margin-top:7px;padding:10px 13px;border:1px solid #d7dfd8;border-radius:10px;background:white;color:var(--ink);font-size:14px;font-weight:400}
.renewals{background:#fffbef;border:1px solid #eddfb6;border-radius:16px;padding:18px 22px;margin:20px 0;color:#764918}
.renewals a.row{flex-wrap:wrap;padding:12px 0 6px;margin-top:8px;border-top:1px solid #eddfb6;color:inherit;font-size:14px;overflow-wrap:anywhere}
.renewals a:hover,.repo:hover{text-decoration:underline}
.renewals .urgent{color:#a32c19}
.card a.repo{display:block;font-size:13px;color:#176349;margin-top:5px}
.notes-field{margin:18px 0}
.notes-field textarea{height:auto;resize:vertical;line-height:1.5}
.project-notes{padding:12px 18px;background:#f3f8f5;border-radius:10px;margin:8px 0;font-size:14px}
.project-notes summary{cursor:pointer;color:#22644e;font-weight:600}
.project-notes div{white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.55;margin-top:8px}
input:focus,select:focus,textarea:focus{outline:3px solid #1883631c;border-color:#378c73}
.secret{position:relative}
.secret input{padding-right:65px!important}
.toggle{position:absolute;right:5px;top:32px;color:var(--green);border:0;font-size:13px;padding:7px 9px}
.success,.error{padding:13px 16px;border-radius:10px;background:#e2f3df;color:#275e39;margin-bottom:16px}
.error,.danger,button.exit{background:#ffefeb;color:#a0382b}
button.exit:hover{background:#ffdcd4}
dialog{padding:28px;color:var(--ink);width:min(420px,93%)}
dialog p{margin:12px 0 24px}
dialog .row{justify-content:flex-end}
dialog::backdrop{background:#051d19a1;backdrop-filter:blur(5px)}
.login{background:#fff}
.login main{padding:18px;width:100%;min-height:100svh;display:grid;grid-template-columns:1.08fr 1fr;align-items:center}
.scenery{align-self:stretch;display:flex;flex-direction:column;justify-content:space-between;border-radius:24px;padding:clamp(32px,4vw,74px);background:linear-gradient(0deg,#082e28 0%,transparent 39%),url('/ridge.svg') 56% center/cover;color:white}
.scenery .brand,.scenery .mark{color:#163f35}
.scenery h2{font-size:clamp(44px,5vw,86px);letter-spacing:-.055em;line-height:1.02}
.scenery p{margin-top:16px;color:#eef6e4;font-size:16px}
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
.stats{padding-right:35%}
.stat{flex-direction:column;gap:7px;text-align:center}
.stat svg{width:30px;height:30px;padding:5px;border-radius:9px}
.columns{gap:12px;padding-inline:16px}
}
@media(max-width:960px){
.workspace{margin:0}
.menu{display:inline-flex!important;padding:6px 10px}
aside{display:none;top:66px;box-shadow:18px 12px 40px #102f2926}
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
.stats{padding:20px 2%;background:linear-gradient(100deg,#103e35f7,#103e35da),url('/ridge.svg') center 58%/cover}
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
