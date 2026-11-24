<template>
    <div id="contact" scoped>
        <SectionJumbotron :idPage="idPage"/>

        <v-container>
            <SectionContent :idPage="idPage" position="top"/>

            <v-form @submit.prevent="submit" class="form-contact" ref="form" v-model="valid"
                    enctype='multipart/form-data'>
                <!-- Honeypot : invisible pour les visiteurs, rempli par les robots -->
                <input type="text" name="website" v-model="fields.website" tabindex="-1" autocomplete="off"
                       aria-hidden="true" style="position: absolute; left: -9999px;">
                <p id="contact" class="text-h4 sous-titre">Informations générales</p>

                <div class="form-group" itemprop="name">
                    <label for="company"><strong><i>Société</i></strong></label>
                    <v-text-field
                        type="text"
                        name="company"
                        id="company"
                        v-model="fields.company"
                        persistent-counter :counter="100"
                        maxlength="100"
                        :rules="companyRules"
                        clearable
                        required
                        variant="solo"
                        color="green darken-3"
                    />
                    <div v-if="errors && errors.company" class="text-red">{{ errors.company[0] }}</div>
                </div>

                <v-row>
                    <v-col cols="12" md="2">
                        <div class="form-group">
                            <label for="gender"><strong><i>Mme./M.</i></strong></label>
                            <v-autocomplete name="gender" id="gender" v-model="fields.gender" :items="gender"
                                            :rules="selectRules" clearable required variant="solo"
                                            color="green darken-3"></v-autocomplete>
                            <div v-if="errors && errors.gender" class="text-red">{{ errors.gender[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="5">
                        <div class="form-group">
                            <label for="firstname"><strong><i>Prénom</i></strong></label>
                            <v-text-field
                                type="text"
                                name="firstname"
                                id="firstname"
                                v-model="fields.firstname"
                                persistent-counter :counter="50"
                                maxlength="50"
                                :rules="nameRules"
                                clearable
                                required
                                variant="solo"
                                color="green darken-3"
                            />
                            <div v-if="errors && errors.firstname" class="text-red">{{ errors.firstname[0] }}</div>
                        </div>
                    </v-col>
                    <v-col cols="12" md="5">
                        <div class="form-group">
                            <label for="lastname"><strong><i>Nom</i></strong></label>
                            <v-text-field
                                type="text"
                                name="lastname"
                                id="lastname"
                                v-model="fields.lastname"
                                persistent-counter :counter="50"
                                maxlength="50"
                                :rules="nameRules"
                                clearable
                                required
                                variant="solo"
                                color="green darken-3"
                            />
                            <div v-if="errors && errors.lastname" class="text-red">{{ errors.lastname[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <p class="text-h4 sous-titre">Coordonnées</p>

                <v-row>
                    <v-col cols="12" md="8">
                        <div class="form-group">
                            <label for="email"><strong><i>E-mail</i></strong></label>
                            <v-text-field type="email" name="email" id="email" v-model="fields.email"
                                          :rules="emailRules" clearable required variant="solo"/>
                            <div v-if="errors && errors.email" class="text-red">{{ errors.email[0] }}</div>
                        </div>
                    </v-col>
                    <v-col cols="12" md="4">
                        <div class="form-group">
                            <label for="mobilePhone"><strong><i>Téléphone</i></strong></label>
                            <v-text-field
                                type="text"
                                name="mobilePhone"
                                id="mobilePhone"
                                v-model="fields.mobilePhone"
                                :rules="phoneRules"
                                persistent-counter :counter="20"
                                maxlength="20"
                                clearable
                                required
                                variant="solo"
                                color="green darken-3"
                            />
                            <div v-if="errors && errors.mobilePhone" class="text-red">{{ errors.mobilePhone[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <p class="text-h4 sous-titre">Votre message</p>

                <v-row>
                    <v-col cols="12" md="4">
                        <div class="form-group">
                            <label for="agences"><strong><i>Qui voulez-vous contacter ?</i></strong></label>
                            <v-autocomplete v-if="(routeParams.agenc != null) || (fields.service === 'Recrutement')"
                                            name="agences" id="agences" v-model="fields.agences" :items="agencesBis"
                                            :rules="selectRules" clearable required variant="solo"
                                            color="green darken-3"></v-autocomplete>
                            <v-autocomplete v-else-if="routeParams.obj != null || fields.service != null"
                                            name="agences" id="agences" v-model="fields.agences" :items="agencesTer"
                                            :rules="selectRules" clearable required variant="solo"
                                            color="green darken-3"></v-autocomplete>
                            <v-autocomplete v-else name="agences" id="agences" v-model="fields.agences" :items="agences"
                                            :rules="selectRules" clearable required variant="solo"
                                            color="green darken-3"></v-autocomplete>
                            <div v-if="errors && errors.agences" class="text-red">{{ errors.agences[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="8" v-show="fields.agences !== serviceWeb">
                        <div class="form-group">
                            <label for="service"><strong><i>Quel service ?</i></strong></label>
                            <v-autocomplete name="service" id="service"
                                            v-model="fields.service" :items="selectServices()"
                                            :rules="selectRules" clearable required
                                            variant="solo"
                                            color="green darken-3"
                            ></v-autocomplete>
                            <div v-if="errors && errors.service" class="text-red">{{ errors.service[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="12" v-if="(fields.service != null) && (fields.service !== 'Recrutement')">
                        <div class="form-group">
                            <label for="affirmation"><strong><i>Vous êtes intéressé par ...</i></strong></label>
                            <v-autocomplete name="affirmation" id="affirmation"
                                            v-model="fields.affirmation" :items="selectAffirmations()"
                                            :rules="selectRulesAffirmations" clearable required auto-select-first
                                            variant="solo"
                                            color="green darken-3"
                            ></v-autocomplete>
                            <div v-if="errors && errors.affirmation" class="text-red">{{ errors.affirmation[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="12"
                           v-if="(fields.affirmation === 'Demande d\'ouverture de compte' && fields.service === 'Administration')">
                        <p><strong>Avant de poursuivre le formulaire, téléchargé le document suivant :</strong>
                            <v-btn color="grey-lighten-4"
                                   class="navigation"
                                   href="/Ouverture-Compte/AMN-Demande-Ouverture-Compte.pdf"
                                   target="_blank"
                                   v-if="fields.agences === 'Agence AMN - Villenord'"
                            >
                                <v-icon
                                    color="#079e39"
                                    class="pr-5"
                                    size="36"
                                >
                                    mdi-file-document
                                </v-icon>
                                Demande d'ouverture de compte AMN
                            </v-btn>
                            <v-btn color="grey-lighten-4"
                                   class="navigation"
                                   href="/Ouverture-Compte/AMS-Demande-Ouverture-Compte.pdf"
                                   target="_blank"
                                   v-else-if="fields.agences === 'Agence AMS - Montsud'"
                            >
                                <v-icon
                                    color="#079e39"
                                    class="pr-5"
                                    size="36"
                                >
                                    mdi-file-document
                                </v-icon>
                                Demande d'ouverture de compte AMS
                            </v-btn>
                        </p>
                        <br>
                        <p>Merci de compléter et signer le document, puis de nous
                            retourner celui-ci scanné avec les pièces suivantes :</p>
                        <ul>
                            <li>Un extrait KBIS de moins de 3 mois ;</li>
                            <li>Un relevé d'identité bancaire (RIB).</li>
                        </ul>
                        <p><strong>Sans l'intégralité des informations, votre demande ne pourras pas être traité par
                            notre équipe administrative.</strong></p>
                    </v-col>

                    <v-col cols="12" md="12"
                           v-show="(fields.affirmation==='Autres demandes')||(fields.agences===serviceWeb)||(fields.service==='Recrutement')">
                        <div class="form-group">
                            <label for="subject"><strong><i>Objet de la demande</i></strong></label>
                            <v-text-field
                                type="subject"
                                name="subject"
                                id="subject"
                                v-model="fields.subject"
                                persistent-counter :counter="100"
                                maxlength="100"
                                clearable
                                variant="solo"
                                color="green darken-3"
                            />
                            <div v-if="errors && errors.subject" class="text-red">{{ errors.subject[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <div class="form-group" v-show="(fields.service==='Recrutement'||fields.affirmation==='Demande d\'ouverture de compte')">
                    <label for="inputFileUpload" v-show="fields.service==='Recrutement'"><strong><i>Télécharger votre CV (Max : 2 mo):</i></strong></label>
                    <label for="inputFileUpload" v-show="fields.affirmation==='Demande d\'ouverture de compte'"><i>Télécharger vos documents dans un fichier unique (Max : 2 mo):</i></label>
                    <input type="file" name="filename" id="inputFileUpload"
                           v-on:change="onFileChange"/>
                    <p class="text-success" v-if="filename !== null">{{ fileselected }}</p>
                    <div v-if="errors && errors.filename" class="text-red">{{ errors.filename[0] }}</div>
                </div>

                <br>

                <div class="form-group"
                     v-show="(fields.affirmation!=null)||(fields.agences===serviceWeb)||(fields.service==='Recrutement')">
                    <label for="message" v-if="fields.service==='Recrutement'"><strong><i>Message de
                        motivation</i></strong></label>
                    <label for="message" v-else><strong><i>Message</i></strong></label>
                    <v-textarea
                        id="message"
                        name="message"
                        rows="5"
                        v-model="fields.message"
                        persistent-counter :counter="4000"
                        maxlength="4000"
                        clearable
                        required
                        variant="solo"
                    >
                    </v-textarea>
                    <div v-if="errors && errors.message" class="text-red">{{ errors.message[0] }}</div>
                </div>

                <v-divider class="divider-contact"></v-divider>

                <div class="form-check">
                    <v-checkbox
                        class="checkbox"
                        v-model="checkbox"
                        :rules="[v => !!v || 'Vous devez accepter de continuer !']"
                        label="En cochant cette case, vous reconnaissez avoir pris connaissance des CGU (*), donnez votre accord sur la transmission de vos informations, ci-dessus, par mail et le stockage des données transmises au Groupe Démo ?"
                        required
                        color="green darken-3"

                    ></v-checkbox>
                    <!--                    <div>-->
                    <p style='font-size: x-small !important; font-style: italic; text-align: justify'>
                        <sup>*</sup><a href='/conditions-generales-utilisation'>CGU</a> (Conditions Générales
                        d'Utilisation) :
                        Les informations recueillies sur ce formulaire sont transmisses et enregistrées dans un
                        fichier mail informatisé par Microsoft Mail pour contacter le Groupe Démo.

                        La base légale du
                        traitement est pour objectif commercial, service-aprés-vente ou administratif.
                        Les données collectées seront communiquées aux seuls destinataires suivants : <u>
                        {{ fields.agences }} {{ fields.service }}.</u>

                        Les données sont conservées pendant une durée indéterminée de conservation des données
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
                    <!--                    </div>-->
                </div>

                <v-alert v-if="success && successUpload === ''" class="ma-10" color="green" closable prominent
                         type="info"> Le message a été
                    envoyé au destinataire, vous recevrez un accusé de réception sur votre messagerie, vérifier vos spams.
                </v-alert>
                <v-alert v-else-if="success && successUpload !== ''" class="ma-10" color="green" closable prominent
                         type="info">
                    {{ successUpload }}. Le message a été envoyé au destinataire, vous recevrez un accusé de réception sur votre
                    messagerie, vérifier vos spams.
                </v-alert>

                <v-btn color="#F04923" class="ma-6 button-contact" @click="reset">Effacer</v-btn>

                <v-btn type="submit" class="ma-6 button-contact" :disabled="!checkbox" color="#079e39"> Envoyer</v-btn>
            </v-form>

            <SectionContent :idPage="idPage" position="center"/>

            <SectionContent :idPage="idPage" position="bottom"/>

        </v-container>
    </div>
</template>

<script>
import FormMixin from '../FormMixin'
import BlocContent from './subcomponents/BlocContent'
import store from "../stores/app";
import SectionJumbotron from "./sections/SectionJumbotron";
import SectionContent from "./sections/SectionContent";

export default {
    name: 'FormulaireContact',
    components: {SectionContent, SectionJumbotron, BlocContent},
    mixins: [FormMixin],
    data() {
        return {
            // Router 4 : valeurs de pré-remplissage passées par le lien dans history.state (ex-$route.params)
            routeParams: {...(window.history.state ?? {})},
            preprod: import.meta.env.MIX_APP_URL,
            serviceWeb: import.meta.env.MIX_WEB,
            action: '/submit',
            idPage: 7,
            valid: true,
            checkbox: false,
            gender: ['Mme', 'M.'],
            agences: [import.meta.env.MIX_VILLENORD, import.meta.env.MIX_MONTSUD, import.meta.env.MIX_WEB],
            agencesBis: [import.meta.env.MIX_VILLENORD, import.meta.env.MIX_MONTSUD, import.meta.env.MIX_GROUPE],
            agencesTer: [import.meta.env.MIX_VILLENORD, import.meta.env.MIX_MONTSUD],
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
            selectRulesAffirmations: [v => !!v || 'Merci de selectionner une valeur'],
            fileselected: '',
            filename: '',
            file: '',
            successUpload: '',
        }
    },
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
        onFileChange(e) {
            if (e.target.files[0].size > 2097152) {
                alert("Le fichier excède le poids max autorisé !");
                document.getElementById('inputFileUpload').value = "";
            } else {
                this.filename = e.target.files[0].name;
                this.fileselected = "Fichier sélectionné : " + e.target.files[0].name;
                this.file = e.target.files[0];
                this.fields.filename = this.filename
            }
        },
        reset() {
            document.getElementById('inputFileUpload').value = "";
            this.file = null
            this.filename = null
            this.fileselected = null
            this.routeParams.agenc = null
            this.routeParams.serv = null
            this.routeParams.obj = null
            this.routeParams.subj = null
            this.routeParams.msg = null
            this.$refs.form.reset()
        },
        selectServices() {
            if (this.fields.agences === 'Groupe Démo - Villenord') {

                let serviceList = this.servicesContactsList.filter(service =>
                    service.name === 'Recrutement'
                )
                return serviceList.map(element => element.name)
            } else {
                return this.servicesContactsList.map(service => service.name)
            }

        },
        selectAffirmations() {
            if (this.routeParams.obj != null) {
                return this.fields.affirmation = this.routeParams.obj
            } else {
                let affirmationsList = this.servicesContactsList.filter(affirm =>
                    affirm.name === this.fields.service
                )
                return affirmationsList.map(element => element.affirmation)
            }
        },
        autocompleteAgency() {
            if (this.routeParams.agenc != null) {
                if (this.agenc === 'Agence AMN') {
                    return this.fields.agences = import.meta.env.MIX_VILLENORD
                } else if (this.agenc === 'Agence AMS') {
                    return this.fields.agences = import.meta.env.MIX_MONTSUD
                } else if (this.agenc === 'Groupe Démo') {
                    return this.fields.agences = import.meta.env.MIX_GROUPE
                } else return this.fields.agences = import.meta.env.MIX_VILLENORD
            } else {
                return this.fields.agences
            }
        },
        autocompleteService() {
            return this.routeParams.serv != null ? this.fields.service = this.serv : this.fields.service
        },
        autocompleteAffirm() {
            return this.routeParams.obj != null ? this.fields.affirmation = this.obj.toString() : this.fields.affirmation
        },
        autocompleteMessage() {
            return this.routeParams.msg != null ? this.fields.message = this.msg : this.fields.message
        },
        autocompleteSubject() {
            return this.routeParams.subj != null ? this.fields.subject = this.subj : this.fields.subject
        }
    },
    created() {
        this.agenc = this.routeParams.agenc
        this.serv = this.routeParams.serv
        this.obj = this.routeParams.obj
        this.subj = this.routeParams.subj
        this.msg = this.routeParams.msg
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - Nous contacter'
        } else {
            document.title = 'Preprod Groupe Démo - Nous contacter'
        }
        // document.title = 'Groupe Démo - Nous contacter'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Venez prendre un café avec le Groupe Démo dans l\'une des agences AMN AMS')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Contacter nous pour venir prendre un café dans l\'une de nos agences AMN AMS et nous vous aiderons à répondre à vos besoins avec la force du Groupe Démo')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Contacter Groupe Démo, Contacter Groupe-Démo, Contacter agence AMN, Contacter agence AMS, Contacter AMN, Contacter AMS, Contacter Groupe Démo Saint-Exemple 99120, Contacter Groupe-Démo Saint-Exemple 99120, Contacter agence AMN Saint-Exemple 99120, Contacter agence AMS Montsud 99730, Contacter AMN Saint-Exemple 99120, Contacter AMS Montsud 99730')
        window.scrollTo(0, document.getElementById('#contact'))
        // Pré-remplissage depuis le lien d'origine, une seule fois (avant Vue 3 : :value="autocomplete…()" à chaque rendu)
        this.autocompleteAgency()
        this.autocompleteService()
        this.autocompleteAffirm()
        this.autocompleteSubject()
        this.autocompleteMessage()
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
