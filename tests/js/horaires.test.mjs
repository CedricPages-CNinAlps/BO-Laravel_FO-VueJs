// Vérifie le calcul « ouvert / fermé » des agences (resources/js/design/horaires.js). Lancer : node tests/js/horaires.test.mjs
import assert from 'node:assert/strict'
import {estOuvert, plages} from '../../resources/js/design/horaires.js'

const cmo = {hours_week: '07:00–12:00, 13:30–18:30', hours_end_week: '07:00–12:00, 13:30–18:00', hours_weekend: '08:00–12:00'}
// Dates en UTC ; Paris = UTC+1 en hiver
const paris = (iso) => new Date(iso + '+01:00')

assert.deepEqual(plages('07:00–12:00, 13:30–18:30'), [[420, 720], [810, 1110]])
assert.deepEqual(plages('8h-11h'), [[480, 660]])
assert.deepEqual(plages(''), [])

assert.equal(estOuvert(cmo, paris('2026-11-25T08:00')), true)   // mercredi matin
assert.equal(estOuvert(cmo, paris('2026-11-25T12:30')), false)  // mercredi, pause de midi
assert.equal(estOuvert(cmo, paris('2026-11-25T18:30')), false)  // mercredi, fermeture pile
assert.equal(estOuvert(cmo, paris('2026-11-27T18:15')), false)  // vendredi : ferme à 18 h
assert.equal(estOuvert(cmo, paris('2026-11-28T09:00')), true)   // samedi matin
assert.equal(estOuvert(cmo, paris('2026-11-28T14:00')), false)  // samedi après-midi
assert.equal(estOuvert(cmo, paris('2026-11-29T10:00')), false)  // dimanche
assert.equal(estOuvert({hours_week: 'sur rendez-vous'}, paris('2026-11-25T10:00')), null) // texte libre : inconnu
assert.equal(estOuvert(cmo, new Date('2026-11-25T07:30Z')), true) // 8 h 30 à Paris, quel que soit le fuseau de la machine

console.log('horaires : tous les tests passent')
