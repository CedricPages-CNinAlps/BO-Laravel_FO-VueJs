import './bootstrap.js'

// F3 : comportements autrefois écrits en attributs onclick/onsubmit/onchange dans les vues, interdits par la CSP.
// Délégués au document : ils valent aussi pour les éléments ajoutés après le chargement.
document.addEventListener('submit', e => {
    const message = e.target.dataset?.confirmer
    if (message && !confirm(message)) {
        e.preventDefault()
    }
}, true)
document.addEventListener('change', e => {
    if (e.target.matches?.('[data-envoi-auto]')) {
        e.target.form.submit()
    }
})
document.addEventListener('click', e => {
    const cible = e.target.closest?.('[data-inerte], [data-vider-champ], [data-bascule-menu]')
    if (!cible) {
        return
    }
    if (cible.hasAttribute('data-inerte')) {
        e.preventDefault()
    } else if (cible.hasAttribute('data-vider-champ')) {
        cible.closest('div.col-12, div[class^=col-]').querySelector('input, textarea').value = ''
    } else {
        cible.setAttribute('aria-expanded', document.body.classList.toggle('bo-menu-ouvert'))
    }
})
