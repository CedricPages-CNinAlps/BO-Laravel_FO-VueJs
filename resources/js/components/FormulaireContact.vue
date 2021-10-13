<template>
    <v-app id="contact" scoped>
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"/>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">

                        <form @submit.prevent="submit">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" name="name" id="name" v-model="fields.name" />
                                <div v-if="errors && errors.name" class="text-danger">{{ errors.name[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="email">E-mail</label>
                                <input type="email" class="form-control" name="email" id="email" v-model="fields.email" />
                                <div v-if="errors && errors.email" class="text-danger">{{ errors.email[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" v-model="fields.message"></textarea>
                                <div v-if="errors && errors.message" class="text-danger">{{ errors.message[0] }}</div>
                            </div>

                            <button type="submit" class="btn btn-primary">Send message</button>

                            <div v-if="success" class="alert alert-success mt-3">
                                Message sent!
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </v-app>
</template>

<script>
import Jumbotron from "./subcomponents/Jumbotron";
import {mapState} from "vuex";
import FormMixin from '../FormMixin';

export default {
    name: "FormulaireContact",
    components: {Jumbotron},
    mixins: [ FormMixin ],
    data: () => ({
        action: '/submit',
        idPage: 6,
    }),
    mounted() {
        this.$store.dispatch('loadJumbotronsList')
    },
    computed: {
        ...mapState([
            'jumbotronsList'
        ]),
    }
}
</script>

<style scoped>

</style>
