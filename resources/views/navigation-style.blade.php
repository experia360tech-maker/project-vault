<style>
#sidebar{
    padding:0 14px 16px;
    background:radial-gradient(ellipse at 0 0,#20594d,transparent 48%),linear-gradient(165deg,#10362f,#081f1d);
    border-right:1px solid #ffffff10;
    overflow:hidden
}
#sidebar .brand{color:white;padding:20px 5px 20px 8px;margin:0 0 15px;border-bottom:1px solid #ffffff18;text-decoration:none}
#sidebar .mark{width:37px;height:37px;border-radius:12px;padding:7px;color:#123c32;background:linear-gradient(140deg,#e3ffb3,#9ce7b7);box-shadow:0 4px 18px #06231e52}
.side-scroll{overflow-y:auto;min-height:0;flex:1;scrollbar-width:thin;scrollbar-color:#ffffff38 transparent;padding:3px}
#sidebar .side{font-size:14px;min-height:45px;margin-bottom:4px;padding:11px 12px;transition:background .16s,color .16s}
#sidebar .side:not(.active):hover{background:#ffffff12;color:white}
#sidebar .side.active{background:linear-gradient(110deg,#ddf7a9,#b6efbc);color:#113a2b}
#sidebar .add-mark{width:15px;margin-left:auto}
#sidebar h2{display:flex;align-items:center;justify-content:space-between;padding:22px 11px 12px;font-size:10px;color:#a2c4b9}
#sidebar h2 span{font-size:11px;letter-spacing:0}
.folders .side{--folder:#84dbbf}
.folders .side:nth-child(4n+2){--folder:#f9bd87}
.folders .side:nth-child(4n+3){--folder:#b8afff}
.folders .side:nth-child(4n){--folder:#99d2ff}
.folders .side:not(.active) svg{color:var(--folder);fill:color-mix(in srgb,var(--folder) 18%,transparent)}
.folders b{min-width:24px;text-align:center;font-variant-numeric:tabular-nums}
#sidebar .new-parent{margin:12px 0;border:1px dashed #bbdfd046;justify-content:center;font-size:13px}
#sidebar .viewer-access{background:transparent;color:#c4d7d0;border:1px solid #ffffff20;margin-top:12px;flex:none}
#viewer-dialog strong{color:var(--ink);overflow-wrap:anywhere}
#sidebar .profile{margin-top:15px;padding:12px 10px;border-radius:15px;background:#ffffff0a;border:1px solid #ffffff1a;gap:10px}
.profile .avatar{background:linear-gradient(130deg,#ffe8be,#ffb696);color:#60331d}
.profile small{margin-top:2px}
.dashboard header{position:sticky;top:0;z-index:2;background:color-mix(in srgb,var(--surface) 92%,transparent);backdrop-filter:blur(18px);box-shadow:0 4px 20px #0c332805}
html:has(.dashboard){scroll-padding-top:88px}
header nav{gap:10px}
header nav>b{font-size:14px;letter-spacing:-.2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
header .crumb{width:14px;height:14px}
header .utilities{align-items:center;gap:3px}
header nav :is(.menu,.utilities button){color:var(--ink);background:transparent;border:1px solid transparent;border-radius:11px}
header nav .menu{margin-right:5px;background:var(--soft)}
header nav :is(.menu,.utilities button):hover{color:var(--green);background:var(--soft);border-color:var(--line)}
#jump-search{background:var(--paper);border:1px solid var(--line);color:var(--muted);font-size:13px;font-weight:450;gap:9px;padding-inline:12px 8px;margin-right:10px}
#jump-search svg{width:16px}
#jump-search kbd{border:1px solid var(--line);background:var(--surface);border-radius:5px;padding:2px 6px;margin-left:16px;font:12px monospace}
#theme[aria-pressed=true] svg:first-child,#theme:not([aria-pressed=true]) svg:last-child{display:none}
#bell{position:relative}
#alerts{position:absolute;top:-3px;right:-3px;min-width:18px;line-height:16px;border:2px solid var(--surface);background:#bc432c;color:white;font-size:10px;padding:0 4px}
.dashboard header .logout{border:1px solid var(--line);background:var(--surface);color:var(--ink);border-radius:11px;padding:9px 12px;white-space:nowrap}
.dashboard header .logout:hover{background:#ffede7;color:#943521}
.drawer-shade{display:none}
@media(max-width:1100px){#jump-search{display:none}}
@media(max-width:960px){
    #sidebar{width:min(290px,88vw);top:66px}
    .expanded .drawer-shade{display:block;position:fixed;inset:66px 0 0;z-index:2;background:#041c1966;backdrop-filter:blur(3px)}
    .expanded header{z-index:3}
    body.expanded{overflow:hidden}
}
@media(max-width:740px){
    header nav{gap:5px;width:94%}
    header nav .menu{margin:0}
    header .utilities{gap:0}
    .dashboard header .logout{padding:9px}
    header nav>b{font-size:13px}
}
</style>
