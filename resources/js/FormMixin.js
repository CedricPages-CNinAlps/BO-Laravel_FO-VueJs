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
                .post(this.action, this.fields)
                .then(response => {
                    this.fields = {} //Clear input fields.
                    this.loaded = true
                    this.success = true
                })
                .catch(error => {
                    this.loaded = true
                    if (error.response.status === 422) {
                        this.errors = error.response.data.errors || {}
                    } else if (error.response.status === 429) {
                        this.errors = {message: ["Trop d'envois en peu de temps, réessayez dans quelques minutes."]}
                    }
                })

            axios
                .post('bo-groupe-mo/contactsaved/save-form', this.fields)
                .then(responseBis => {
                    this.fields = {}
                })
        },
    },
}
