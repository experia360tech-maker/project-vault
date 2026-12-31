@php
    $liveUrl = $site['frontend']['url'] ?? '';
    $notes = $site['notes'] ?? '';
    preg_match('~^Previous Vercel URL:[ \t]*(https://[a-z0-9-]+\.vercel\.app/?)[ \t]*\r?$~im', $notes, $previous);
    $links = [
        'Live domain' => preg_match('~^https?://~i', $liveUrl) ? $liveUrl : null,
        'Previous Vercel URL' => $previous[1] ?? null,
        'Backend URL' => $site['backend']['url'] ?? null,
    ];
    $today = now('Asia/Kolkata')->startOfDay();
    $cutoff = $today->copy()->addDays(30)->toDateString();
@endphp
<section class="panel deployment-details" aria-labelledby="deployment-heading">
    @if(request()->routeIs('website.show'))
    <h2 id="deployment-heading">Domain &amp; deployment details</h2>
    @else
    <div class="eyebrow">Domain &amp; deployment details</div>
    <h2 id="deployment-heading">{{ $site['name'] }}</h2>
    @endif
    <div class="grid">
        @foreach(['frontend','backend'] as $side)
        <div><small>{{ ucfirst($side) }} hosting</small><strong>{{ $site[$side]['platform'] ?? 'Not recorded' }}</strong></div>
        @endforeach
    </div>
    @foreach($links as $label=>$url)
    <div class="row domain-link">
        <div class="grow">
            <small>{{ $label }}</small>
            @if($url)
            <a class="saved-url" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $url }}</a>
            @else
            <strong>Not recorded</strong>
            @endif
        </div>
        @if($url)
        <button type="button" aria-label="Copy {{ $label }}" class="copy-url"><svg><use href="#copy"/></svg>Copy URL</button>
        <a class="action {{ $loop->first?'primary':'' }}" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ match($label) { 'Live domain'=>'Open website', 'Backend URL'=>'Open backend', default=>'Open deployment' } }} ↗</a>
        @endif
    </div>
    @endforeach
    <div class="grid expiry-details">
        @foreach(['domain_expiry'=>'Domain expiry','hosting_expiry'=>'Hosting expiry'] as $field=>$label)
        @php
            $date = $site[$field] ?? null;
            $status = match (true) {
                !$date => 'Not set',
                $date < $today->toDateString() => 'Expired',
                $date === $today->toDateString() => 'Expires today',
                $date <= $cutoff => 'Due soon',
                default => 'Active',
            };
        @endphp
        <div>
            <small>{{ $label }}</small>
            @if($date)<time datetime="{{ $date }}">{{ $date }}</time>@endif
            <span class="expiry-badge" data-expiry-status="{{ $status }}">{{ $status }}</span>
        </div>
        @endforeach
    </div>
    @if($notes !== '')
    <details class="project-notes" open><summary>Website notes</summary><div>{{ $notes }}</div></details>
    @endif
</section>
<style>
.deployment-details small{display:block;margin-bottom:4px}
.domain-link{border-block-start:1px solid var(--line);padding:16px 0}
.domain-link button,.domain-link a.action{font-size:13px;padding:9px 12px}
.deployment-details .expiry-details{border-top:1px solid var(--line);padding-top:18px;margin:0 0 16px}
.expiry-badge{display:inline-block;background:var(--soft);padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600}
.expiry-details time{margin-right:8px;font-variant-numeric:tabular-nums}
[data-expiry-status="Active"]{background:#daf5e6;color:#145f42}
[data-expiry-status="Due soon"]{background:#fff1cc;color:#74440b}
[data-expiry-status="Expired"],[data-expiry-status="Expires today"]{background:#ffe3dc;color:#933523}
@media(max-width:740px){
.domain-link .grow{flex-basis:100%}
.domain-link{gap:8px}
.domain-link button,.domain-link a.action{flex:auto}
}
</style>
<script>
document.querySelectorAll('.copy-url').forEach(button => {
    button.onclick = async () => {
        const link = button.closest('.domain-link').querySelector('.saved-url')
        try {
            await navigator.clipboard.writeText(link.getAttribute('href'))
            notifyCopy('URL copied')
        } catch {
            notifyCopy('Copy failed. Copy the link manually or check clipboard access.')
        }
    }
})
</script>
