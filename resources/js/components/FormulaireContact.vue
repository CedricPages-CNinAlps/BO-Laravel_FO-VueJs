<template>
    <div id="contact" scoped>
        <Jumbotron
            v-for="jumbo in jumbotronsList"
            :key="jumbo.id"
            v-if="jumbo.header_onglets_id === idPage"
            :img="jumbo.img"
            :alt="jumbo.alt"
            :title="jumbo.title"
            :content="jumbo.content"
        />

        <v-container>
            <v-form @submit.prevent="submit" class="form-contact" lazy-validation ref="form" v-model="valid">
                <p class="display-1 sous-titre">Informations générales</p>

                <div class="form-group" itemprop="name">
                    <label for="company">Société</label>
                    <v-text-field
                        type="text"

                        name="company"
                        id="company"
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
                    <v-col cols="12" md="2">
                        <div class="form-group">
                            <label for="gender">Mme./M.</label>
                            <v-select name="gender" id="gender" v-model="fields.gender" :items="gender"
                                      :rules="selectRules" clearable required></v-select>
                            <div v-if="errors && errors.gender" class="red--text">{{ errors.gender[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="5">
                        <div class="form-group">
                            <label for="firstname">Prénom</label>
                            <v-text-field
                                type="text"

                                name="firstname"
                                id="firstname"
                                v-model="fields.firstname"
                                :counter="50"
                                maxlength="50"
                                :rules="nameRules"
                                clearable
                                required
                            />
                            <div v-if="errors && errors.firstname" class="red--text">{{ errors.firstname[0] }}</div>
                        </div>
                    </v-col>
                    <v-col cols="12" md="5">
                        <div class="form-group">
                            <label for="lastname">Nom</label>
                            <v-text-field
                                type="text"

                                name="lastname"
                                id="lastname"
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
                    <v-col cols="12" md="8">
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <v-text-field type="email" name="email" id="email" v-model="fields.email"
                                          :rules="emailRules" clearable required/>
                            <div v-if="errors && errors.email" class="red--text">{{ errors.email[0] }}</div>
                        </div>
                    </v-col>
                    <v-col cols="12" md="4">
                        <div class="form-group">
                            <label for="mobilePhone">Téléphone</label>
                            <v-text-field
                                type="text"

                                name="mobilePhone"
                                id="mobilePhone"
                                v-model="fields.mobilePhone"
                                :rules="phoneRules"
                                :counter="10"
                                maxlength="10"
                                clearable
                                required
                            />
                            <div v-if="errors && errors.mobilePhone" class="red--text">{{ errors.mobilePhone[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <p class="display-1 sous-titre">Votre message</p>

                <v-row>
                    <v-col cols="12" md="4">
                        <div class="form-group">
                            <label for="agences">Qui voulez-vous contacter ?</label>
                            <v-select name="agences" id="agences" v-model="fields.agences" :items="agences"
                                      :rules="selectRules" clearable required></v-select>
                            <div v-if="errors && errors.agences" class="red--text">{{ errors.agences[0] }}</div>
                        </div>
                    </v-col>

                    <!--                    Début Partie Checkbox-->
                    <v-col cols="12" md="8">
                        <v-list
                            flat
                            subheader
                            three-line
                        >
                            <label>Vous êtes intéresser par ...</label>

                            <v-list-item-group
                                v-model="settings"
                                multiple
                                active-class=""
                                v-for="(service, index) in services"
                                :key="index"
                            >
                                <v-subheader>Service {{ service.index }}</v-subheader>

                                <v-list-item>
                                    <template v-slot:default="{ active }">
                                        <v-list-item-action>
                                            <v-checkbox :input-value="active"></v-checkbox>
                                        </v-list-item-action>

                                        <v-list-item-content>
                                            <v-list-item-title>{{ service[index] }} Notifications</v-list-item-title>
                                        </v-list-item-content>
                                    </template>
                                </v-list-item>

                            </v-list-item-group>

                            <!--                            <v-subheader>Service après-vente</v-subheader>-->
                            <!--                            <v-subheader>Service administratif</v-subheader>-->

                        </v-list>
                    </v-col>
                    <!--                    Fin Partie Checkbox-->


                    <v-col cols="12" md="12">
                        <div class="form-group">
                            <label for="subject">Objet de la demande</label>
                            <v-text-field
                                type="subject"

                                name="subject"
                                id="subject"
                                v-model="fields.subject"
                                :rules="subjectRules"
                                :counter="100"
                                maxlength="100"
                                clearable
                                required
                            />
                            <div v-if="errors && errors.subject" class="red--text">{{ errors.subject[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <div class="form-group">
                    <label for="message">Message</label>
                    <v-textarea

                        id="message"
                        name="message"
                        rows="5"
                        v-model="fields.message"
                        :counter="4000"
                        maxlength="4000"
                        clearable
                        required
                    >
                        <!--                        :rules="messageRules"-->
                    </v-textarea>
                    <div v-if="errors && errors.message" class="red--text">{{ errors.message[0] }}</div>
                </div>

                <v-divider class="divider-contact"></v-divider>

                <div class="form-check">
                    <v-checkbox
                        class="checkbox"
                        v-model="checkbox"
                        :rules="[v => !!v || 'Vous devez accepter de continuer !']"
                        label="Êtes-vous d'accord sur le stockage des données transmises à l'entreprise ...... ?"
                        required
                    ></v-checkbox>
                </div>

                <v-alert v-if="success" class="ma-10" color="green" dismissible prominent type="info"> Le message a été
                    envoyé au destinataire
                </v-alert>

                <v-btn color="#F04923" class="ma-6 button-contact" @click="reset"> Effacer</v-btn>

                <v-btn type="submit" class="ma-6 button-contact" :disabled="!checkbox" color="#079e39"> Envoyer</v-btn>
            </v-form>
        </v-container>
    </div>
</template>

<script>
import Jumbotron from './subcomponents/Jumbotron'
import {mapState} from 'vuex'
import FormMixin from '../FormMixin'

export default {
    name: 'FormulaireContact',
    components: {Jumbotron},
    mixins: [FormMixin],
    data: () => ({
        action: '/submit',
        idPage: 6,
        valid: true,
        checkbox: false,
        gender: ['Mme', 'M.'],
        agences: ['Agence CMO', 'Agence DMO', 'Agence EMO', 'Service Web'],
        companyRules: [
            v => !!v || 'Le nom de la Société est requis, si non professionnel merci d\'écrire "Particulier" ',
            // v => v.length >= 2 || 'La société doivent contenir au minimu 2 caractères, si non professionnel merci d\'écrire "Particulier" ',
        ],
        nameRules: [v => !!v || 'Prénom et nom sont requis'],
        // v => v.length >= 2 || 'Le nom et prénom doivent contenir au minimu 2 caractères'],
        emailRules: [v => !!v || 'Un E-mail est requis', v => /.+@.+\..+/.test(v) || "L'e-mail doit être valide"],
        phoneRules: [
            v => !!v || 'Un téléphone est requis',
            v => /[0-9.]+/.test(v) || 'Le numéro doit être composer de caractères numériques',
            // v => v.length <= 10 || 'Le téléphone doit comporter 10 caractères',
        ],
        subjectRules: [v => !!v || 'Un téléphone est requis'],
        // v => v.length >= 10 || "L'Objet doit comporter 10 caractères minimum"],
        // messageRules: [v => v.length >= 25 || 'Min 25 caractères'],
        selectRules: [v => !!v || 'Merci de selectionner une valeur']
    }),
    computed: {
        ...mapState(['jumbotronsList']),
    },
    methods: {
        reset() {
            this.$refs.form.reset()
        },
    },
    created() {
        document.title = 'Groupe MO - Nous contacter'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Venez prendre un café avec le Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Contacter nous pour venir prendre un café dans l\'une de nos agences et nous vous aiderons à répondre à vos besoin')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Contacter Groupe MO, Contacter agence CMO, Contacter agence DMO, Contacter agence EMO')
    }
}
</script>

<style lang="scss" scoped>
#contact {
    .form-contact {
        caret-color: #079e39 !important;
    }

    .divider-contact {
        margin-top: 40px !important;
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
