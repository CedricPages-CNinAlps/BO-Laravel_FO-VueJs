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
            <BlocContent
                v-for="content in contentsList"
                :key="content.titre_h2"
                v-if="content.header_onglets_id === idPage && content.position === 'top'"
                :content="content.content"
                :title="content.titre_h2"
            />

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

                <!--                <BlocContent-->
                <!--                    v-for="content in contentsList"-->
                <!--                    :key="content.titre_h2"-->
                <!--                    v-if="content.header_onglets_id === idPage && content.position === 'center'"-->
                <!--                    :content="content.content"-->
                <!--                    :title="content.titre_h2"-->
                <!--                />-->

                <p class="display-1 sous-titre">Votre message</p>

                <v-row>
                    <v-col cols="12" md="4">
                        <div class="form-group">
                            <label for="agences">Qui voulez-vous contacter ?</label>
                            <v-select name="agences" id="agences" v-model="fields.agences" :items="agences"
                                      :rules="selectRules" :value="autocompleteAgency()" clearable required></v-select>
                            <div v-if="errors && errors.agences" class="red--text">{{ errors.agences[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="8" v-show="fields.agences!='Service Web'">
                        <div class="form-group">
                            <label for="service">Quel service ?</label>
                            <v-select name="service" id="service"
                                      v-model="fields.service" :items="selectServices()"
                                      :rules="selectRules" clearable required
                                      :value="autocompleteService()"
                            ></v-select>
                            <div v-if="errors && errors.service" class="red--text">{{ errors.service[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="12" v-show="fields.service!=null">
                        <div class="form-group">
                            <label for="affirmation">Vous êtes intéresser par ...</label>
                            <v-select name="affirmation" id="affirmation"
                                      v-model="fields.affirmations" :items="autocompleteAffirm()"
                                      :rules="selectRules" clearable required
                                      :value="autocompleteAffirm()"
                            ></v-select>
                            <div v-if="errors && errors.affirmation" class="red--text">{{ errors.affirmation[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="12"
                           v-show="(fields.affirmations==='Autres demandes')||(fields.agences==='Service Web')">
                        <div class="form-group">
                            <label for="subject">Objet de la demande</label>
                            <v-text-field
                                type="subject"
                                name="subject"
                                id="subject"
                                v-model="fields.subject"
                                :counter="100"
                                maxlength="100"
                                clearable
                            />
                            <div v-if="errors && errors.subject" class="red--text">{{ errors.subject[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <div class="form-group" v-show="(fields.affirmations!=null)||(fields.agences==='Service Web')">
                    <label for="message">Message</label>
                    <!--                    <v-textarea-->
                    <!--                        id="message"-->
                    <!--                        name="message"-->
                    <!--                        rows="5"-->
                    <!--                        v-model="fields.message"-->
                    <!--                        :counter="4000"-->
                    <!--                        maxlength="4000"-->
                    <!--                        clearable-->
                    <!--                        required-->
                    <!--                    >-->
                    <v-textarea
                        id="message"
                        name="message"
                        rows="5"
                        v-model="fields.message"
                        :value="autocompleteMessage()"
                        :counter="4000"
                        maxlength="4000"
                        clearable
                        required>
                    </v-textarea>
                    <div v-if="errors && errors.message" class="red--text">{{ errors.message[0] }}</div>
                </div>

                <v-divider class="divider-contact"></v-divider>

                <div class="form-check">
                    <v-checkbox
                        class="checkbox"
                        v-model="checkbox"
                        :rules="[v => !!v || 'Vous devez accepter de continuer !']"
                        label="En cochant cette case, vous reconnaissez avoir pris connaissance des CGU (*), donnez votre accord sur la transmission de vos informations, ci-dessus, par mail et le stockage des données transmises au Groupe MO ?"
                        required
                    ></v-checkbox>
                    <div style='font-size: x-small; font-style: italic;'>
                        <p>
                            <sup>*</sup><a href='/conditions-generales-utilisation'
                                           style="text-decoration:none;color: black">CGU</a>: Conditions Générales
                            d'Utilisation
                            Les informations recueillies sur ce formulaire sont transmisses et enregistrées dans un
                            fichier mail informatisé par Microsoft Mail pour contacter le Groupe MO.

                            La base légale du
                            traitement est pour objectif commercial, service-aprés-vente ou administratif.
                            Les données collectées seront communiquées aux seuls destinataires suivants : <u>
                            {{ fields.agences }} {{ fields.service }}.</u>

                            Les données sont conservées pendant une durée indeterminée de conservation des données
                            prévue par les
                            CGU. Vous pouvez accéder aux données vous concernant, les rectifier, demander leur
                            effacement ou
                            exercer votre droit à la limitation du traitement de vos données.

                            Consultez le site cnil.fr pour plus d’informations sur vos droits.

                            Pour exercer ces droits ou pour toute question sur le traitement de vos données dans ce
                            dispositif, vous pouvez contacter le service chargé de l’exercice de ces droits dans les
                            CGU.

                            Si vous estimez, après nous avoir contactés, que vos droits « Informatique et Libertés » ne
                            sont pas respectés, vous pouvez adresser une réclamation à la CNIL.
                        </p>
                    </div>
                </div>

                <v-alert v-if="success" class="ma-10" color="green" dismissible prominent type="info"> Le message a été
                    envoyé au destinataire
                </v-alert>

                <v-btn color="#F04923" class="ma-6 button-contact" @click="reset">Effacer</v-btn>

                <v-btn type="submit" class="ma-6 button-contact" :disabled="!checkbox" color="#079e39"> Envoyer</v-btn>
            </v-form>

            <!--            <BlocContent-->
            <!--                v-for="content in contentsList"-->
            <!--                :key="content.titre_h2"-->
            <!--                v-if="content.header_onglets_id === idPage && content.position === 'bottom'"-->
            <!--                :content="content.content"-->
            <!--                :title="content.titre_h2"-->
            <!--            />-->
        </v-container>
    </div>
</template>

<script>
import Jumbotron from './subcomponents/Jumbotron'
import FormMixin from '../FormMixin'
import BlocContent from './subcomponents/BlocContent'
import store from "../stores/app";

export default {
    name: 'FormulaireContact',
    components: {Jumbotron, BlocContent},
    mixins: [FormMixin],
    data: () => ({
        action: '/submit',
        idPage: 6,
        valid: true,
        checkbox: false,
        gender: ['Mme', 'M.'],
        agences: ['Agence CMO - Grenoble', 'Agence DMO - Chambéry', 'Agence EMO - Nord Isère', 'Service Web'],
        // agences: [process.env.GRENOBLE, process.env.CHAMBERY, process.env.NORD_ISERE, process.env.WEB],
        companyRules: [
            v => !!v || 'Le nom de la Société est requis, si non professionnel merci d\'écrire "Particulier" ',
        ],
        nameRules: [v => !!v || 'Prénom et nom sont requis'],
        emailRules: [v => !!v || 'Un E-mail est requis', v => /.+@.+\..+/.test(v) || "L'e-mail doit être valide"],
        phoneRules: [
            v => !!v || 'Un téléphone est requis',
            v => /[0-9.]+/.test(v) || 'Le numéro doit être composer de caractères numériques',
        ],
        selectRules: [v => !!v || 'Merci de selectionner une valeur'],
    }),
    computed: {
        jumbotronsList() {
            return store.getters['general/jumbotronsList']
        },
        contentsList() {
            return store.getters['content/contentsList']
        },
        servicesContactsList() {
            return store.getters['content/servicesContactsList']
        },
    },
    methods: {
        reset() {
            this.$refs.form.reset()
        },
        selectServices() {
            return this.servicesContactsList.map(service => service.name)

        },
        selectAffirmations() {
            let affirmationsList = this.servicesContactsList.filter(affirm =>
                affirm.name === this.fields.service
            )
            return affirmationsList.map(element => element.affirmation)
        },
        autocompleteAgency() {
            if (this.agenc === 'CMO'){
                return this.fields.agences = 'Agence CMO - Grenoble'
            }
            else if (this.agenc === 'DMO'){
                return this.fields.agences = 'Agence DMO - Chambéry'
            }
            else if (this.agenc === 'EMO'){
                return this.fields.agences = 'Agence EMO - Nord Isère'
            } else {
                return this.fields.agences
            }
        },
        autocompleteService() {
            return this.serv != null ? this.fields.service = this.serv : this.fields.service
        },
        autocompleteAffirm() {
            return this.obj != null ? this.fields.affirmations = this.obj : this.fields.affirmations = this.selectAffirmations()
        },
        autocompleteMessage() {
            return this.msg != null ? this.fields.message = this.msg : this.fields.message
        }
    },
    created() {
        this.agenc = this.$route.params.agenc
        this.serv = this.$route.params.serv
        this.obj = this.$route.params.obj
        this.msg = this.$route.params.msg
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
