<div class="secret">
<label>Password
<input type="password" name="{{ $fieldName }}" placeholder="{{ $hint }}" autocomplete="{{ $purpose }}" @required($purpose==='current-password')>
</label>
<button type="button" class="toggle" aria-label="Show password" aria-pressed="false">Show</button>
</div>
