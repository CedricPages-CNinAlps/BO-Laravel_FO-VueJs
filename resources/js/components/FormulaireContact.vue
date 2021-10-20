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
            <v-form @submit.prevent="submit"
                    class="form-contact"
                    lazy-validation
                    ref="form"
                    v-model="valid"
            >
                <p class="display-1 sous-titre">Informations générales</p>

                <div class="form-group">
                    <label for="company">Société</label>
                    <v-text-field type="text" class="form-control" name="company" id="company"
                                  v-model="fields.company"
                                  :counter="100"
                                  maxlength="100"
                                  :rules="companyRules"
                                  clearable
                                  required
                    />
                    <div v-if="errors && errors.company" class="red--text">{{ errors.company[0] }}</div>
                </div>

                <v-row>
                    <v-col
                        cols="12"
                        md="2"
                    >
                        <div class="form-group">
                            <label for="gender">Mme./M.</label>
                            <v-select name="gender" id="gender"
                                      v-model="fields.gender"
                                      :items="gender"
                                      :rules="selectRules"
                                      clearable
                                      required
                            >
                            </v-select>
                            <div v-if="errors && errors.gender" class="red--text">{{ errors.gender[0] }}</div>
                        </div>
                    </v-col>

                    <v-col
                        cols="12"
                        md="5"
                    >
                        <div class="form-group">
                            <label for="firstname">Prénom</label>
                            <v-text-field type="text" class="form-control" name="firstname" id="firstname"
                                          v-model="fields.firstname"
                                          :counter="50"
                                          maxlength="50"
                                          :rules="nameRules"
                                          clearable
                                          required
                            />
                            <div v-if="errors && errors.firstname" class="red--text">{{ errors.firstname[0] }}
                            </div>
                        </div>
                    </v-col>
                    <v-col
                        cols="12"
                        md="5"
                    >
                        <div class="form-group">
                            <label for="lastname">Nom</label>
                            <v-text-field type="text" class="form-control" name="lastname" id="lastname"
                                          v-model="fields.lastname"
                                          :counter="50"
                                          maxlength="50"
                                          :rules="nameRules"
                                          clearable
                                          required
                            />
                            <div v-if="errors && errors.lastname" class="red--text">{{ errors.lastname[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <p class="display-1 sous-titre">Coordonnées</p>

                <v-row>
                    <v-col
                        cols="12"
                        md="8"
                    >
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <v-text-field type="email" class="form-control" name="email" id="email"
                                          v-model="fields.email"
                                          :rules="emailRules"
                                          clearable
                                          required
                            />
                            <div v-if="errors && errors.email" class="red--text">{{ errors.email[0] }}</div>
                        </div>
                    </v-col>
                    <v-col
                        cols="12"
                        md="4"
                    >
                        <div class="form-group">
                            <label for="mobilePhone">Téléphone</label>
                            <v-text-field type="text" class="form-control" name="mobilePhone" id="mobilePhone"
                                          v-model="fields.mobilePhone"
                                          :rules="phoneRules"
                                          :counter="10"
                                          maxlength="10"
                                          clearable
                                          required
                            />
                            <div v-if="errors && errors.mobilePhone" class="red--text">{{ errors.mobilePhone[0] }}
                            </div>
                        </div>
                    </v-col>
                </v-row>

                <p class="display-1 sous-titre">Votre message</p>

                <v-row>
                    <v-col
                        cols="12"
                        md="4"
                    >
                        <div class="form-group">
                            <label for="agences">Qui voulez-vous contacter ?</label>
                            <v-select name="agences" id="agences"
                                      v-model="fields.agences"
                                      :items="agences"
                                      :rules="selectRules"
                                      clearable
                                      required
                            >
                            </v-select>
                            <div v-if="errors && errors.agences" class="red--text">{{ errors.agences[0] }}
                            </div>
                        </div>
                    </v-col>
                    <v-col
                        cols="12"
                        md="8"
                    >
                        <div class="form-group">
                            <label for="subject">Objet de la demande</label>
                            <v-text-field type="subject" class="form-control" name="subject" id="subject"
                                          v-model="fields.subject"
                                          :rules="subjectRules"
                                          :counter="100"
                                          maxlength="100"
                                          clearable
                                          required
                            />
                            <div v-if="errors && errors.subject" class="red--text">{{ errors.subject[0] }}
                            </div>
                        </div>
                    </v-col>
                </v-row>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <v-textarea class="form-control" id="message" name="message" rows="5"
                                    v-model="fields.message"
                                    :counter="4000"
                                    maxlength="4000"
                                    :rules="messageRules"
                                    clearable
                                    required
                        ></v-textarea>
                        <div v-if="errors && errors.message" class="red--text">{{ errors.message[0] }}</div>
                    </div>

                    <v-divider class="divider-contact"></v-divider>

                    <div class="form-check">
                        <v-checkbox
                            class="checkbox form-check-input"
                            v-model="checkbox"
                            :rules="[v => !!v || 'Vous devez accepter pour nous contacter avant de continuer !']"
                            label="Le Groupe MO traite les données recueillies pour [finalités du traitement].
                            Pour en savoir plus sur la gestion de vos données personnelles et pour exercer vos droits, merci de nous contacter sur [Mail gestion RGPD]."
                            required
                        ></v-checkbox>
                    </div>

                    <v-alert v-if="success"
                             class="ma-10"
                             color="green"
                             dismissible
                             prominent
                             type="info"
                    >
                        Le message a été envoyé au destinataire
                    </v-alert>

                    <v-btn
                        color="#F04923"
                        class="ma-6 button-contact"
                        @click="reset"
                    >
                        Effacer
                    </v-btn>

                    <v-btn type="submit"
                           class="ma-6 button-contact"
                           :disabled="!checkbox"
                           color="#11a84b"
                    >
                        Envoyer
                    </v-btn>

            </v-form>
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
        checkbox: false,
        gender: [
            'Mme',
            'M.'
        ],
        agences: [
            'Agence CMO',
            'Agence DMO',
            'Agence EMO',
            'Service Web'
        ],
        companyRules: [
            v => !!v || 'Le nom de la Société est requis, si non professionnel merci d\'écrire "Particulier" ',
            v => v.length >= 2 || 'La société doivent contenir au minimu 2 caractères, si non professionnel merci d\'écrire "Particulier" ',
        ],
        nameRules: [
            v => !!v || 'Prénom et nom sont requis',
            v => v.length >= 2 || 'Le nom et prénom doivent contenir au minimu 2 caractères',
        ],
        emailRules: [
            v => !!v || 'Un E-mail est requis',
            v => /.+@.+\..+/.test(v) || 'L\'e-mail doit être valide',
        ],
        phoneRules: [
            v => !!v || 'Un téléphone est requis',
            v => /[0-9.]+/.test(v) || 'Le numéro doit être composer de caractères numériques',
            v => v.length <= 10 || 'Le téléphone doit comporter 10 caractères',
        ],
        subjectRules: [
            v => !!v || 'Un téléphone est requis',
            v => v.length >= 10 || 'L\'Objet doit comporter 10 caractères minimum',
        ],
        messageRules: [
            v => v.length >= 25 || 'Min 25 caractères',
        ],
        selectRules: [
            v => !!v || 'Merci de selectionner une valeur',
        ],
    }),
    computed: {
        ...mapState([
            'jumbotronsList'
        ]),
    },
    methods: {
        reset() {
            this.$refs.form.reset()
        },
    },
    mounted() {
        this.$matomo && this.$matomo.trackPageView(this.name);
        // let matomoScript = document.createElement('script')
        // matomoScript.setAttribute('src', 'vue-matomo/dist/vue-matomo.js')
        // document.head.appendChild(matomoScript)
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
