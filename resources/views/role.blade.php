@php($item=$site['accounts'][$account]??null)
<a href="{{ route('website.edit',$id) }}">← {{ $site['name'] }}</a>
<h1>{{ $item?'Edit role login':'Add role login' }}</h1>
<form class="panel" method="post" action="{{ route('role.save',[$id,$account]) }}">
@csrf
<input type="hidden" name="version" value="{{ old('version',$site['version']) }}">
<div class="grid">
<label>Role<input required name="role" maxlength="60" value="{{ old('role',$item['role']??'') }}"></label>
<label>Email or username<input required name="login" maxlength="180" value="{{ old('login',$item['login']??'') }}"></label>
@include('password-field',['fieldName'=>'password','hint'=>isset($item['password'])?'Leave blank to keep':'Set password','purpose'=>'new-password'])
</div>
@if(isset($item['password']))
<section class="row"><button type="button" data-url="{{ route('reveal',[$id,$account]) }}" onclick="reveal(this)">Reveal</button><output></output>
<label><input type="checkbox" name="clear" value="1"> Clear saved password</label></section>
@endif
<div class="row"><button class="primary">Save login</button><a class="action" href="{{ route('website.edit',$id) }}">Cancel</a>
@if($item)<button class="danger" name="remove" value="1" onclick="return confirm('Remove this login?')">Remove login</button>@endif</div>
</form>
