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

        <v-container>
            <v-row class="justify-content-center">
                <v-col class="md-8">
                    <v-card class="card">

                        <v-form @submit.prevent="submit"
                                class="form-contact"
                                lazy-validation
                                ref="form"
                                v-model="valid"
                        >
                            <!--                            <div class="form-group">-->
                            <!--                                <label for="name">Name</label>-->
                            <!--                                <input type="text" class="form-control" name="name" id="name" v-model="fields.name"/>-->
                            <!--                                <div v-if="errors && errors.name" class="text-danger">{{ errors.name[0] }}</div>-->
                            <!--                            </div>-->

                            <p class="display-1 sous-titre">Informations générales</p>

                            <div class="form-group">
                                <label for="company">Société</label>
                                <v-text-field type="text" class="form-control" name="company" id="company"
                                       v-model="fields.company"/>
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
                                <v-text-field type="text" class="form-control" name="firstname" id="firstname"
                                       v-model="fields.firstname"/>
                                <div v-if="errors && errors.firstname" class="text-danger">{{ errors.firstname[0] }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="lastname">Nom</label>
                                <v-text-field type="text" class="form-control" name="lastname" id="lastname"
                                       v-model="fields.lastname"/>
                                <div v-if="errors && errors.lastname" class="text-danger">{{ errors.lastname[0] }}</div>
                            </div>

                            <p class="display-1 sous-titre">Coordonnées</p>

                            <div class="form-group">
                                <label for="email">E-mail</label>
                                <v-text-field type="email" class="form-control" name="email" id="email"
                                       v-model="fields.email"/>
                                <div v-if="errors && errors.email" class="text-danger">{{ errors.email[0] }}</div>
                            </div>

                            <div class="form-group">
                                <label for="mobilePhone">Téléphone</label>
                                <v-text-field type="text" class="form-control" name="mobilePhone" id="mobilePhone"
                                       v-model="fields.mobilePhone"/>
                                <div v-if="errors && errors.mobilePhone" class="text-danger">{{ errors.mobilePhone[0]
                                    }}
                                </div>
                            </div>

                            <p class="display-1 sous-titre">Votre message</p>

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
                                <v-text-field type="subject" class="form-control" name="subject" id="subject"
                                       v-model="fields.subject"/>
                                <div v-if="errors && errors.subject" class="text-danger">{{ errors.subject[0] }}</div>
                            </div>


                            <div class="form-group">
                                <label for="message">Message</label>
                                <v-textarea class="form-control" id="message" name="message" rows="5"
                                          v-model="fields.message"></v-textarea>
                                <div v-if="errors && errors.message" class="text-danger">{{ errors.message[0] }}</div>
                            </div>

                            <v-divider class="divider-contact"></v-divider>

                            <div class="form-check">
                                <v-checkbox
                                    class="checkbox form-check-input"
                                    v-model="checkbox"
                                    :rules="[v => !!v || 'Vous devez accepter de continuer !']"
                                    label="Êtes-vous d'accord sur le stockage des données transmises à l'entreprise ...... ?"
                                    required
                                ></v-checkbox>
                            </div>

                            <v-btn
                                :disabled="!checkbox"
                                color="#11a84b"
                                class="mr-4 button-contact"
                                @click="validate"
                            >
                                Validation
                            </v-btn>

                            <v-btn
                                color="#F04923"
                                class="mr-4 button-contact"
                                @click="reset"
                            >
                                Reset Form
                            </v-btn>

                            <button type="submit" class="btn btn-primary">Send message</button>

                            <div v-if="success" class="alert alert-success mt-3">
                                Message sent!
                            </div>
                        </v-form>

                    </v-card>
                </v-col>
            </v-row>
        </v-container>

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
        valid: true,

    }),
    mounted() {
        this.$store.dispatch('loadJumbotronsList')
    },
    computed: {
        ...mapState([
            'jumbotronsList'
        ]),
    },
    methods: {
        validate() {
            this.$refs.form.validate()
        },
        reset() {
            this.$refs.form.reset()
        },
    }
}
</script>

<style lang="scss" scoped>
#contact {

    .form-contact {
        caret-color: #11A84B !important;
    }

    .divider-contact {
        margin-top: 40px !important;
        padding-bottom: 20px !important;
    }

    .button-contact {
        color: white !important;
    }

    .sous-titre {
        padding-bottom: 20px;
        padding-top: 30px;
    }

}
</style>
