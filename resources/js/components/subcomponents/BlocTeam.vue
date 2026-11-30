<template>
    <article class="carte carte--survol equipier" v-incline>
        <div class="carte__media"><img :src="employee.img" :alt="employee.alt || ''" loading="lazy"></div>
        <div class="carte__corps">
            <h3>{{ employee.first_name }} {{ employee.last_name }}</h3>
            <p>{{ employee.function }}</p>
            <span v-if="equipe" class="badge">{{ equipe }}</span>
        </div>
    </article>
</template>

<script>
export default {
    name: 'BlocTeam',
    props: {
        employee: Object,
        equipe: String,
    },
}
</script>

<style scoped>
.equipier .carte__media { aspect-ratio: 1; }
.equipier .carte__media img { object-position: top; }
.equipier .carte__corps { gap: var(--e-2); text-align: center; justify-items: center; }
.equipier p { font-size: var(--t-petit); }
</style>
