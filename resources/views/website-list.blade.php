<script>
{
    const records = document.querySelector('#records')
    const cards = [...records.querySelectorAll('.card')]
    const health = document.querySelector('#health')
    const access = document.querySelector('#access')
    const sort = document.querySelector('#sort')
    const modes = document.querySelectorAll('[data-mode]')
    const loginCount = card => card.querySelectorAll('.login-row').length
    const name = card => card.querySelector('.identity strong').textContent
    const covered = cards.filter(loginCount).length
    const percent = cards.length ? Math.round(100 * covered / cards.length) : 0
    document.querySelector('#ring').style.setProperty('--coverage', percent + '%')
    document.querySelector('#ring strong').textContent = percent + '%'
    document.querySelector('#coverage').textContent = covered + ' of ' + cards.length + ' websites have logins'
    document.querySelectorAll('.deployments progress').forEach((bar, index) => {
        bar.max = cards.length || 1
        bar.value = cards.filter(card => card.querySelectorAll('.deployment')[index].querySelector('[data-launch]')).length
        bar.nextElementSibling.textContent = bar.value + ' / ' + cards.length
    })

    function layout(mode) {
        records.classList.toggle('tiles', mode === 'grid')
        modes.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.mode === mode)))
    }
    modes.forEach(button => button.onclick = () => {
        layout(button.dataset.mode)
        preference('layout', button.dataset.mode)
    })
    layout(preference('layout') || 'list')

    function filterSites(updateRoles = false) {
        const query = search.value.trim().toLowerCase()
        let matches = 0
        for (const card of cards) {
            const roleMatch = query && [...card.querySelectorAll('.login-row .grow')].some(item => item.textContent.toLowerCase().includes(query))
            const fields = [...card.querySelectorAll('.identity,.deployment a,.deployment small')]
            const found = fields.some(field => (field.textContent + ' ' + field.title).toLowerCase().includes(query))
            card.hidden = (!roleMatch && !found) ||
                (health.value && health.value !== card.querySelector('.api-result').dataset.state) ||
                (access.value && (access.value === 'yes') !== Boolean(loginCount(card)))
            if (!card.hidden) matches++
            if (updateRoles) toggleRoles(card.querySelector('.logins'), Boolean(roleMatch))
        }
        document.querySelector('#count').textContent = matches
        document.querySelector('#empty').hidden = matches > 0
    }
    sort.onchange = () => {
        const compare = (a,b) => name(a).localeCompare(name(b), undefined, {numeric:true, sensitivity:'base'})
        const order = {
            name: compare,
            reverse: (a,b) => compare(b,a),
            logins: (a,b) => loginCount(b) - loginCount(a) || compare(a,b),
            expiry: (a,b) => a.dataset.expiry.localeCompare(b.dataset.expiry) || compare(a,b)
        }
        records.append(...cards.sort(order[sort.value]))
    }
    search.oninput = () => filterSites(true)
    health.onchange = access.onchange = () => filterSites()
    document.querySelector('#reset').onclick = () => {
        search.value = health.value = access.value = ''
        sort.value = 'name'
        sort.onchange()
        filterSites(true)
    }
    filterSites(true)

    const alerts = document.querySelector('#alerts')
    const renewals = Number(alerts.textContent)
    const failures = document.querySelector('#failures')
    document.addEventListener('health-updated', () => {
        filterSites()
        const failed = cards.filter(card => card.querySelector('.api-result').dataset.state === 'Failed')
        alerts.textContent = renewals + failed.length
        alerts.hidden = renewals + failed.length === 0
        failures.replaceChildren()
        if (!failed.length) failures.textContent = 'No failed checks recorded as the latest result.'
        for (const card of failed) {
            const result = card.querySelector('.api-result')
            const link = document.createElement('button')
            link.textContent = name(card) + ' · ' + result.textContent + ' →'
            link.onclick = () => {
                document.querySelector('#notifications').close()
                result.click()
            }
            failures.append(link)
        }
    })
}
</script>
