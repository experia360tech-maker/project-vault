<div class="copy-actions">
    <button type="button" class="copy" data-copy="login">
        <svg><use href="#copy"/></svg>Copy {{ str_contains($item['login'],'@')?'email':'username' }}
    </button>
    @if(isset($item['password']))
    <button type="button" class="copy primary" data-copy="password" data-url="{{ route('reveal',[$websiteId,$key]) }}">
        <svg><use href="#copy"/></svg>Copy password
    </button>
    @elseif(!request()->routeIs('website.show'))
    <a class="action" href="{{ route('role.edit',[$websiteId,$key]) }}">Set password</a>
    @endif
</div>
