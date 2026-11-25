/*
 * Ouverture d'une agence à un instant donné, d'après les horaires saisis dans le BO :
 * hours_week (lundi→jeudi), hours_end_week (vendredi), hours_weekend (samedi), dimanche fermé.
 * Format saisi : « 07:00–12:00, 13:30–18:30 » (tiret demi-cadratin ou simple, h ou :).
 * Heure de Paris quel que soit le fuseau du visiteur. Test : node tests/js/horaires.test.mjs
 */
const JOURS = {Mon: 'hours_week', Tue: 'hours_week', Wed: 'hours_week', Thu: 'hours_week', Fri: 'hours_end_week', Sat: 'hours_weekend'}

const minutes = texte => {
    const [h, m = '0'] = texte.trim().split(/[:h]/)
    return Number(h) * 60 + Number(m)
}

export function plages(texte) {
    if (!texte) return []
    return texte.split(',')
        .map(plage => plage.split(/[–—-]/))
        .filter(bornes => bornes.length === 2 && bornes.every(b => /\d/.test(b)))
        .map(([debut, fin]) => [minutes(debut), minutes(fin)])
}

// renvoie true (ouvert), false (fermé) ou null (horaires illisibles : on n'affiche rien)
export function estOuvert(agence, date = new Date()) {
    const parties = Object.fromEntries(new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Europe/Paris', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23',
    }).formatToParts(date).map(p => [p.type, p.value]))
    const champ = JOURS[parties.weekday]
    if (!champ) return false // dimanche
    const liste = plages(agence[champ])
    if (!liste.length) return agence[champ] ? null : false
    const maintenant = Number(parties.hour) * 60 + Number(parties.minute)
    return liste.some(([debut, fin]) => maintenant >= debut && maintenant < fin)
}
