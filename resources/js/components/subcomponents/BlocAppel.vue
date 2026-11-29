<template>
    <!-- Appel à l'action « Prenons un café » : bas de l'accueil et des pages du groupe -->
    <section class="section" aria-labelledby="titre-appel">
        <div class="conteneur">
            <div class="appel" v-revele>
                <div class="appel__grille">
                    <div>
                        <span class="tasse" aria-hidden="true">☕</span>
                        <h2 id="titre-appel" v-titre="titre"></h2>
                    </div>
                    <div class="appel__texte">
                        <p>Une question sur un produit, un devis, une ouverture de compte pro : nos équipes vous répondent rapidement.</p>
                        <div class="actions">
                            <router-link class="bouton bouton--clair" to="/contact-prenons-un-cafe" v-aimant>Nous contacter <span class="fleche" aria-hidden="true">→</span></router-link>
                            <router-link class="bouton bouton--fantome" to="/ouverture-compte-professionnel">Ouvrir un compte pro</router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
export default {
    name: 'BlocAppel',
    props: {
        titre: {type: String, default: 'Un projet ? Prenons un café.'},
    },
}
</script>

<style scoped>
.appel { position: relative; overflow: hidden; border-radius: var(--r-grand); padding: clamp(2.5rem, 1rem + 6vw, 6rem); background: var(--encre); color: var(--blanc); isolation: isolate; }
.appel::before { content: ""; position: absolute; inset: -50%; z-index: -1; background: var(--degrade-conique); filter: blur(80px); opacity: .45; animation: tourne 18s linear infinite; }
.appel::after { content: ""; position: absolute; inset: 0; z-index: -1; background: radial-gradient(circle at 30% 50%, transparent, rgba(var(--encre-rgb),.75) 70%); }
@keyframes tourne { to { transform: rotate(1turn); } }
.v-application .appel h2 { font-size: var(--t-h1); max-width: 14ch; margin-top: var(--e-4); }
.appel__grille { display: grid; grid-template-columns: 1.3fr 1fr; gap: var(--e-7); align-items: end; }
.appel__texte { display: grid; gap: var(--e-5); }
.appel__texte p { color: rgba(255,255,255,.8); font-size: var(--t-lead); }
.tasse { font-size: 4rem; line-height: 1; display: inline-block; animation: vapeur 3s ease-in-out infinite; }
@keyframes vapeur { 50% { transform: translateY(-6px) rotate(-4deg); } }
@media (max-width: 959px) { .appel__grille { grid-template-columns: 1fr; } }
@media (prefers-reduced-motion: reduce) { .appel::before, .tasse { animation: none; } }
</style>
