<section class="monitor">
    <div class="row">
        <div class="grow">
            <h2><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12h5l3-9 4 18 3-9h5"/></svg>Backend health</h2>
            <small>{{ $active?$parents[$active]['name']:'All parent projects' }} · Last recorded results</small>
        </div>
        @if($active && !$readOnly)
        <button type="button" id="schedule-open" aria-haspopup="dialog" aria-controls="schedule">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v5m10-5v5M3 11h18m-14 4h2m4 0h2"/></svg>
            Schedule <span data-on="{{ (int)$schedule['enabled'] }}">{{ $schedule['enabled']?'On':'Off' }}</span>
        </button>
        @endif
        @unless($readOnly)
        <button type="button" data-batch="check" disabled>Check status</button>
        <button type="button" data-batch="wake" class="primary" disabled>Wake up all</button>
        @endunless
    </div>
    <div class="health-bar" aria-hidden="true"></div>
    <div class="row totals" aria-live="polite"></div>
    <small id="monitor-note" role="status">Checking saved results…</small>
</section>
@if($active && !$readOnly)
@include('wake-schedule')
@endif
<dialog id="history" aria-labelledby="history-name">
    <h2 id="history-name"></h2>
    <p>Latest checks · local time</p>
    <div id="entries"></div>
    <form method="dialog"><button>Close</button></form>
</dialog>
<style>
.monitor{padding:22px 24px;background:white;border:1px solid var(--line);border-radius:18px;margin-bottom:20px;box-shadow:var(--shadow)}
.monitor h2{display:flex;gap:9px;align-items:center}
.monitor h2 svg{color:var(--accent);width:23px;height:23px}
.monitor .grow{overflow-wrap:anywhere}
.health-bar{display:flex;gap:3px;height:7px;border-radius:10px;overflow:hidden;margin-top:18px;background:#f1f5f9}
.health-bar i,.totals span:before{background:var(--signal,#cbd5e1)}
.totals span:before{content:"";display:inline-block;width:7px;height:7px;border-radius:50%;margin-right:6px}
.totals span{border-radius:20px}
[data-health="Online"],[data-state="Online"]{--signal:#10b981}
[data-health="Pending"],[data-state="Pending"]{--signal:#f59e0b}
[data-health="Failed"],[data-state="Failed"]{--signal:#ef4444}
[data-health="Unchecked"],[data-state="Unchecked"]{--signal:#94a3b8}
#monitor-note{display:block;font-size:12px}
.monitor .grow{min-width:170px}
.totals{margin:16px 0 10px;gap:8px}
.totals span,.api-result,.wake-one{font-size:12px;font-weight:600;padding:5px 9px;border-radius:8px;color:#50645e;background:#f1f5f9;border:0}
[data-state="Online"]{background:#d1fae5!important;color:#065f46!important}
[data-state="Pending"]{background:#fff1d7!important;color:#86540c!important}
[data-state="Failed"]{background:#ffe4e6!important;color:#be123c!important}
.api-controls{display:flex;flex-wrap:wrap;gap:5px;margin-top:6px}
.wake-one{background:var(--surface);border:1px solid var(--line);color:var(--accent)}
.api-result:hover,.wake-one:hover{text-decoration:underline}
.monitor button:disabled,.wake-one:disabled{cursor:wait;opacity:.6}
#entries{font-size:13px;margin:16px 0}
#entries div{padding:8px 0;border-top:1px solid var(--line)}
@media(max-width:740px){.deployment{flex-wrap:wrap}.api-controls{width:100%}.monitor{padding:16px}.monitor .grow{flex-basis:100%}.monitor button{flex:auto}.api-result,.wake-one{padding:9px 12px}}
</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{
    const scope = {scope: @js($active?'parent':'all'), key: @js($active??'')}
    const cards = [...document.querySelectorAll('[data-site]')]
    const batches = [...document.querySelectorAll('[data-batch]')]
    const note = document.querySelector('#monitor-note')
    const history = document.querySelector('#history')
    const results = {}
    let timer, loading = false, revision = 0
    function summary(entry){
        return [new Date(entry.time*1000).toLocaleString(), entry.mode, entry.code?'HTTP '+entry.code:'',entry.error || (!entry.code?'No response':''),entry.ms===null?'':entry.ms+' ms'].filter(Boolean).join(' · ')
    }
    function draw(){
        const totals = {'Online':0,'Pending':0,'Failed':0,'Unchecked':0,'Not configured':0}
        for(const card of cards){
            const item = results[card.dataset.site]
            if(!item)continue
            const latest = item.history[0]
            const state = !item.available?'Not configured':item.pending?'Pending':item.expired?'Failed':!latest?'Unchecked':latest.ok?'Online':'Failed'
            totals[state]++
            const button = card.querySelector('.api-result')
            button.dataset.state = state
            button.textContent = item.pending?(item.retrying?'Retrying…':'Checking…'):item.expired?'Expired':(latest?.error || state) + (latest?.code?' '+latest.code:'')
            button.title = latest?summary(latest):'View check history'
            const wake = card.querySelector('.wake-one')
            if (wake) {
                wake.hidden = !item.available
                wake.disabled = item.pending || loading
            }
        }
        document.dispatchEvent(new Event('health-updated'))
        const count = cards.length-totals['Not configured']
        batches.forEach(button=>button.disabled=loading||!count||!!totals.Pending)
        if (batches.length) batches[1].textContent = 'Wake up all ('+count+')'
        const badges = document.querySelector('.totals')
        const bar = document.querySelector('.health-bar')
        bar.replaceChildren()
        badges.replaceChildren()
        for(const [state,total] of Object.entries(totals)){
            if(!total && state==='Not configured')continue
            if(total){
                const segment = document.createElement('i')
                segment.style.flex = total
                segment.dataset.health = state
                bar.append(segment)
            }
            const badge = document.createElement('span')
            badge.dataset.state = state
            badge.textContent = total+' '+state
            badges.append(badge)
        }
        @if($readOnly)
        note.textContent = 'Select a status for history.'
        @else
        note.textContent = totals.Pending?'Waiting for health responses. Cold starts can take over a minute.': 'Select a status for history. Both actions contact the API.'+(totals['Not configured']?' Check the backend host and health path in Edit website.':'')
        @endif
        clearTimeout(timer)
        timer = setTimeout(refresh,totals.Pending?3000:60000)
    }
    async function refresh(){
        if(loading)return
        const current = ++revision
        try{
            const response=await fetch(@js(route('monitor.status'))+'?'+new URLSearchParams(scope),{headers:{Accept:'application/json'}})
            if(response.redirected){location.reload();return}
            if(!response.ok)throw Error()
            const data=await response.json()
            if(current!==revision)return
            Object.assign(results,data.sites)
            draw()
        }catch{
            note.textContent='Status unavailable. Retrying…'
            document.querySelector('#failures').textContent = note.textContent
            timer=setTimeout(refresh,15000)
        }
    }
    async function run(mode,card){
        if(loading)return
        loading=true
        revision++
        clearTimeout(timer)
        const selection=card?{scope:'site',key:card.dataset.site}:scope
        batches.forEach(button=>button.disabled=true)
        note.textContent='Requesting checks…'
        try{
            const response=await fetch(@js(route('monitor.run')),{
                method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},
                body:JSON.stringify({...selection,mode}),keepalive:true
            })
            if(response.redirected){location.reload();return}
            if(!response.ok)throw Error()
            Object.assign(results,(await response.json()).sites)
            loading=false
            draw()
            if(Object.keys(results).length<cards.length)refresh()
        }catch{
            loading=false
            draw()
            note.textContent='Could not queue checks. Refresh or try again shortly.'
        }
    }
    batches.forEach(button=>button.onclick=()=>run(button.dataset.batch))
    for(const card of cards){
        card.querySelector('.wake-one')?.addEventListener('click',()=>run('wake',card))
        card.querySelector('[data-auto-wake]')?.addEventListener('click',()=>{
            const item=results[card.dataset.site]
            if(item?.available!==false&&!item?.pending)run('launch',card)
        })
        card.querySelector('.api-result').onclick=()=>{
            const item=results[card.dataset.site]
            document.querySelector('#history-name').textContent=card.querySelector('strong').textContent
            const list=document.querySelector('#entries')
            list.replaceChildren()
            if(item?.expired)list.textContent='Check expired. Make sure the scheduler is running.'
            else if(!item?.history.length)list.textContent='No completed checks yet.'
            for(const entry of item?.history??[]){
                const row=document.createElement('div')
                row.textContent=summary(entry)
                list.append(row)
            }
            history.showModal()
        }
    }
    refresh()
})
</script>
