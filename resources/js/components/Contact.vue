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
            <v-form
                method="post"
                action="#"
                class="form-contact"
                ref="form"
                v-model="valid"
                lazy-validation
                @submit.prevent="submit"
            >
                <p class="display-1 sous-titre">Informations générales</p>
                <v-text-field
                    v-model="fields.company"
                    :counter="100"
                    label="Société"
                ></v-text-field>
                <div v-if="errors && errors.company" class="text-danger">{{ errors.company[0] }}</div>

                <v-row>
                    <v-col
                        cols="12"
                        md="6"
                    >
                        <v-text-field
                            v-model="fields.firstname"
                            :rules="nameRules"
                            :counter="50"
                            label="Prénom"
                            required
                        ></v-text-field>
                        <div v-if="errors && errors.firstname" class="text-danger">{{ errors.firstname[0] }}</div>

                    </v-col>

                    <v-col
                        cols="12"
                        md="6"
                    >
                        <v-text-field
                            v-model="fields.lastname"
                            :rules="nameRules"
                            :counter="50"
                            label="Nom"
                            required
                        ></v-text-field>
                        <div v-if="errors && errors.lastname" class="text-danger">{{ errors.lastname[0] }}</div>

                    </v-col>
                </v-row>


                <p class="display-1 sous-titre">Coordonnées</p>
                <v-row>
                    <v-col
                        cols="12"
                        md="6"
                    >

                        <v-text-field
                            v-model="fields.email"
                            :rules="emailRules"
                            label="E-mail"
                            required
                        ></v-text-field>
                        <div v-if="errors && errors.email" class="text-danger">{{ errors.email[0] }}</div>

                    </v-col>
                    <v-col
                        cols="12"
                        md="6"
                    >
                        <v-text-field
                            v-model="fields.mobilePhone"
                            :rules="phoneRules"
                            :counter="10"
                            label="Téléphone"
                            required
                        ></v-text-field>
                        <div v-if="errors && errors.mobilePhone" class="text-danger">{{ errors.mobilePhone[0] }}</div>

                    </v-col>

                </v-row>

                <p class="display-1 sous-titre">Votre message</p>
                <p>Quelle agence souhaitez-vous contacter ?</p>
                <v-select
                    v-model="select"
                    :items="agences"
                    :rules="agencesRules"
                    required
                ></v-select>

<!--                <v-file-input-->
<!--                    v-model="filesInput"-->
<!--                    label="Ajouter vos fichiers"-->
<!--                    multiple-->
<!--                    counter-->
<!--                    show-size-->
<!--                    prepend-icon="mdi-paperclip"-->
<!--                >-->
<!--                    <template v-slot:selection="{ text }">-->
<!--                        <v-chip-->
<!--                            small-->
<!--                            label-->
<!--                            color="#11a84b"-->
<!--                        >-->
<!--                            {{ text }}-->
<!--                        </v-chip>-->
<!--                    </template>-->
<!--                </v-file-input>-->

                <v-text-field
                    v-model="fields.subject"
                    label="Objet de la demande"
                ></v-text-field>
                <div v-if="errors && errors.subject" class="text-danger">{{ errors.subject[0] }}</div>


                <v-textarea
                    :counter="3000"
                    label="Votre message :"
                    v-model="fields.message"
                    :rules="messageRules"
                ></v-textarea>
                <div v-if="errors && errors.message" class="text-danger">{{ errors.message[0] }}</div>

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

                <div v-if="success" class="alert alert-success mt-3">
                    Votre message a été envoyé.
                </div>

            </v-form>

        </v-container>
    </v-app>
</template>

<script>
import Jumbotron from "./subcomponents/Jumbotron";
import {mapState} from "vuex";
import FormMixin from '../FormMixin';

export default {
    mixins: [ FormMixin ],
    name: "Contact",
    components: {Jumbotron},
    data: () => ({
        idPage: 6,
        action: '/submit',
        valid: true,
        company: '',
        firstname: '',
        lastname: '',
        email: '',
        mobilePhone: '',
        select: null,
        agences: [
            'Agence CMO',
            'Agence DMO',
            'Agence EMO',
            'Service Web'
        ],
        subject: '',
        message: '',
        filesInput: [],
        nameRules: [
            v => !!v || 'Prénom et nom sont requis',
            v => v.length <= 50 || 'Name must be less than 10 characters',
        ],
        emailRules: [
            v => !!v || 'Un E-mail est requis',
            v => /.+@.+\..+/.test(v) || 'L\'e-mail doit être valide',
        ],
        phoneRules: [
            v => /[0-9.]+/.test(v) || 'Le numéro doit être composer de caractères numériques',
            v => v.length >= 10 || 'Le téléphone doit comporter 10 caractères',
        ],
        phoneRulesFix: [
            v => v || '',
            v => /[0-9.]+/.test(v) || 'Le numéro doit être composer de caractères numériques',
            v => v.length >= 10 || 'Le téléphone doit comporter 10 caractères',
        ],
        agencesRules: [
            v => !!v || 'L\'agence est requise'
        ],
        messageRules: [
            v => v.length >= 25 || 'Min 25 characters'
        ],
        checkbox: false
    }),
    mounted() {
        this.$store.dispatch('loadJumbotronsList')
    },
    computed: {
        ...mapState([
            'jumbotronsList'
        ]),
        // form: {
        //     get () {
        //         return this.$store.state.obj.form
        //     },
        //     set (value) {
        //         this.$store.commit('updateForm', value)
        //     }
        // }
    },
    methods: {
        validate() {
            this.$refs.form.validate()
        },
        reset() {
            this.$refs.form.reset()
        },
    },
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
