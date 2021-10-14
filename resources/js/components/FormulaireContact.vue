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
                <!--                            <div class="form-group">-->
                <!--                                <label for="name">Name</label>-->
                <!--                                <input type="text" class="form-control" name="name" id="name" v-model="fields.name"/>-->
                <!--                                <div v-if="errors && errors.name" class="text-danger">{{ errors.name[0] }}</div>-->
                <!--                            </div>-->

                <p class="display-1 sous-titre">Informations générales</p>

                <div class="form-group">
                    <label for="company">Société</label>
                    <v-text-field type="text" class="form-control" name="company" id="company"
                                  v-model="fields.company"
                                  :counter="100"
                                  maxlength="100"
                                  :rules="companyRules"
                                  clearable
                    />
                    <!--                    <div v-if="errors && errors.company" class="text-danger">{{-->
                    <!--                            errors.company[0]-->
                    <!--                        }}-->
                    <!--                    </div>-->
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
                            >
                            </v-select>
                            <!--                            <div v-if="errors && errors.gender" class="text-danger">{{ errors.gender[0] }}</div>-->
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
                                          label="Prénom"
                            />
                            <!--                            <div v-if="errors && errors.firstname" class="text-danger">{{ errors.firstname[0] }}-->
                            <!--                            </div>-->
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
                            />
                            <!--                            <div v-if="errors && errors.lastname" class="text-danger">{{-->
                            <!--                                    errors.lastname[0]-->
                            <!--                                }}-->
                            <!--                            </div>-->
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
                            />
                            <!--                            <div v-if="errors && errors.email" class="text-danger">{{ errors.email[0] }}</div>-->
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
                            />
                            <!--                            <div v-if="errors && errors.mobilePhone" class="text-danger">{{ errors.mobilePhone[0] }}-->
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
                            >
                            </v-select>
                            <!--                            <div v-if="errors && errors.agences" class="text-danger">{{ errors.agences[0] }}-->
                        </div>
                        </div>
                    </v-col>
                    <v-col
                        cols="12"
                        md="8"
                    >
                        <div class="form-group">
                            <label for="subject">Objet :</label>
                            <v-text-field type="subject" class="form-control" name="subject" id="subject"
                                          v-model="fields.subject"
                                          :rules="subjectRules"
                                          :counter="100"
                                          maxlength="100"
                                          clearable
                            />
                            <!--                            <div v-if="errors && errors.subject" class="text-danger">{{ errors.subject[0] }}-->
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
                    ></v-textarea>
                    <!--                    <div v-if="errors && errors.message" class="text-danger">{{ errors.message[0] }}-->
                </div>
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
                    color="#F04923"
                    class="mr-4 button-contact"
                    @click="reset"
                >
                    Effacer
                </v-btn>

                <v-btn type="submit"
                       class="mr-4 button-contact"
                       :disabled="!checkbox"
                       color="#11a84b"
                >
                    Envoyer
                </v-btn>

                <div v-if="success" class="alert alert-success mt-3">
                    Message sent!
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
