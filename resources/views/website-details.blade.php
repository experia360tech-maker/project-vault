<div class="row title">
    <div class="grow">
        <a href="{{ route('projects',['group'=>$active]) }}">← {{ $parents[$active]['name'] }}</a>
        <h1>{{ $site['name'] }}</h1>
    </div>
    @unless($readOnly)
    <a class="action primary" href="{{ route('website.edit',$id) }}"><svg><use href="#edit-icon"/></svg>Edit website</a>
    @endunless
</div>
@include('deployment-details')
<section class="panel">
    <h2>Repositories and branches</h2>
    @foreach(['github'=>'Project','frontend_github'=>'Frontend','backend_github'=>'Backend'] as $field=>$label)
    <div class="row login-row">
        <strong>{{ $label }}</strong>
        <div class="grow">
            @if(isset($site[$field]))
            <a href="{{ $site[$field] }}" target="_blank" rel="noopener noreferrer">{{ $site[$field] }} ↗</a>
            @else
            <small>No repository recorded</small>
            @endif
        </div>
        @if($field!=='github' && !empty($site[strtolower($label)]['branch']))
        <code>{{ $site[strtolower($label)]['branch'] }}</code>
        @endif
    </div>
    @endforeach
</section>
<section class="panel">
    <h2>Role logins ({{ count($site['accounts']) }})</h2>
    @forelse($site['accounts'] as $key=>$item)
    <div class="row login-row">
        <div class="grow"><b>{{ $item['role'] }}</b><span class="identifier">{{ $item['login']??'' }}</span></div>
        @unless($readOnly)
        @include('copy-actions',['websiteId'=>$id])
        @endunless
    </div>
    @empty
    <p>No role logins saved.</p>
    @endforelse
</section>
