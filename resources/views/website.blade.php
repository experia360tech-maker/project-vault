<a href="{{ route('projects',['group'=>$active]) }}">← Back to websites</a>
<h1>{{ $site?'Edit website':'Add website' }}</h1>
@if($site)
@include('deployment-details')
@endif
@if(!$parents)
<p>Create a parent project first.</p><a class="action primary" href="{{ route('parent.create') }}">New parent</a>
@else
<form class="panel" method="post" action="{{ route('save',$id?[$id]:[]) }}">
@csrf
<input type="hidden" name="version" value="{{ old('version',$site['version']??'') }}">
<div class="grid"><label>Website name<input required name="name" maxlength="120" value="{{ old('name',$site['name']??'') }}"></label>
<label>Parent project<select name="parent_id" required>
@foreach($parents as $key=>$group)<option value="{{ $key }}" @selected(old('parent_id',$active)===$key)>{{ $group['name'] }}</option>@endforeach
</select></label></div>
@foreach(['frontend','backend'] as $side)
<section id="{{ $side }}"><b>{{ ucfirst($side) }}</b><div class="grid">
@foreach(['url'=>'URL','branch'=>'Git branch','platform'=>'Hosting platform'] as $field=>$label)
<label>{{ $label }}<input type="{{ $field==='url'?'url':'text' }}" name="{{ $side }}[{{ $field }}]" value="{{ old($side.'.'.$field,$site[$side][$field]??'') }}"></label>
@endforeach
<label>GitHub repository<input type="url" name="{{ $side }}_github" maxlength="255" placeholder="https://github.com/owner/repo" value="{{ old($side.'_github',$site[$side.'_github']??'') }}"></label>
</div></section>
@endforeach
@include('project-details',['record'=>$site??[]])
<label class="notes-field">Website notes (optional)
<textarea name="notes" maxlength="5000" rows="5" placeholder="Add context, reminders or setup instructions">{{ old('notes',$site['notes']??'') }}</textarea>
</label>
<section><b>Backend wake-up</b>
<p>Render backends support a custom health path. The configured Abasthan backend uses /api/v1/health only.</p>
<label>Health path<input name="health_path" required maxlength="160" value="{{ old('health_path',$site['health_path']??'/api/v1/health') }}"></label>
@foreach(['auto_wake'=>'Wake when I open the frontend','scheduled'=>'Include in parent schedules'] as $field=>$label)
<input type="hidden" name="{{ $field }}" value="0">
<label style="margin-top:12px"><input type="checkbox" name="{{ $field }}" value="1" @checked(old($field,$site[$field]??true))> {{ $label }}</label>
@endforeach
</section>
<button class="primary">Save website</button> <a class="action" href="{{ route('projects',['group'=>$active]) }}">Cancel</a>
</form>
@if($site)
<div class="panel">
<div class="row"><b class="grow">Role logins</b><a class="action" href="{{ route('role.create',$id) }}">＋ Add role</a></div>
@foreach($site['accounts'] as $key=>$item)
<section class="row login-row">
<div class="grow"><b>{{ $item['role'] }}</b><span class="identifier">{{ $item['login'] }}</span></div>
@include('copy-actions',['websiteId'=>$id])
<a href="{{ route('role.edit',[$id,$key]) }}">Edit login</a></section>
@endforeach
</div>
<form action="{{ route('delete',$id) }}" method="post" onsubmit="return confirm('Delete this website and all its logins permanently?')">@csrf @method('DELETE')
<input type="hidden" name="version" value="{{ $site['version'] }}"><button class="danger">Delete website</button></form>
@else
<p>Save the website to add role logins.</p>
@endif
@endif
