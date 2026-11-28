<template>
    <div id="contact">
        <SectionJumbotron :idPage="idPage" sur-titre="Contact"/>
        <SectionContent :idPage="idPage" position="top"/>
        <section class="section">
        <div class="conteneur">

            <v-form @submit.prevent="submit" class="formulaire" ref="form" v-model="valid"
                    enctype='multipart/form-data'>
                <!-- Honeypot : invisible pour les visiteurs, rempli par les robots -->
                <input type="text" name="website" v-model="fields.website" tabindex="-1" autocomplete="off"
                       aria-hidden="true" class="piege">
                <h2 class="formulaire__titre">Informations générales</h2>

                <div class="form-group" itemprop="name">
                    <label class="champ-libelle" for="company">Société</label>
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
                    />
                    <div v-if="errors && errors.company" class="erreur-champ">{{ errors.company[0] }}</div>
                </div>

                <v-row>
                    <v-col cols="12" md="2">
                        <div class="form-group">
                            <label class="champ-libelle" for="gender">Mme./M.</label>
                            <v-autocomplete name="gender" id="gender" v-model="fields.gender" :items="gender"
                                            :rules="selectRules" clearable required></v-autocomplete>
                            <div v-if="errors && errors.gender" class="erreur-champ">{{ errors.gender[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="5">
                        <div class="form-group">
                            <label class="champ-libelle" for="firstname">Prénom</label>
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
                            />
                            <div v-if="errors && errors.firstname" class="erreur-champ">{{ errors.firstname[0] }}</div>
                        </div>
                    </v-col>
                    <v-col cols="12" md="5">
                        <div class="form-group">
                            <label class="champ-libelle" for="lastname">Nom</label>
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
                            />
                            <div v-if="errors && errors.lastname" class="erreur-champ">{{ errors.lastname[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <h2 class="formulaire__titre">Coordonnées</h2>

                <v-row>
                    <v-col cols="12" md="8">
                        <div class="form-group">
                            <label class="champ-libelle" for="email">E-mail</label>
                            <v-text-field type="email" name="email" id="email" v-model="fields.email"
                                          :rules="emailRules" clearable required/>
                            <div v-if="errors && errors.email" class="erreur-champ">{{ errors.email[0] }}</div>
                        </div>
                    </v-col>
                    <v-col cols="12" md="4">
                        <div class="form-group">
                            <label class="champ-libelle" for="mobilePhone">Téléphone</label>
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
                            />
                            <div v-if="errors && errors.mobilePhone" class="erreur-champ">{{ errors.mobilePhone[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <h2 class="formulaire__titre">Votre message</h2>

                <v-row>
                    <v-col cols="12" md="4">
                        <div class="form-group">
                            <label class="champ-libelle" for="agences">Qui voulez-vous contacter ?</label>
                            <v-autocomplete v-if="(routeParams.agenc != null) || (fields.service === 'Recrutement')"
                                            name="agences" id="agences" v-model="fields.agences" :items="agencesBis"
                                            :rules="selectRules" clearable required></v-autocomplete>
                            <v-autocomplete v-else-if="routeParams.obj != null || fields.service != null"
                                            name="agences" id="agences" v-model="fields.agences" :items="agencesTer"
                                            :rules="selectRules" clearable required></v-autocomplete>
                            <v-autocomplete v-else name="agences" id="agences" v-model="fields.agences" :items="agences"
                                            :rules="selectRules" clearable required></v-autocomplete>
                            <div v-if="errors && errors.agences" class="erreur-champ">{{ errors.agences[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="8" v-show="fields.agences !== serviceWeb">
                        <div class="form-group">
                            <label class="champ-libelle" for="service">Quel service ?</label>
                            <v-autocomplete name="service" id="service"
                                            v-model="fields.service" :items="selectServices()"
                                            :rules="selectRules" clearable required
                            ></v-autocomplete>
                            <div v-if="errors && errors.service" class="erreur-champ">{{ errors.service[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="12" v-if="(fields.service != null) && (fields.service !== 'Recrutement')">
                        <div class="form-group">
                            <label class="champ-libelle" for="affirmation">Vous êtes intéressé par ...</label>
                            <v-autocomplete name="affirmation" id="affirmation"
                                            v-model="fields.affirmation" :items="selectAffirmations()"
                                            :rules="selectRulesAffirmations" clearable required auto-select-first
                            ></v-autocomplete>
                            <div v-if="errors && errors.affirmation" class="erreur-champ">{{ errors.affirmation[0] }}</div>
                        </div>
                    </v-col>

                    <v-col cols="12" md="12"
                           v-if="(fields.affirmation === 'Demande d\'ouverture de compte' && fields.service === 'Administration')">
                        <p><strong>Avant de poursuivre le formulaire, téléchargez le document suivant :</strong>
                            <a class="bouton bouton--contour bouton--petit" href="/Ouverture-Compte/CMO-Demande-Ouverture-Compte.pdf" target="_blank" v-if="fields.agences === 'Agence CMO - Grenoble'"><svg viewBox="0 0 24 24" aria-hidden="true"><path :d="iconeDocument"/></svg> Demande d'ouverture de compte CMO</a>
                            <a class="bouton bouton--contour bouton--petit" href="/Ouverture-Compte/DMO-Demande-Ouverture-Compte.pdf" target="_blank" v-else-if="fields.agences === 'Agence DMO - Chambéry'"><svg viewBox="0 0 24 24" aria-hidden="true"><path :d="iconeDocument"/></svg> Demande d'ouverture de compte DMO</a>
                        </p>
                        <br>
                        <p>Merci de compléter et signer le document, puis de nous
                            retourner celui-ci scanné avec les pièces suivantes :</p>
                        <ul>
                            <li>Un extrait KBIS de moins de 3 mois ;</li>
                            <li>Un relevé d'identité bancaire (RIB).</li>
                        </ul>
                        <p><strong>Sans l'intégralité des informations, votre demande ne pourra pas être traitée par
                            notre équipe administrative.</strong></p>
                    </v-col>

                    <v-col cols="12" md="12"
                           v-show="(fields.affirmation==='Autres demandes')||(fields.agences===serviceWeb)||(fields.service==='Recrutement')">
                        <div class="form-group">
                            <label class="champ-libelle" for="subject">Objet de la demande</label>
                            <v-text-field
                                type="subject"
                                name="subject"
                                id="subject"
                                v-model="fields.subject"
                                persistent-counter :counter="100"
                                maxlength="100"
                                clearable
                            />
                            <div v-if="errors && errors.subject" class="erreur-champ">{{ errors.subject[0] }}</div>
                        </div>
                    </v-col>
                </v-row>

                <div class="form-group" v-show="(fields.service==='Recrutement'||fields.affirmation==='Demande d\'ouverture de compte')">
                    <label class="champ-libelle" for="inputFileUpload" v-show="fields.service==='Recrutement'">Votre CV (2 Mo maximum)</label>
                    <label class="champ-libelle" for="inputFileUpload" v-show="fields.affirmation==='Demande d\'ouverture de compte'">Vos documents, en un seul fichier (2 Mo maximum)</label>
                    <input type="file" name="filename" id="inputFileUpload"
                           v-on:change="onFileChange"/>
                    <p class="fichier-choisi" v-if="filename !== null">{{ fileselected }}</p>
                    <div v-if="errors && errors.filename" class="erreur-champ">{{ errors.filename[0] }}</div>
                </div>

                <br>

                <div class="form-group"
                     v-show="(fields.affirmation!=null)||(fields.agences===serviceWeb)||(fields.service==='Recrutement')">
                    <label class="champ-libelle" for="message" v-if="fields.service==='Recrutement'">Message de
                        motivation</label>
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
                    >
                    </v-textarea>
                    <div v-if="errors && errors.message" class="erreur-champ">{{ errors.message[0] }}</div>
                </div>

                <hr class="separateur">

                <div class="form-check">
                    <v-checkbox
                        class="checkbox"
                        v-model="checkbox"
                        :rules="[v => !!v || 'Vous devez accepter de continuer !']"
                        label="En cochant cette case, vous reconnaissez avoir pris connaissance des CGU (*), donnez votre accord sur la transmission de vos informations, ci-dessus, par mail et le stockage des données transmises au Groupe MO ?"
                        required

                    ></v-checkbox>
                    <!--                    <div>-->
                    <p class="mention-rgpd">
                        <sup>*</sup><a href='/conditions-generales-utilisation'>CGU</a> (Conditions Générales
                        d'Utilisation) :
                        Les informations recueillies sur ce formulaire sont transmisses et enregistrées dans un
                        fichier mail informatisé par Microsoft Mail pour contacter le Groupe MO.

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

                <v-alert v-if="success && successUpload === ''" class="alerte" closable type="success"> Le message a été
                    envoyé au destinataire, vous recevrez un accusé de réception sur votre messagerie, vérifier vos spams.
                </v-alert>
                <v-alert v-else-if="success && successUpload !== ''" class="alerte" closable type="success">
                    {{ successUpload }}. Le message a été envoyé au destinataire, vous recevrez un accusé de réception sur votre
                    messagerie, vérifier vos spams.
                </v-alert>

                <button type="button" class="bouton bouton--alerte" @click="reset">Effacer</button>

                <button type="submit" class="bouton" :disabled="!checkbox || !loaded" v-aimant>{{ loaded ? 'Envoyer' : 'Envoi…' }} <span class="fleche" aria-hidden="true">→</span></button>
            </v-form>

        </div>
        </section>
        <SectionContent :idPage="idPage" position="center"/>
        <SectionContent :idPage="idPage" position="bottom"/>
    </div>
</template>

<script>
import {mdiFileDocument} from '@mdi/js'
import FormMixin from '../FormMixin'
import BlocContent from './subcomponents/BlocContent'
import store from "../stores/app";
import {unique} from "../design/listes";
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
            agences: [import.meta.env.MIX_GRENOBLE, import.meta.env.MIX_CHAMBERY, import.meta.env.MIX_WEB],
            agencesBis: [import.meta.env.MIX_GRENOBLE, import.meta.env.MIX_CHAMBERY, import.meta.env.MIX_GROUPE],
            agencesTer: [import.meta.env.MIX_GRENOBLE, import.meta.env.MIX_CHAMBERY],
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
            if (this.fields.agences === 'Groupe MO - Grenoble') {

                let serviceList = this.servicesContactsList.filter(service =>
                    service.name === 'Recrutement'
                )
                return unique(serviceList.map(element => element.name))
            } else {
                return unique(this.servicesContactsList.map(service => service.name))
            }

        },
        selectAffirmations() {
            if (this.routeParams.obj != null) {
                return this.fields.affirmation = this.routeParams.obj
            } else {
                let affirmationsList = this.servicesContactsList.filter(affirm =>
                    affirm.name === this.fields.service
                )
                return unique(affirmationsList.map(element => element.affirmation))
            }
        },
        autocompleteAgency() {
            if (this.routeParams.agenc != null) {
                if (this.agenc === 'Agence CMO') {
                    return this.fields.agences = import.meta.env.MIX_GRENOBLE
                } else if (this.agenc === 'Agence DMO') {
                    return this.fields.agences = import.meta.env.MIX_CHAMBERY
                } else if (this.agenc === 'Groupe MO') {
                    return this.fields.agences = import.meta.env.MIX_GROUPE
                } else return this.fields.agences = import.meta.env.MIX_GRENOBLE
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
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - Nous contacter'
        } else {
            document.title = 'Preprod Groupe MO - Nous contacter'
        }
        // document.title = 'Groupe MO - Nous contacter'
        document.querySelector('meta[name="title"]').setAttribute('content', 'Venez prendre un café avec le Groupe MO dans l\'une des agences CMO DMO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Contacter nous pour venir prendre un café dans l\'une de nos agences CMO DMO et nous vous aiderons à répondre à vos besoins avec la force du Groupe MO')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'Contacter Groupe MO, Contacter Groupe-MO, Contacter agence CMO, Contacter agence DMO, Contacter CMO, Contacter DMO, Contacter Groupe MO Saint-Egrève 38120, Contacter Groupe-MO Saint-Egrève 38120, Contacter agence CMO Saint-Egrève 38120, Contacter agence DMO Chambéry 73000, Contacter CMO Saint-Egrève 38120, Contacter DMO Chambéry 73000')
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

