<template>
    <canvas ref="toile" class="aurore" aria-hidden="true"></canvas>
</template>

<script>
// Fond animé du héros de l'accueil : aurore aux couleurs du logo, qui suit doucement la souris.
// Un seul contexte WebGL, densité de pixels plafonnée, pause hors écran / onglet caché, image figée si mouvements réduits.
// Sans WebGL, le canvas est retiré et le dégradé CSS du héros reste visible.
import {estCalme} from './animations'

const SOMMETS = `attribute vec2 p; void main(){ gl_Position = vec4(p, 0., 1.); }`
const FRAGMENTS = `precision mediump float;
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
  gl_FragColor = vec4(mix(encre, col, voile * .78), 1.);
}`

export default {
    name: 'HeroAurore',
    mounted() {
        const toile = this.$refs.toile
        const gl = toile.getContext('webgl', {alpha: false, antialias: false})
        if (!gl) return toile.remove()
        const compiler = (type, src) => { const s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s); return s }
        const prog = gl.createProgram()
        gl.attachShader(prog, compiler(gl.VERTEX_SHADER, SOMMETS))
        gl.attachShader(prog, compiler(gl.FRAGMENT_SHADER, FRAGMENTS))
        gl.linkProgram(prog)
        if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return toile.remove()
        gl.useProgram(prog)
        gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer())
        gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW) // un triangle couvre l'écran
        const loc = gl.getAttribLocation(prog, 'p')
        gl.enableVertexAttribArray(loc)
        gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0)
        const uRes = gl.getUniformLocation(prog, 'uRes'), uT = gl.getUniformLocation(prog, 'uT'), uSouris = gl.getUniformLocation(prog, 'uSouris')
        const souris = {x: .5, y: .5, cx: .5, cy: .5}

        const redim = () => {
            const s = Math.min(devicePixelRatio, 1.5) * (innerWidth < 600 ? .5 : .75) // flou : pas besoin de pleine résolution
            toile.width = toile.clientWidth * s
            toile.height = toile.clientHeight * s
            gl.viewport(0, 0, toile.width, toile.height)
            gl.uniform2f(uRes, toile.width, toile.height)
            if (!this.id) dessiner(12000) // image fixe après un redimensionnement en pause
        }
        const dessiner = t => {
            souris.cx += (souris.x - souris.cx) * .04
            souris.cy += (souris.y - souris.cy) * .04
            gl.uniform1f(uT, estCalme() ? 12 : t / 1000)
            gl.uniform2f(uSouris, souris.cx, souris.cy)
            gl.drawArrays(gl.TRIANGLES, 0, 3)
        }
        let visible = true
        const boucle = t => {
            this.id = 0
            dessiner(t)
            if (visible && !document.hidden && !estCalme()) this.id = requestAnimationFrame(boucle)
        }
        const lancer = () => { if (!this.id) this.id = requestAnimationFrame(boucle) }
        const bouger = e => {
            const r = toile.getBoundingClientRect()
            souris.x = (e.clientX - r.left) / r.width
            souris.y = 1 - (e.clientY - r.top) / r.height
        }
        const vue = new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible) lancer() })

        addEventListener('resize', redim)
        document.addEventListener('visibilitychange', lancer)
        toile.parentElement.addEventListener('pointermove', bouger)
        vue.observe(toile)
        redim()
        lancer()

        this.nettoyer = () => {
            cancelAnimationFrame(this.id)
            vue.disconnect()
            removeEventListener('resize', redim)
            document.removeEventListener('visibilitychange', lancer)
            toile.parentElement?.removeEventListener('pointermove', bouger)
            gl.getExtension('WEBGL_lose_context')?.loseContext() // libère le contexte (les navigateurs en limitent le nombre)
        }
    },
    beforeUnmount() {
        this.nettoyer?.()
    },
}
</script>

<style scoped>
.aurore { position: absolute; inset: 0; width: 100%; height: 100%; z-index: -2; }
</style>
