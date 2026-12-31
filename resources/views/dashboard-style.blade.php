<style>
.menu{display:inline-flex!important;padding:9px}
.utilities,.modes{display:flex;gap:5px;margin-left:auto}
.utilities button,.modes button{min-width:39px;height:39px;padding:8px}
.utilities button{border-color:transparent}
.dashboard .logout{margin-left:0}
#notifications{width:min(540px,94vw);overflow-wrap:anywhere}
#notifications .row{justify-content:space-between}
#failures button{width:100%;margin:4px 0;justify-content:flex-start;overflow-wrap:anywhere}
.insights{display:grid;grid-template-columns:1fr 1.2fr;gap:16px;margin-bottom:20px}
.insights section{background:var(--surface);border:1px solid var(--line);border-radius:18px;box-shadow:var(--shadow);padding:18px 24px}
.insights h2{font-size:17px}
.coverage{display:flex;align-items:center;gap:20px}
#ring{display:grid;place-items:center;border-radius:50%;width:86px;aspect-ratio:1;background:conic-gradient(var(--accent) var(--coverage),var(--soft) 0)}
#ring strong{display:grid;place-items:center;width:68px;aspect-ratio:1;border-radius:50%;background:var(--surface);font-size:20px;letter-spacing:-.7px}
.deployments>div{display:grid;grid-template-columns:66px 1fr auto;gap:12px;align-items:center;font-size:13px;margin-top:7px}
progress{width:100%;height:10px;accent-color:var(--accent)}
.deployments div:last-child progress{accent-color:#38bdf8}
.filters{padding:0 24px 18px;gap:8px}
.filters select{width:auto;margin:0;font-size:13px;max-width:100%}
.modes [aria-pressed=true],#theme[aria-pressed=true]{background:var(--primary);color:white}
.tiles{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,315px),1fr));gap:14px;padding:16px;background:var(--paper);align-items:start}
.tiles .headings{display:none}
.tiles .card{background:var(--surface);border-radius:15px;border:1px solid var(--line);overflow:hidden}
.tiles .columns{grid-template-columns:minmax(0,1fr) 68px 84px;gap:14px 8px;padding:18px}
.site-actions{display:flex;gap:4px}
.site-actions .edit{width:40px;height:40px;color:var(--accent);background:var(--soft)}
.site-actions .edit:hover{box-shadow:inset 0 0 0 1px var(--accent)}
.site-actions svg{width:18px;height:18px}
.tiles .columns .identity{grid-column:1/-1}
.tiles .columns .logins{grid-area:2/1/3/3;justify-self:start}
.tiles .columns .site-actions{grid-area:2/3}
@media(max-width:480px){
.columns .identity{grid-column:1/-1}
.columns .logins{grid-area:2/1/3/3;justify-self:start}
.columns .site-actions{grid-area:2/3}
}
.tiles .deployment{grid-column:1/-1;display:flex;flex-wrap:wrap;gap:8px;align-items:center;border-top:1px solid var(--line);padding-top:12px;min-width:0}
.tiles .mobile{display:inline!important;min-width:65px;color:var(--muted);font-size:12px}
.tiles .roles{padding-inline:14px}
.tiles .copy-actions{flex-basis:100%;order:3}
.tiles .api-controls{width:100%}
@media(min-width:961px){
.collapsed aside{display:none}
.collapsed .workspace{margin:0}
}
@media(max-width:740px){
.insights{grid-template-columns:1fr;gap:10px}
.insights section{padding:14px 17px}
.filters{padding:0 15px 15px}
.filters select{flex:1 1 40%;min-width:0;padding:7px}
.tiles{padding:8px}
.tiles .columns{padding:13px}
.utilities,nav{gap:4px}
nav>b{overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
.dashboard .logout{font-size:0;gap:0}
.menu,.utilities button,.dashboard .logout{min-width:38px;min-height:40px}
.deployment{min-width:0;flex-wrap:wrap}
.renewals .grow{flex-basis:100%}
}
:root[data-theme=dark]{color-scheme:dark;--ink:#f8fafc;--muted:#94a3b8;--line:#263449;--paper:#090e1a;--surface:#151e30;--soft:#1e293b;--accent:#a5b4fc;--primary:#625fee;--header:#111827}
[data-theme=dark] :is(.sites,.panel,dialog,.monitor,.schedule-footer,.login,button,a.action,.edit,input:not([type=checkbox]),select,textarea,#search){background:var(--surface);border-color:var(--line);color:var(--ink)}
[data-theme=dark] :is(.dashboard .logout,.roles,.headings,.project-notes,.panel section:target,.schedule-switch,.health-bar,.card .columns:hover,.card .columns:focus-within,.logins,.api-result,.totals span,button:hover,a.action:hover,.edit:hover,#count){background:var(--soft);color:var(--ink)}
[data-theme=dark] :is(.eyebrow,label,.identifier,.deployment .missing,.headings){color:var(--muted)}
[data-theme=dark] :is(.project-notes summary,.card a.repo,.wake-one,.toggle){color:var(--accent)}
[data-theme=dark] :is(.primary,.modes [aria-pressed=true],#theme[aria-pressed=true],.weekdays input:checked+span){background:var(--primary);color:white;border-color:#818cf8}
[data-theme=dark] :is(.danger,.exit){background:#542d29;color:#ffbcb1}
[data-theme=dark] .card{border-color:var(--line)}
[data-theme=dark] .renewals{background:#382d1a;color:#ffe0ac;border-color:#644e30}
[data-theme=dark] .urgent{color:#ffae94}
[data-theme=dark] .success{background:#204631;color:#c4f4d6}
[data-theme=dark] :is(button.primary,a.primary):hover{background:#4338ca}
[data-theme=dark] .stat svg{background:#312e81;color:#c7d2fe}
[data-theme=dark] .stat:nth-child(2) svg{background:#172e58;color:#93c5fd}
[data-theme=dark] .stat:last-child svg{background:#3b2569;color:#ddd6fe}
</style>
