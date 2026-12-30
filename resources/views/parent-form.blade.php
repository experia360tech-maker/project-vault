<a href="{{ route('projects',['group'=>$active]) }}">← Back to websites</a>
<h1>{{ $id?'Edit parent':'New parent' }}</h1>
<form class="panel" method="post" action="{{ route('parent.save',$id?[$id]:[]) }}">
@csrf
<input type="hidden" name="version" value="{{ old('version',$parents[$id]['version']??0) }}">
<label>Parent project name<input name="name" required autofocus maxlength="80" placeholder="Ecommerce" value="{{ old('name',$parents[$id]['name']??'') }}"></label>
@include('project-details',['record'=>$parents[$id]??[]])
<label class="notes-field">Parent notes (optional)
<textarea name="notes" maxlength="5000" rows="5" placeholder="Add context, reminders or setup instructions">{{ old('notes',$parents[$id]['notes']??'') }}</textarea>
</label>
<p>{{ $id?'Renaming this parent keeps all its websites together.':'You can add websites after saving the parent.' }}</p>
<button class="primary">Save parent</button> <a class="action" href="{{ route('projects',['group'=>$active]) }}">Cancel</a>
</form>
