/*
 * Animations du site public (Refonte-Design, voir Analyse/DESIGN.md § 4).
 * Directives : v-revele, v-titre, v-incline, v-aimant, v-compteur. Défilement fluide : Lenis.
 * Tout est coupé si le visiteur demande moins d'animations (prefers-reduced-motion) : le contenu reste affiché tel quel.
 */
import DOMPurify from 'dompurify'
import Lenis from 'lenis'

const calme = matchMedia('(prefers-reduced-motion: reduce)')
export const estCalme = () => calme.matches
const pointeurFin = () => matchMedia('(hover: hover) and (pointer: fine)').matches

/* ---------- Apparition au défilement ---------- */
const observateur = new IntersectionObserver(entrees => {
    entrees.forEach(({isIntersecting, target}) => {
        if (!isIntersecting) return
        target.classList.add('vu')
        observateur.unobserve(target)
        target.dispatchEvent(new CustomEvent('revele'))
        if (!target.classList.contains('revele')) return
        // fin de l'apparition : on retire la classe pour rendre la main aux transitions propres de l'élément (survol…)
        const finir = e => {
            if (e.target !== target || e.propertyName !== 'opacity') return
            target.removeEventListener('transitionend', finir)
            target.classList.remove('revele', 'vu')
        }
        target.addEventListener('transitionend', finir)
    })
}, {rootMargin: '0px 0px -10% 0px', threshold: .12})

const observer = el => observateur.observe(el)
const oublier = el => observateur.unobserve(el)

// v-revele : l'élément apparaît ; v-revele:decale : chacun de ses enfants apparaît à son tour ; v-revele="2" : retard (rang)
const revele = {
    mounted(el, {arg, value}) {
        if (arg === 'image') { el.classList.add('revele-image'); return observer(el) }
        if (arg === 'decale') {
            [...el.children].forEach((enfant, i) => { enfant.classList.add('revele'); enfant.style.setProperty('--i', i % 8); observer(enfant) })
            return
        }
        el.classList.add('revele')
        if (value) el.style.setProperty('--i', value)
        observer(el)
    },
    updated(el, {arg}) {
        // listes chargées après coup (store) : les nouveaux enfants apparaissent aussi
        if (arg !== 'decale') return
        ;[...el.children].forEach((enfant, i) => {
            if (enfant.dataset.revele) return
            enfant.dataset.revele = '1'
            if (!enfant.classList.contains('vu')) { enfant.classList.add('revele'); enfant.style.setProperty('--i', i % 8); observer(enfant) }
        })
    },
    beforeUnmount(el, {arg}) {
        oublier(el)
        if (arg === 'decale') [...el.children].forEach(oublier)
    },
}

/* ---------- Titre qui apparaît mot par mot (v-titre="htmlDuTitre") ---------- */
const decouper = titre => {
    let i = 0
    const parcourir = noeud => {
        [...noeud.childNodes].forEach(enfant => {
            if (enfant.nodeType === Node.TEXT_NODE) {
                const frag = document.createDocumentFragment()
                enfant.textContent.split(/(\s+)/).forEach(m => {
                    if (!m) return
                    if (/^\s+$/.test(m)) return frag.append(' ')
                    const mot = document.createElement('span')
                    mot.className = 'mot'
                    mot.setAttribute('aria-hidden', 'true')
                    const interieur = document.createElement('span')
                    interieur.style.setProperty('--i', i++)
                    interieur.textContent = m
                    mot.append(interieur)
                    frag.append(mot)
                })
                enfant.replaceWith(frag)
            } else if (enfant.nodeType === Node.ELEMENT_NODE) {
                parcourir(enfant)
            }
        })
    }
    parcourir(titre)
}
// v-titre:degrade : le mot qui suit la première virgule (sinon le dernier) prend le dégradé du logo,
// ex. « Bâtisseurs, bienvenue chez vous » → « bienvenue ». Le titre reste saisi librement dans le BO.
const marquerMot = el => {
    const mots = [...el.querySelectorAll('.mot')]
    if (!mots.length) return
    const apresVirgule = mots.findIndex(m => m.textContent.endsWith(','))
    const cible = apresVirgule >= 0 && mots[apresVirgule + 1] ? mots[apresVirgule + 1] : mots[mots.length - 1]
    cible.classList.add('mot-degrade')
}
const ecrireTitre = (el, html, arg) => {
    if (el._titre === html) return
    el._titre = html
    el.innerHTML = DOMPurify.sanitize(html == null ? '' : String(html))
    el.setAttribute('aria-label', el.textContent.trim().replace(/\s+/g, ' '))
    decouper(el)
    if (arg === 'degrade') marquerMot(el)
    // titre arrivé après coup (liste chargée) alors qu'il est déjà à l'écran : on rejoue l'apparition
    if (el.classList.contains('vu')) {
        el.classList.remove('vu')
        requestAnimationFrame(() => requestAnimationFrame(() => el.classList.add('vu')))
    }
}
const titre = {
    mounted(el, {value, arg}) {
        el.classList.add('titre-anime')
        ecrireTitre(el, value, arg)
        observer(el)
    },
    updated(el, {value, arg}) { ecrireTitre(el, value, arg) },
    beforeUnmount: oublier,
}

/* ---------- Inclinaison 3D au survol (ordinateur seulement) ---------- */
const incline = {
    mounted(el) {
        if (!pointeurFin()) return
        el.classList.add('incline')
        const reflet = document.createElement('span')
        reflet.className = 'reflet'
        el.append(reflet)
        el._bouger = e => {
            if (estCalme()) return
            const r = el.getBoundingClientRect()
            const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height
            el.style.transform = `perspective(900px) rotateX(${(.5 - y) * 8}deg) rotateY(${(x - .5) * 10}deg) translateY(-6px)`
            el.style.setProperty('--rx', `${x * 100}%`)
            el.style.setProperty('--ry', `${y * 100}%`)
        }
        el._quitter = () => { el.style.transform = '' }
        el.addEventListener('pointermove', el._bouger)
        el.addEventListener('pointerleave', el._quitter)
    },
    beforeUnmount(el) {
        el.removeEventListener('pointermove', el._bouger)
        el.removeEventListener('pointerleave', el._quitter)
    },
}

/* ---------- Bouton « aimanté » : suit légèrement le pointeur ---------- */
const aimant = {
    mounted(el) {
        if (!pointeurFin()) return
        el._bouger = e => {
            if (estCalme()) return
            const r = el.getBoundingClientRect()
            el.style.translate = `${(e.clientX - r.left - r.width / 2) * .18}px ${(e.clientY - r.top - r.height / 2) * .25}px`
        }
        el._quitter = () => { el.style.translate = '' }
        el.addEventListener('pointermove', el._bouger)
        el.addEventListener('pointerleave', el._quitter)
    },
    beforeUnmount(el) {
        el.removeEventListener('pointermove', el._bouger)
        el.removeEventListener('pointerleave', el._quitter)
    },
}

/* ---------- Compteur qui défile jusqu'à sa valeur quand il arrive à l'écran (v-compteur="2500") ---------- */
const nombre = new Intl.NumberFormat('fr-FR')
const compter = el => {
    const cible = Number(el._cible) || 0
    if (estCalme()) { el.textContent = nombre.format(cible); return }
    const debut = performance.now(), duree = 1800
    const pas = t => {
        const p = Math.min((t - debut) / duree, 1)
        el.textContent = nombre.format(Math.round(cible * (1 - Math.pow(1 - p, 4))))
        if (p < 1) el._raf = requestAnimationFrame(pas)
    }
    el._raf = requestAnimationFrame(pas)
}
const compteur = {
    mounted(el, {value}) {
        el._cible = value
        el.textContent = estCalme() ? nombre.format(value) : '0'
        el.addEventListener('revele', () => compter(el), {once: true})
        observer(el)
    },
    updated(el, {value}) {
        if (el._cible === value) return
        el._cible = value
        if (el.classList.contains('vu')) el.textContent = nombre.format(value)
    },
    beforeUnmount(el) { cancelAnimationFrame(el._raf); oublier(el) },
}

/* ---------- Défilement fluide ---------- */
let lenis = null
export function demarrerDefilement() {
    if (estCalme() || lenis) return
    lenis = new Lenis({
        autoRaf: true,
        anchors: true,
        // fenêtres Vuetify (menus de listes, dialogues) et carte : défilement natif
        prevent: node => node.closest?.('.v-overlay, .leaflet-container, [data-lenis-prevent]') !== null,
    })
}
export function defilerVers(cible = 0, {immediat = false} = {}) {
    if (lenis) return lenis.scrollTo(cible, {immediate: immediat, offset: typeof cible === 'number' ? 0 : -96})
    if (typeof cible === 'number') return window.scrollTo({top: cible, behavior: immediat || estCalme() ? 'auto' : 'smooth'})
    document.querySelector(cible)?.scrollIntoView({behavior: immediat || estCalme() ? 'auto' : 'smooth'})
}

export default {
    install(app) {
        document.documentElement.classList.add('anime')
        app.directive('revele', revele)
        app.directive('titre', titre)
        app.directive('incline', incline)
        app.directive('aimant', aimant)
        app.directive('compteur', compteur)
    },
}
