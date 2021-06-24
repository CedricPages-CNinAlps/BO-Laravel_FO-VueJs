<template>

</template>

<script>
export default {
    name: "Appels",
    data: () => ({
        jumbotronsList: {},
    }),
    created() {
        axios.all([
            axios.get('http://127.0.0.1:8000/jumbotronsList'),
        ])
            .then(
                axios.spread((
                    jumbotronsListResponse,
                ) => {
                    this.jumbotronsList = jumbotronsListResponse.data;
                })
            )
    },
}

</script>

