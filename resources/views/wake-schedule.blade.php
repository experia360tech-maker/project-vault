@php
    $days = $errors->any() ? (array)old('days', []) : $schedule['days'];
    $times = (array)old('times', $schedule['times']);
    $recent = $schedule['lastSeen'] && now()->timestamp - $schedule['lastSeen'] < 150;
@endphp
<dialog id="schedule" aria-labelledby="schedule-title">
    <form method="post" action="{{ route('monitor.schedule',$active) }}">
        @csrf
        <div class="schedule-head">
            <div class="row">
                <div class="grow">
                    <small>{{ $parents[$active]['name'] }}</small>
                    <h2 id="schedule-title">Wake-up schedule</h2>
                </div>
                <button type="button" data-dismiss aria-label="Close schedule">×</button>
            </div>
        </div>
        <div class="schedule-body">
            @if($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
            <label class="schedule-switch">
                <span class="grow"><b>Automatic wake-ups</b><small id="schedule-summary" aria-live="polite"></small></span>
                <input type="hidden" name="enabled" value="0">
                <input type="checkbox" role="switch" aria-label="Automatic wake-ups" name="enabled" value="1" @checked(old('enabled',$schedule['enabled']))>
            </label>
            <div class="schedule-line">
                <b id="repeat-label">Repeat on</b>
                <div>
                    <button type="button" data-days="5">Weekdays</button>
                    <button type="button" data-days="7">Every day</button>
                </div>
            </div>
            <div class="weekdays" role="group" aria-labelledby="repeat-label">
                @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                <label>
                    <input type="checkbox" name="days[]" value="{{ $loop->iteration }}" @checked(in_array($loop->iteration,$days))>
                    <span>{{ $day }}</span>
                </label>
                @endforeach
            </div>
            <div class="schedule-line"><b>Start times</b><small>IST · UTC+05:30</small></div>
            <div class="time-grid">
                @for($i=0;$i<4;$i++)
                <div class="time-slot" @if($i && empty($times[$i])) hidden @endif>
                    <input type="time" name="times[]" aria-label="Start time {{ $i+1 }}" value="{{ $times[$i]??'' }}" @required(!$i)>
                    @if($i)<button type="button" aria-label="Remove time">×</button>@endif
                </div>
                @endfor
            </div>
            <button type="button" id="add-slot">＋ Add time</button>
            <div class="worker-info" data-recent="{{ (int)$recent }}">
                <b>{{ $recent?'Scheduler active':($schedule['lastSeen']?'Scheduler check-in overdue':'No scheduler check-in yet') }}</b>
                @if($schedule['lastSeen'])
                    <small>Last check-in {{ now()->setTimestamp($schedule['lastSeen'])->timezone('Asia/Kolkata')->format('d M, H:i') }} IST</small>
                @endif
                @unless($recent)<small>On Render, run <code>php artisan schedule:work</code> in a background worker connected to this vault.</small>@endunless
            </div>
        </div>
        <div class="row schedule-footer">
            <button type="button" data-dismiss>Cancel</button>
            <button class="primary">Save schedule</button>
        </div>
    </form>
</dialog>
<style>
#schedule-open span{border-radius:16px;background:#f1f5f9;color:#475569;padding:2px 9px;font-size:12px}
#schedule-open [data-on="1"]{background:#d1fae5;color:#065f46}
#schedule{padding:0;width:min(510px,95vw);max-height:94dvh;border:0;box-shadow:0 24px 80px #0f172a55}
.schedule-head{background:linear-gradient(95deg,#0f172a 38%,#4338ca);color:white;padding:21px 26px}
.schedule-head small{color:#e0e7ff;font-weight:600;letter-spacing:.4px}
.schedule-head h2{font-size:24px}
.schedule-head button,.time-slot button{font-size:22px;padding:0;width:34px;height:34px;border:0}
.schedule-head button{color:white;background:#ffffff1c;border-radius:50%}
.schedule-body{padding:20px 26px}
.schedule-switch,.schedule-line,.time-slot{display:flex;align-items:center;justify-content:space-between;gap:10px}
.schedule-switch{background:#eef2ff;border-radius:14px;padding:15px;font-size:15px;cursor:pointer}
.schedule-switch small,.worker-info small{display:block;font-weight:400;margin-top:3px}
.schedule-switch input[type=checkbox]{appearance:none;margin:0;flex:none;width:46px;height:26px;border-radius:25px;background:#64748b;padding:3px;cursor:pointer}
.schedule-switch input:checked{background:var(--primary)}
.schedule-switch input:after{content:"";display:block;width:20px;height:20px;background:white;border-radius:50%;transition:transform .15s}
.schedule-switch input:checked:after{transform:translateX(20px)}
.schedule-line{margin:20px 0 9px;flex-wrap:wrap}
.schedule-line button,#add-slot{border:0;color:var(--accent);padding:4px 6px;font-size:13px}
.weekdays{display:grid;grid-template-columns:repeat(7,1fr);gap:6px}
.weekdays label{position:relative}
.weekdays input{position:absolute;inset:0;width:100%;height:100%;margin:0;opacity:0;cursor:pointer}
.weekdays span{display:block;text-align:center;border-radius:10px;padding:10px 0;border:1px solid var(--line)}
.weekdays input:checked+span{background:var(--primary);color:white;border-color:var(--accent)}
.weekdays input:focus-visible+span{outline:3px solid #818cf8}
.time-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
.time-slot{border:1px solid var(--line);border-radius:10px;padding-right:5px;gap:0}
#schedule input[type=time]{margin:0;border:0;min-width:0;height:40px}
#add-slot{margin:8px 0}
.worker-info{border-top:1px solid var(--line);padding-top:14px;margin-top:10px;font-size:13px}
.worker-info b:before{content:"";display:inline-block;background:#f59e0b;border-radius:50%;width:8px;height:8px;margin-right:7px}
.worker-info[data-recent="1"] b:before{background:#10b981}
.schedule-footer{position:sticky;bottom:0;background:white;border-top:1px solid var(--line);padding:15px 26px}
@media(max-width:460px){.schedule-body,.schedule-head,.schedule-footer{padding:16px}.weekdays{gap:3px}.weekdays span{font-size:11px}.time-grid{grid-template-columns:1fr}}
</style>
<script>
(()=>{
    const modal=document.querySelector('#schedule')
    const form=modal.querySelector('form')
    const enabled=form.querySelector('[role=switch]')
    const days=[...form.querySelectorAll('.weekdays input')]
    const slots=[...form.querySelectorAll('.time-slot')]
    const add=form.querySelector('#add-slot')
    function update(){
        const count=days.filter(day=>day.checked).length
        const times=new Set(slots.map(slot=>slot.querySelector('input').value).filter(Boolean))
        days[0].setCustomValidity(enabled.checked&&!count?'Choose at least one day.':'')
        form.querySelector('#schedule-summary').textContent=!enabled.checked?'Off · Your settings will be saved for later.':
            !count?'Choose at least one day.':count*times.size+' wake-ups per week'
        add.hidden=slots.every(slot=>!slot.hidden)
    }
    function reset(){
        form.reset()
        slots.forEach((slot,i)=>slot.hidden=i>0&&!slot.querySelector('input').value)
        update()
    }
    document.querySelector('#schedule-open').onclick=()=>{reset();modal.showModal()}
    form.querySelectorAll('[data-dismiss]').forEach(button=>button.onclick=()=>modal.close())
    form.querySelectorAll('[data-days]').forEach(button=>button.onclick=()=>{
        days.forEach((day,index)=>day.checked=index<Number(button.dataset.days))
        update()
    })
    add.onclick=()=>{
        const slot=slots.find(slot=>slot.hidden)
        if(!slot)return
        slot.hidden=false
        slot.querySelector('input').focus()
        update()
    }
    slots.slice(1).forEach(slot=>slot.querySelector('button').onclick=()=>{
        slot.querySelector('input').value=''
        slot.hidden=true
        update()
        add.focus()
    })
    form.oninput=update
    update()
    @if($errors->any()) modal.showModal() @endif
})()
</script>
