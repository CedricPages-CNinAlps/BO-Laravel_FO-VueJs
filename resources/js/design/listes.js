// Options des filtres (marques, catégories, métiers) : sans espaces autour, sans vides, sans doublons, triées en français.
// Les catégories et métiers sont saisis dans le BO en texte séparé par des virgules, d'où les doublons à l'agrégation.
export const unique = valeurs =>
    [...new Set(valeurs.map(v => String(v ?? '').trim()).filter(Boolean))].sort((a, b) => a.localeCompare(b, 'fr'))
