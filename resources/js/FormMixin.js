import axios from "axios";

export default {
    data: () => ({
        fields: {},
        errors: {},
        success: false,
        loaded: true,
        action: '',
    }),

    methods: {
        submit() {
            if (!this.loaded) {
                return
            }
            this.loaded = false
            this.success = false
            this.errors = {}

            if (!this.file) {
                this.fields.filename = null
                return this.sendForm()
            }

            // Le fichier part d'abord : le serveur renvoie son nom de stockage, joint ensuite au formulaire.
            const formData = new FormData();
            formData.append('file', this.file);
            axios.post('/store_file', formData, {
                headers: {
                    'content-type': 'multipart/form-data',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
                .then(response => {
                    this.successUpload = response.data.successUpload;
                    this.fields.filename = response.data.filename;
                    this.filename = "";
                    this.fileselected = "";
                    this.file = "";
                    document.getElementById('inputFileUpload').value = "";
                    this.sendForm()
                })
                .catch(error => {
                    this.loaded = true
                    this.errors = {
                        filename: error.response && error.response.status === 422
                            ? error.response.data.errors.file
                            : ['Envoi du fichier impossible, réessayez dans quelques minutes.']
                    }
                })
        },

        sendForm() {
            axios
                .post(this.action, {...this.fields, debut: document.querySelector('meta[name="jeton-formulaire"]')?.content})
                .then(response => {
                    this.fields = {} //Clear input fields.
                    this.loaded = true
                    this.success = true
                })
                .catch(error => {
                    this.loaded = true
                    const statut = error.response?.status
                    if (statut === 422) {
                        this.errors = error.response.data.errors || {}
                    } else if (statut === 429) {
                        this.errors = {message: ["Trop d'envois en peu de temps, réessayez dans quelques minutes."]}
                    } else {
                        // F1 : plus d'échec silencieux (erreur serveur, coupure réseau)
                        this.errors = {message: ["L'envoi n'a pas abouti. Réessayez dans quelques minutes ou appelez directement votre agence."]}
                    }
                })
            // N11 : plus d'appel à « save-form » (il n'enregistrait rien) ; /submit archive le contact.
        },
    },
}
