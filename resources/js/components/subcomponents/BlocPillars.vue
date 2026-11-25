<template>
    <article class="valeur">
        <div class="valeur__icone"><img :src="pillar.img" :alt="pillar.alt || ''" loading="lazy"></div>
        <div>
            <h3>{{ pillar.name }}</h3>
            <div class="prose texte-2" v-safe-html="pillar.description"></div>
        </div>
    </article>
</template>

<script>
export default {
    name: 'BlocPillars',
    props: {
        pillar: Object,
    },
}
</script>

<style scoped>
.valeur { display: grid; grid-template-columns: auto 1fr; gap: var(--e-5); padding: var(--e-6) 0; border-top: 1px solid var(--trait); }
.valeur:last-child { border-bottom: 1px solid var(--trait); }
.valeur__icone { width: 72px; height: 72px; border-radius: var(--r-moyen); background: var(--fond); display: grid; place-items: center; transition: background-color var(--d-moyen), transform var(--d-moyen) var(--courbe-sortie); }
.valeur__icone img { width: 44px; height: 44px; object-fit: contain; }
.valeur:hover .valeur__icone { background: var(--vert-pale); transform: rotate(-6deg) scale(1.05); }
.v-application .valeur h3 { font-size: var(--t-h3); margin-bottom: var(--e-2); }
.prose { color: var(--texte-2); }
</style>
