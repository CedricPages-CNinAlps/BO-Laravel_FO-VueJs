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
<!--                            <div class="form-group">-->
<!--                                <label for="name">Name</label>-->
<!--                                <input type="text" class="form-control" name="name" id="name" v-model="fields.name"/>-->
<!--                                <div v-if="errors && errors.name" class="text-danger">{{ errors.name[0] }}</div>-->
<!--                            </div>-->

                            <div class="form-group">
                                <label for="company">Société</label>
                                <input type="text" class="form-control" name="company" id="company" v-model="fields.company"/>
                                <div v-if="errors && errors.company" class="text-danger">{{ errors.company[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="gender">Mme./M.</label>
                                <select name="gender" id="gender" v-model="fields.gender">
                                    <option value="Mme.">Mme.</option>
                                    <option value="M.">M.</option>
                                </select>
                                <div v-if="errors && errors.gender" class="text-danger">{{ errors.gender[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="firstname">Prénom</label>
                                <input type="text" class="form-control" name="firstname" id="firstname" v-model="fields.firstname"/>
                                <div v-if="errors && errors.firstname" class="text-danger">{{ errors.firstname[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="lastname">Nom</label>
                                <input type="text" class="form-control" name="lastname" id="lastname" v-model="fields.lastname"/>
                                <div v-if="errors && errors.lastname" class="text-danger">{{ errors.lastname[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="email">E-mail</label>
                                <input type="email" class="form-control" name="email" id="email"
                                       v-model="fields.email"/>
                                <div v-if="errors && errors.email" class="text-danger">{{ errors.email[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="mobilePhone">Téléphone</label>
                                <input type="text" class="form-control" name="mobilePhone" id="mobilePhone"
                                       v-model="fields.mobilePhone"/>
                                <div v-if="errors && errors.mobilePhone" class="text-danger">{{ errors.mobilePhone[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="agences">Qui voulez-vous contacter ?</label>
                                <select name="agences" id="agences" v-model="fields.agences">
                                    <option value="Agence CMO">Agence CMO</option>
                                    <option value="Agence DMO">Agence DMO</option>
                                    <option value="Agence EMO">Agence EMO</option>
                                    <option value="Service Web">Service Web</option>
                                </select>
                                <div v-if="errors && errors.agences" class="text-danger">{{ errors.agences[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="subject">Objet :</label>
                                <input type="subject" class="form-control" name="subject" id="subject"
                                       v-model="fields.subject"/>
                                <div v-if="errors && errors.subject" class="text-danger">{{ errors.subject[0] }}</div>
                            </div>


                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5"
                                          v-model="fields.message"></textarea>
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
    mixins: [FormMixin],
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
