// R3 : titre et description des pages, partagés par le site (Vue) et l'aperçu Google du BO.
// Mêmes règles que le serveur : App\Support\PagePublique (titreProduit, resume).
export const PREFIXE = 'Groupe MO - '
export const TITRE_MAX = 60

// Marque gardée tant que le titre tient dans ce que Google affiche
export function titreProduit(nom, marque) {
    if (!marque || nom.toLowerCase().includes(marque.toLowerCase())) return nom
    return [`${nom} de la marque ${marque}`, `${nom} - ${marque}`].find(t => (PREFIXE + t).length <= TITRE_MAX) ?? nom
}

// HTML saisi dans le BO → texte brut (DOMParser : rien n'est exécuté ni chargé)
export function texteBrut(html) {
    const espace = String(html || '').replace(/<(\/?(p|div|li|ul|ol|h[1-6]|tr|table|section|article|blockquote)\b[^>]*|br\s*\/?)>/gi, ' $&')
    return new DOMParser().parseFromString(espace, 'text/html').body.textContent.replace(/\s+/g, ' ').trim()
}

export const couper = (texte, n) => texte.length > n ? texte.slice(0, n - 1).trimEnd() + '…' : texte

// Titre et description de la page affichée (onglet, partage), comme les pose le serveur au premier chargement
export function poserMeta(titre, description) {
    const prefixe = (import.meta.env.MIX_APP_URL === 'https://www.preprod.groupe-mo.fr' ? 'Preprod ' : '') + PREFIXE
    document.title = prefixe + titre
    for (const s of ['meta[name="title"]', 'meta[property="og:title"]']) document.querySelector(s)?.setAttribute('content', prefixe + titre)
    const texte = description || (window.seoSite || {})['']?.description || ''
    for (const s of ['meta[name="description"]', 'meta[property="og:description"]']) document.querySelector(s)?.setAttribute('content', texte)
}
