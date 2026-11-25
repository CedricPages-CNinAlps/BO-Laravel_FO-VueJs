/*
 * Animations de la maquette, en JavaScript sans dépendance pour qu'elle s'ouvre d'un double-clic.
 * Dans la refonte, chaque bloc devient un composable ou une directive Vue (voir DESIGN.md, § 6) :
 *   révélation → v-revele (IntersectionObserver) · compteurs → Anime.js · inclinaison → Atropos
 *   fond du héros → OGL · défilement fluide → Lenis.
 */
(() => {
    const html = document.documentElement
    const calmeSysteme = matchMedia('(prefers-reduced-motion: reduce)')
    const estCalme = () => calmeSysteme.matches || html.classList.contains('calme')
    const pointeurFin = matchMedia('(hover: hover) and (pointer: fine)').matches
    html.classList.add('anime')

    /* ---------- Interrupteur « animations » de la maquette ---------- */
    const interrupteur = document.querySelector('[data-calme]')
    if (interrupteur) {
        const appliquer = calme => {
            html.classList.toggle('calme', calme)
            interrupteur.setAttribute('aria-pressed', String(calme))
            interrupteur.querySelector('span').textContent = calme ? 'Animations coupées' : 'Animations actives'
        }
        appliquer(calmeSysteme.matches || new URLSearchParams(location.search).has('calme'))
        interrupteur.addEventListener('click', () => appliquer(!html.classList.contains('calme')))
    }

    /* ---------- Titres découpés en mots ---------- */
    document.querySelectorAll('.titre-anime').forEach(titre => {
        let i = 0
        const decouper = noeud => {
            ;[...noeud.childNodes].forEach(enfant => {
                if (enfant.nodeType === 3) {
                    const morceaux = enfant.textContent.split(/(\s+)/)
                    const frag = document.createDocumentFragment()
                    morceaux.forEach(m => {
                        if (!m) return
                        if (/^\s+$/.test(m)) { frag.append(' '); return }
                        const mot = document.createElement('span')
                        mot.className = 'mot'
                        const interieur = document.createElement('span')
                        interieur.style.setProperty('--i', i++)
                        interieur.textContent = m
                        mot.append(interieur)
                        frag.append(mot)
                    })
                    enfant.replaceWith(frag)
                } else if (enfant.nodeType === 1 && !enfant.classList.contains('mot')) {
                    decouper(enfant)
                }
            })
        }
        titre.setAttribute('aria-label', titre.textContent.trim().replace(/\s+/g, ' '))
        decouper(titre)
        titre.querySelectorAll('.mot').forEach(m => m.setAttribute('aria-hidden', 'true'))
    })

    /* ---------- Révélation au défilement (futur : directive v-revele) ---------- */
    document.querySelectorAll('[data-decale]').forEach(groupe => {
        [...groupe.children].forEach((enfant, i) => { enfant.classList.add('revele'); enfant.style.setProperty('--i', i) })
    })
    const observateur = new IntersectionObserver(entrees => {
        entrees.forEach(e => {
            if (!e.isIntersecting) return
            const el = e.target
            el.classList.add('vu')
            observateur.unobserve(el)
            if (el.classList.contains('revele')) {
                const finir = ev => {
                    if (ev.target !== el || ev.propertyName !== 'opacity') return
                    el.removeEventListener('transitionend', finir)
                    el.classList.remove('revele', 'vu')
                }
                el.addEventListener('transitionend', finir)
            }
        })
    }, {rootMargin: '0px 0px -12% 0px', threshold: .15})
    document.querySelectorAll('.revele, .revele-image, .titre-anime, [data-compteur]').forEach(el => observateur.observe(el))

    /* ---------- Compteurs (futur : Anime.js animate() avec modifier: round) ---------- */
    const formater = new Intl.NumberFormat('fr-FR')
    // la valeur finale est écrite dans le HTML (lisible sans JS) ; on repart de 0 seulement si on anime
    if (!estCalme()) document.querySelectorAll('[data-compteur]').forEach(el => { el.textContent = '0' })
    const compter = el => {
        const cible = Number(el.dataset.compteur)
        if (estCalme()) { el.textContent = formater.format(cible); return }
        const debut = performance.now(), duree = 1800
        const pas = t => {
            const p = Math.min((t - debut) / duree, 1)
            const facile = 1 - Math.pow(1 - p, 4)
            el.textContent = formater.format(Math.round(cible * facile))
            if (p < 1) requestAnimationFrame(pas)
        }
        requestAnimationFrame(pas)
    }
    new MutationObserver(mutations => mutations.forEach(m => {
        if (m.target.matches('[data-compteur]') && m.target.classList.contains('vu') && !m.target.dataset.fait) {
            m.target.dataset.fait = '1'
            compter(m.target)
        }
    })).observe(document.body, {subtree: true, attributes: true, attributeFilter: ['class']})

    /* ---------- En-tête : se compacte, se cache en descendant, revient en remontant ---------- */
    const entete = document.querySelector('.entete')
    const haut = document.querySelector('.haut')
    let dernierY = scrollY, attente = false
    const auDefilement = () => {
        const y = scrollY
        const max = document.documentElement.scrollHeight - innerHeight
        html.style.setProperty('--progression', max > 0 ? (y / max).toFixed(4) : 0)
        if (entete) {
            entete.classList.toggle('est-defile', y > 40)
            const menuOuvert = html.classList.contains('menu-ouvert')
            entete.classList.toggle('est-cache', !menuOuvert && y > 400 && y > dernierY + 4)
            if (y < dernierY - 4) entete.classList.remove('est-cache')
        }
        haut?.classList.toggle('visible', y > innerHeight * .8)
        dernierY = y
        attente = false
    }
    addEventListener('scroll', () => { if (!attente) { attente = true; requestAnimationFrame(auDefilement) } }, {passive: true})
    auDefilement()
    haut?.addEventListener('click', () => scrollTo({top: 0, behavior: estCalme() ? 'auto' : 'smooth'}))

    /* ---------- Menu mobile ---------- */
    const burger = document.querySelector('.burger')
    const menu = document.querySelector('.menu-mobile')
    const basculerMenu = ouvert => {
        html.classList.toggle('menu-ouvert', ouvert)
        burger.setAttribute('aria-expanded', String(ouvert))
        burger.setAttribute('aria-label', ouvert ? 'Fermer le menu' : 'Ouvrir le menu')
        menu.toggleAttribute('inert', !ouvert)
        document.body.style.overflow = ouvert ? 'hidden' : ''
        if (ouvert) menu.querySelector('a')?.focus({preventScroll: true})
    }
    if (burger && menu) {
        menu.setAttribute('inert', '')
        burger.addEventListener('click', () => basculerMenu(!html.classList.contains('menu-ouvert')))
        menu.addEventListener('click', e => { if (e.target.closest('a')) basculerMenu(false) })
        addEventListener('keydown', e => { if (e.key === 'Escape' && html.classList.contains('menu-ouvert')) { basculerMenu(false); burger.focus() } })
    }

    /* ---------- Inclinaison 3D au survol (futur : Atropos, ordinateur seulement) ---------- */
    if (pointeurFin) {
        document.querySelectorAll('.incline').forEach(carte => {
            const reflet = document.createElement('span')
            reflet.className = 'reflet'
            carte.append(reflet)
            carte.addEventListener('pointermove', e => {
                if (estCalme()) return
                const r = carte.getBoundingClientRect()
                const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height
                carte.style.transform = `perspective(900px) rotateX(${(.5 - y) * 8}deg) rotateY(${(x - .5) * 10}deg) translateY(-6px)`
                carte.style.setProperty('--rx', `${x * 100}%`)
                carte.style.setProperty('--ry', `${y * 100}%`)
            })
            carte.addEventListener('pointerleave', () => { carte.style.transform = '' })
        })

        /* Boutons « aimantés » : suivent légèrement le pointeur */
        document.querySelectorAll('[data-aimant]').forEach(b => {
            b.addEventListener('pointermove', e => {
                if (estCalme()) return
                const r = b.getBoundingClientRect()
                b.style.translate = `${(e.clientX - r.left - r.width / 2) * .18}px ${(e.clientY - r.top - r.height / 2) * .25}px`
            })
            b.addEventListener('pointerleave', () => { b.style.translate = '' })
        })
    }

    /* ---------- Parallaxe légère des images marquées data-parallaxe ---------- */
    const parallaxes = [...document.querySelectorAll('[data-parallaxe]')]
    if (parallaxes.length) {
        const bouger = () => {
            if (!estCalme()) parallaxes.forEach(el => {
                const r = el.parentElement.getBoundingClientRect()
                if (r.bottom < 0 || r.top > innerHeight) return
                const p = (r.top + r.height / 2 - innerHeight / 2) / innerHeight
                el.style.transform = `translate3d(0, ${p * -Number(el.dataset.parallaxe)}px, 0) scale(1.12)`
            })
            requestAnimationFrame(bouger)
        }
        requestAnimationFrame(bouger)
    }

    /* ---------- Fond animé du héros : shader WebGL aux couleurs du logo (futur : OGL, ~8 Ko utiles) ---------- */
    const toile = document.querySelector('[data-shader]')
    if (toile) {
        const gl = toile.getContext('webgl', {alpha: true, antialias: false, premultipliedAlpha: false})
        if (!gl) { toile.remove(); return }  // repli : le dégradé CSS du conteneur reste visible
        const vs = `attribute vec2 p; void main(){ gl_Position = vec4(p, 0., 1.); }`
        const fs = `precision mediump float;
uniform vec2 uRes; uniform float uT; uniform vec2 uSouris;
vec3 c1 = vec3(.937,.282,.231); vec3 c2 = vec3(.941,.784,.231); vec3 c3 = vec3(0.,.702,.424);
vec3 c4 = vec3(0.,.702,.757);  vec3 c5 = vec3(.431,.282,.616); vec3 encre = vec3(.082,.075,.180);
float h(vec2 p){ return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453); }
float bruit(vec2 p){ vec2 i = floor(p), f = fract(p); f = f*f*(3.-2.*f);
  return mix(mix(h(i), h(i+vec2(1,0)), f.x), mix(h(i+vec2(0,1)), h(i+vec2(1,1)), f.x), f.y); }
float fbm(vec2 p){ float v = 0., a = .5; for(int i = 0; i < 5; i++){ v += a*bruit(p); p *= 2.02; a *= .5; } return v; }
vec3 palette(float t){ t = fract(t);
  if (t < .25) return mix(c1, c2, t*4.); if (t < .5) return mix(c2, c3, (t-.25)*4.);
  if (t < .75) return mix(c3, c4, (t-.5)*4.); return mix(c4, c5, (t-.75)*4.); }
void main(){
  vec2 uv = gl_FragCoord.xy / uRes; vec2 p = uv * vec2(uRes.x/uRes.y, 1.) * 1.6;
  float t = uT * .06;
  vec2 q = vec2(fbm(p + t), fbm(p + vec2(5.2, 1.3) - t));
  vec2 r = vec2(fbm(p + 3.*q + vec2(1.7, 9.2) + .5*t + (uSouris - .5)), fbm(p + 3.*q + vec2(8.3, 2.8) - .3*t));
  float f = fbm(p + 2.5*r);
  vec3 col = palette(f*1.1 + .15*length(q) + t*.4);
  float voile = smoothstep(.15, .95, f) * (.35 + .65*uv.y) * (1. - .55*uv.x);
  col = mix(encre, col, voile * .78);
  gl_FragColor = vec4(col, 1.);
}`
        const compiler = (type, src) => { const s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s); return s }
        const prog = gl.createProgram()
        gl.attachShader(prog, compiler(gl.VERTEX_SHADER, vs))
        gl.attachShader(prog, compiler(gl.FRAGMENT_SHADER, fs))
        gl.linkProgram(prog)
        if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) { toile.remove(); return }
        gl.useProgram(prog)
        gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer())
        gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW)
        const loc = gl.getAttribLocation(prog, 'p')
        gl.enableVertexAttribArray(loc)
        gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0)
        const uRes = gl.getUniformLocation(prog, 'uRes'), uT = gl.getUniformLocation(prog, 'uT'), uSouris = gl.getUniformLocation(prog, 'uSouris')
        const souris = {x: .5, y: .5, cx: .5, cy: .5}
        // densité de pixels plafonnée : le flou du shader ne demande pas la pleine résolution
        const echelle = () => Math.min(devicePixelRatio, 1.5) * (innerWidth < 600 ? .5 : .75)
        const redim = () => {
            const s = echelle()
            toile.width = toile.clientWidth * s; toile.height = toile.clientHeight * s
            gl.viewport(0, 0, toile.width, toile.height)
            gl.uniform2f(uRes, toile.width, toile.height)
        }
        addEventListener('resize', redim); redim()
        if (pointeurFin) toile.parentElement.addEventListener('pointermove', e => {
            const r = toile.getBoundingClientRect()
            souris.x = (e.clientX - r.left) / r.width; souris.y = 1 - (e.clientY - r.top) / r.height
        })
        let visible = true, id = 0, tFige = 12
        new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible) lancer() }).observe(toile)
        document.addEventListener('visibilitychange', () => { if (!document.hidden) lancer() })
        const dessiner = t => {
            souris.cx += (souris.x - souris.cx) * .04; souris.cy += (souris.y - souris.cy) * .04
            gl.uniform1f(uT, estCalme() ? tFige : t / 1000)
            gl.uniform2f(uSouris, souris.cx, souris.cy)
            gl.drawArrays(gl.TRIANGLES, 0, 3)
        }
        const boucle = t => {
            id = 0
            dessiner(t)
            // en pause hors écran, onglet caché ou animations coupées (une image fixe reste affichée)
            if (visible && !document.hidden && !estCalme()) id = requestAnimationFrame(boucle)
        }
        const lancer = () => { if (!id) id = requestAnimationFrame(boucle) }
        interrupteur?.addEventListener('click', lancer)
        lancer()
    }
})()
