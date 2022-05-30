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
            if (this.loaded) {
                this.loaded = false
                this.success = false
                this.errors = {}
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
                        }
                    })
                // axios
                //     .post('bo-groupe-mo/contactsaved/save-form', this.fields)
                //     .then(responseBis =>{
                //         this.fields = {}
                        // let attr = document.getElementById("text");
                        // attr.innerHTML = responseBis.fields.comeback;
                //     })
            }
        },
    },
}
