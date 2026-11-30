import './bootstrap.js'
import {couper, PREFIXE, texteBrut, TITRE_MAX, titreProduit} from './seo.js'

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

// R3 : aperçu Google des fiches article, produit et marque (composant x-bo.apercu-google), mêmes règles que le site
document.querySelectorAll('[data-apercu-google]').forEach(apercu => {
    const form = apercu.closest('form'), type = apercu.dataset.apercuGoogle
    const alerte = apercu.parentElement.querySelector('.apercu-google__alerte')
    const valeur = nom => form.elements[nom]?.value.trim() ?? ''
    // champs riches : le contenu de TinyMCE n'est recopié dans le textarea qu'à l'enregistrement
    const html = nom => {
        const champ = form.elements[nom]
        const editeur = champ?.id && window.tinymce?.get(champ.id)
        return editeur ? editeur.getContent() : (champ?.value ?? '')
    }
    const maj = () => {
        const nom = valeur('name') || apercu.dataset.titre
        const titre = type === 'produit' ? titreProduit(nom, valeur('brand')) : type === 'marque' ? 'Marque ' + nom : nom
        const description = texteBrut(type === 'article' ? (texteBrut(html('abstract')) ? html('abstract') : html('content')) : html('description'))
        apercu.querySelector('.apercu-google__titre').textContent = couper(PREFIXE + titre, TITRE_MAX)
        apercu.querySelector('.apercu-google__desc').textContent = couper(description, 155)
        const longueur = (PREFIXE + titre).length
        alerte.textContent = [
            longueur > TITRE_MAX ? `Titre de ${longueur} caractères avec « ${PREFIXE.trim()} » : Google le coupera.` : '',
            description === '' ? 'Aucune description : Google en inventera une.' : '',
        ].filter(Boolean).join(' ')
    }
    form.addEventListener('input', maj)
    window.tinymce?.on('AddEditor', e => e.editor.on('input change undo redo SetContent', maj))
    maj()
})
