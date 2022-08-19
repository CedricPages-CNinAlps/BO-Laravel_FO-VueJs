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
        submit(e) {
            if (this.loaded) {
                this.loaded = false
                this.success = false
                this.errors = {}

                if(this.fields !== null && this.fields.filename !== null) {
                    e.preventDefault();
                    let currentObj = this;
                    const config = {
                        headers: {
                            'content-type': 'multipart/form-data',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        }
                    }
                    // form data
                    let formData = new FormData();
                    formData.append('file', this.file);
                    // send upload request
                    axios.post('/store_file', formData, config)
                        .then(function (response) {
                            currentObj.successUpload = response.data.successUpload;
                            currentObj.filename = "";
                            currentObj.fileselected = "";
                            currentObj.file = "";
                            currentObj.successUpload = "";
                            document.getElementById('inputFileUpload').value = "";
                        })
                        .catch(function (error) {
                            currentObj.output = error;
                        });
                }

                axios
                    .post(this.action, this.fields)
                    .then(response => {
                        // console.log(response.data)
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

                axios
                    .post('bo-groupe-mo/contactsaved/save-form', this.fields)
                    .then(responseBis => {
                        this.fields = {}
                        // let attr = document.getElementById("text");
                        // attr.innerHTML = responseBis.fields.comeback;
                    })
            }
        },
    },
}
