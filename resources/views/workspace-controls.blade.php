<dialog id="shortcuts" aria-labelledby="shortcut-heading">
    <form method="dialog" class="row"><h2 id="shortcut-heading" class="grow">Keyboard shortcuts</h2><button>Close</button></form>
    <p>B · Toggle sidebar<br>T · Change theme<br>? · Show shortcuts<br>Esc · Close dialog or mobile menu</p>
    @if($page==='projects')
    <p>/ · Search websites<br>G · Grid view<br>L · List view<br>N · Notifications</p>
    @endif
</dialog>
<script>
{
    const menu = document.querySelector('.menu')
    const mobile = matchMedia('(max-width:960px)')
    const theme = document.querySelector('#theme')
    function syncMenu() {
        const open = mobile.matches ? document.body.classList.contains('expanded') : !root.classList.contains('collapsed')
        menu.setAttribute('aria-expanded', String(open))
        document.querySelector('main').inert = mobile.matches && open
    }
    menu.onclick = () => {
        if (mobile.matches) document.body.classList.toggle('expanded')
        else preference('sidebar', root.classList.toggle('collapsed') ? 'closed' : 'open')
        syncMenu()
    }
    mobile.onchange = () => {
        document.body.classList.remove('expanded')
        syncMenu()
    }
    syncMenu()
    document.addEventListener('click', event => {
        if (mobile.matches && !event.target.closest('aside,.menu')) mobile.onchange()
    })
    theme.setAttribute('aria-pressed', String(root.dataset.theme === 'dark'))
    theme.onclick = () => {
        root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark'
        preference('theme', root.dataset.theme)
        theme.setAttribute('aria-pressed', String(root.dataset.theme === 'dark'))
    }
    document.querySelector('#help').onclick = () => document.querySelector('#shortcuts').showModal()
    const jumpSearch = document.querySelector('#jump-search')
    if (jumpSearch) jumpSearch.onclick = () => {
        const input = document.querySelector('#search')
        input.scrollIntoView({block:'center'})
        input.focus({preventScroll:true})
    }
    const bell = document.querySelector('#bell')
    if (bell) bell.onclick = () => document.querySelector('#notifications').showModal()
    document.addEventListener('keydown', event => {
        if (event.ctrlKey || event.metaKey || event.altKey || event.repeat || event.isComposing ||
            document.querySelector('dialog[open]') || event.target.closest('input,textarea,select,[contenteditable]')) return
        const key = event.key.toLowerCase()
        if (key === 'escape' && mobile.matches) mobile.onchange()
        const target = {'?':'#help', b:'.menu', t:'#theme', n:'#bell', g:'[data-mode=grid]', l:'[data-mode=list]', '/':'#search'}[key]
        const control = target && document.querySelector(target)
        if (!control) return
        event.preventDefault()
        if (key === '/') {
            if (mobile.matches) mobile.onchange()
            jumpSearch.click()
        }
        else control.click()
    })
}
</script>
