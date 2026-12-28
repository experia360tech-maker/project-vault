<style>
:root{--ink:#17233e;--accent:#5447d8;--line:#e2e5ee}
body{background:#f6f7fb;color:var(--ink);font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
aside{background:radial-gradient(ellipse at bottom left,#282957,transparent 65%),#131932;color:white;position:fixed;inset:0 auto 0 0;width:246px;padding:26px 18px;overflow:auto}
.brand{display:flex;align-items:center;gap:12px;font-size:19px;letter-spacing:-.6px;font-weight:700;margin:0 8px 42px}
.mark,.avatar,.tile{display:inline-grid;place-items:center;width:38px;height:38px;border-radius:12px;background:#675af0;color:white;font-weight:700}
aside h2,.eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:1.6px;color:#9da7ca;margin:32px 12px 12px}
aside button{display:flex;align-items:center;text-align:left;gap:10px;width:100%;color:#dce0f8;background:transparent;border:none;padding:12px;margin:4px 0;font-weight:500;overflow-wrap:anywhere}
aside button:hover{background:#252c50}
aside button.active{background:#5145ce;color:white}
aside button b{margin-left:auto;font-size:12px;background:#ffffff18;padding:2px 8px;border-radius:8px}
aside svg{flex:none}
.workspace{margin-left:246px}
header{background:white;border-bottom:1px solid var(--line);color:var(--ink)}
nav{height:76px;font-size:14px}
nav b{font-weight:600}
nav button{background:white;color:var(--ink);border-color:var(--line)}
.avatar{border-radius:50%;background:#eceaff;color:#5145ce;font-size:13px}
nav small{font-size:13px}
main,nav{width:min(1150px,91%)}
h1{font-size:clamp(25px,3vw,34px);letter-spacing:-1.3px}
.primary{background:var(--accent);border-color:var(--accent);box-shadow:0 4px 10px #5447d820;padding:11px 18px}
.primary:hover{background:#4537c8}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin:24px 0 32px}
.stat{display:flex;gap:16px;align-items:center;background:white;border:1px solid var(--line);border-radius:16px;padding:21px;box-shadow:0 4px 10px #11194403}
.stat svg{width:49px;height:49px;padding:13px;border-radius:15px;background:#f0edff;color:#6354dc}
.stat:nth-child(2) svg,.site:nth-of-type(3n) .tile{color:#097f70;background:#dbf6ee}
.stat:nth-child(3) svg,.site:nth-of-type(3n+1) .tile{color:#a35213;background:#fff0de}
.stat strong{display:block;font-size:28px;line-height:1.2}
.stat small{font-size:13px}
#search{max-width:390px;margin:0;font-size:14px;padding:11px 16px}
.toolbar{margin-bottom:20px}
.toolbar h2{margin:0;font-size:20px;overflow-wrap:anywhere}
details{padding:16px 20px;margin:10px 0;border-radius:14px;border-color:var(--line)}
details[open]{border-color:#bcb5fa;box-shadow:0 8px 30px #23205b09}
summary{list-style:none}
summary::-webkit-details-marker{display:none}
summary:before{display:none}
summary:after{content:'⌄';font-size:20px;color:#71809a}
details[open] summary:after{transform:rotate(180deg)}
.tile{color:#5545c3;background:#eeebff;font-size:14px;letter-spacing:.3px}
summary strong{font-size:16px;overflow-wrap:anywhere;min-width:120px}
summary strong small{display:block;font-size:12px;font-weight:400;margin-top:2px}
summary span{font-size:12px}
#new:not([open]){display:none}
input:focus{outline:3px solid #6454dd23;border-color:#6555db}
.secret{position:relative}
.secret input{padding-right:68px!important}
.toggle{position:absolute;right:5px;bottom:5px;background:transparent;border:none;padding:6px 9px;color:var(--accent)}
.login{min-height:100vh;display:grid;place-items:center;background:radial-gradient(ellipse at 10% 5%,#363871,transparent 60%),radial-gradient(ellipse at 90% 95%,#263f60,transparent 55%),#10162f}
.login main{padding:24px 0}
article{max-width:450px;margin:auto;padding:clamp(24px,5vw,44px);border-radius:24px;box-shadow:0 26px 80px #090b2455}
article .brand{margin:0 0 36px}
article p{margin:4px 0 25px}
article label{margin:16px 0}
article .primary{width:100%;margin-top:10px}
.login .error{color:white;text-align:center}
@media(max-width:900px){
aside{position:static;width:auto;display:flex;align-items:center;gap:8px;padding:12px 4%;overflow-x:auto}
aside .brand{margin:0 12px 0 0;font-size:16px}
aside button,aside .brand{white-space:nowrap;width:auto;flex:none}
aside h2,nav small{display:none}
.workspace{margin:0}
nav{height:62px}
.stats{gap:8px}
.stat{padding:14px;gap:9px}
.stat svg{width:33px;height:33px;padding:7px}
}
@media(max-width:640px){
main{padding:24px 0}
.stat{display:block;padding:10px}
.stat small{font-size:11px}
.stat strong{font-size:23px}
.stat svg{display:block;margin-bottom:8px}
summary span:not(:last-child){display:none}
summary{gap:8px}
summary strong{min-width:80px;font-size:14px}
details{padding:13px}
#search{max-width:none}
.primary{padding:10px 12px}
}
</style>
<style>
.side{display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:10px;margin:4px 0;font-size:14px;color:#dce0f8;overflow-wrap:anywhere}
.side:hover{background:#ffffff12}
.side.active{background:#5e51df;color:white}
.side b{margin-left:auto;background:#ffffff18;padding:2px 8px;border-radius:7px}
.side svg{flex:none}
a{text-decoration:none;font-weight:600}
a:hover{text-decoration:underline}
.action{display:inline-block;border:1px solid var(--line);padding:9px 13px;background:white;color:#4038ad;border-radius:9px;font-size:14px}
.action.primary{background:var(--accent);color:white;border-color:transparent}
.hero{background:radial-gradient(circle at 75% 140%,#a6aaff42 0 26%,transparent 26.2%),radial-gradient(circle at 82% 130%,#aaaaff30 0 35%,transparent 35.2%),linear-gradient(120deg,#1b2454,#514cc5);color:white;border-radius:22px;padding:32px;margin-bottom:26px}
.hero small{color:#d6d7ff;font-size:11px;font-weight:bold;letter-spacing:1.6px}
.hero .primary{background:white;color:#4038ad}
.hero .action:not(.primary){background:transparent;color:white;border-color:#ffffff65}
.sites{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,398px),1fr));gap:18px;align-items:start}
.card,.panel,dialog{background:white;border:1px solid var(--line);border-radius:18px;padding:22px;box-shadow:0 4px 14px #12234a06;overflow-wrap:anywhere}
.panel{margin:22px 0;padding:clamp(18px,3vw,36px)}
.panel section{margin-top:14px}
.card{font-size:14px}
.card strong{font-size:17px}
.card .tile{font-style:normal;border-radius:12px}
.card:nth-child(3n+2) .tile{background:#dff6f0;color:#147965}
.card:nth-child(3n) .tile{background:#fff0de;color:#a35213}
.card .action{font-size:13px;padding:7px 10px}
.deployment{background:#f6f7fb;padding:7px 10px;font-size:13px;border-radius:8px;margin:4px 0}
.deployment:nth-child(2){margin-top:18px}
.deployment:nth-child(3){margin-bottom:18px}
.card .row small{font-size:13px;min-width:80px}
.login-row{border-top:1px solid #edf0f6;margin-top:9px;padding-top:9px;font-size:13px}
.grow{min-width:0;overflow-wrap:anywhere}
select{width:100%;margin-top:4px;display:block;background:white;color:var(--ink);font-size:15px;padding:10px;border:1px solid var(--line);border-radius:8px;height:43px}
.success{background:#def7ef;color:#136a56;border-radius:10px;padding:14px}
dialog{max-width:min(420px,90vw);padding:30px;color:var(--ink)}
dialog h2{margin:0;font-size:22px}
dialog::backdrop{background:#0c12399c;backdrop-filter:blur(4px)}
dialog .row{justify-content:flex-end;margin-top:24px}
.exit{background:#be2548;color:white;border-color:transparent}
@media(max-width:900px){.side{white-space:nowrap;flex:none}}
@media(max-width:600px){.hero{padding:20px}.hero .grow{flex-basis:100%}.card{padding:15px}.login-row .grow{flex-basis:40%}.card .row{gap:7px}}
</style>
