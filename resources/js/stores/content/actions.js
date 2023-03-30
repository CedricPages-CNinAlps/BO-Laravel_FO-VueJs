export default {
    storeActivitiesList(store, activitiesList) {
        store.commit('SET_ACTIVITIES_LIST', activitiesList)
    },
    storeAgencesList(store, agencesList) {
        store.commit('SET_AGENCES_LIST', agencesList)
    },
    storeTeamsList(store, teamsList) {
        store.commit('SET_TEAMS_LIST', teamsList)
    },
    storeEmployeesList(store, employeesList) {
        store.commit('SET_EMPLOYEES_LIST', employeesList)
    },
    storeChantiersList(store, chantiersList) {
        store.commit('SET_CHANTIERS_LIST', chantiersList)
    },
    storeArticlesList(store, articlesList) {
        store.commit('SET_ARTICLES_LIST', articlesList)
    },
    storeContentsList(store, contentsList) {
        store.commit('SET_CONTENTS_LIST', contentsList)
    },
    storeProductsList(store, productsList) {
        store.commit('SET_PRODUCTS_LIST', productsList)
    },
    storeServicesContactsList(store, servicesContactsList) {
        store.commit('SET_SERVICES_CONTACTS_LIST', servicesContactsList)
    },
    storeBrandsList(store, brandsList) {
        store.commit('SET_BRANDS_LIST', brandsList)
    },
    storePillarsList(store, pillarsList) {
        store.commit('SET_PILLARS_LIST', pillarsList)
    },
    storeJobsOfferList(store, jobsOfferList) {
        store.commit('SET_JOBS_OFFER_LIST', jobsOfferList)
    },
}
