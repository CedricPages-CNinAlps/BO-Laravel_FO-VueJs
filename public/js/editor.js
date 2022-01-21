var textarea = document.querySelector('#editor')

if (window.tinyMCE) {

    tinymce.init({
        selector: '#editor',
        language: 'fr_FR',
        language_url : '/js/tinymce/langs/fr_FR.js',
        directionality :'ltr',
        content_langs: [
            { title: 'English', code: 'en' },
            { title: 'Spanish', code: 'es' },
            { title: 'French', code: 'fr' },
            { title: 'German', code: 'de' },
        ],
        plugins: 'image paste a11ychecker advcode casechange export formatpainter linkchecker autolink lists checklist media mediaembed pageembed permanentpen powerpaste table advtable tinycomments tinymcespellchecker advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print',
        toolbar: 'language visualblocks toc preview print table media image bullist link charmap emoticons hr insertdatetime searchreplace',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        advlist_bullet_styles: 'default',
        paste_data_images: true,
        automatic_uploads: true,
        visualblocks_default_state: true,
        images_upload_handler: function (blobinfo, success, failure) {
            var data = new FormData()
            data.append('attachable_id', textarea.dataset.id)
            data.append('attachable_type', textarea.dataset.type)
            data.append('image', blobinfo.blob(), blobinfo.filename())
            axios.post(textarea.dataset.url, data)
                .then(function (res) {
                    success(res.data.url)
                })
                .catch(function (err) {
                    alert(err.response.statusText)
                    success('http://placehold.it/350x150')
                    // failure(err.response.statusText)
                })
        }
    })

    tinymce.init({
        selector: '#editor2',
        language: 'fr_FR',
        language_url : '/js/tinymce/langs/fr_FR.js',
        directionality :'ltr',
        content_langs: [
            { title: 'English', code: 'en' },
            { title: 'Spanish', code: 'es' },
            { title: 'French', code: 'fr' },
            { title: 'German', code: 'de' },
        ],
        plugins: 'a11ychecker advcode casechange export formatpainter linkchecker autolink lists checklist pageembed permanentpen powerpaste table advtable tinycomments tinymcespellchecker advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print',
        toolbar: 'language visualblocks preview print table bullist link charmap hr emoticons searchreplace',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        advlist_bullet_styles: 'default',
        visualblocks_default_state: true,
    })

    tinymce.init({
        selector: '#editor3',
        language: 'fr_FR',
        language_url : '/js/tinymce/langs/fr_FR.js',
        directionality :'ltr',
        content_langs: [
            { title: 'English', code: 'en' },
            { title: 'Spanish', code: 'es' },
            { title: 'French', code: 'fr' },
            { title: 'German', code: 'de' },
        ],
        plugins: 'a11ychecker advcode casechange export formatpainter linkchecker autolink lists checklist pageembed permanentpen powerpaste table advtable tinycomments tinymcespellchecker advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print',
        toolbar: 'language visualblocks preview print table bullist link charmap hr emoticons searchreplace',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        advlist_bullet_styles: 'default',
        visualblocks_default_state: true,
    })

    tinymce.init({
        selector: '#editorFooter',
        language: 'fr_FR',
        language_url : '/js/tinymce/langs/fr_FR.js',
        directionality :'ltr',
        content_langs: [
            { title: 'English', code: 'en' },
            { title: 'Spanish', code: 'es' },
            { title: 'French', code: 'fr' },
            { title: 'German', code: 'de' },
        ],
        plugins: 'a11ychecker advcode casechange export formatpainter linkchecker autolink lists checklist pageembed permanentpen powerpaste table advtable advlist link insertdatetime charmap hr searchreplace toc visualblocks preview print nonbreaking',
        toolbar: 'language visualblocks preview print bullist link charmap hr searchreplace nonbreaking',
        toolbar_mode: 'floating',
        advlist_bullet_styles: 'none',
        visualblocks_default_state: true,
    })

    tinymce.init({
        selector: '#preview',
        language: 'fr_FR',
        language_url : '/js/tinymce/langs/fr_FR.js',
        directionality :'ltr',
        plugins: 'preview print',
        toolbar: 'preview print',
        menubar: 'file',
    })

    tinymce.init({
        selector: '#preview2',
        language: 'fr_FR',
        language_url : '/js/tinymce/langs/fr_FR.js',
        directionality :'ltr',
        plugins: 'preview print',
        toolbar: 'preview print',
        menubar: 'file',
    })
}

if ($('#editor').trumbowyg) {
    $('#editor').trumbowyg({
        btns: [
            ['formatting'],
            'btnGrp-design',
            ['link'],
            ['upload'],
            'btnGrp-justify',
            'btnGrp-lists',
            ['preformatted'],
            ['horizontalRule'],
            ['fullscreen']
        ],
        plugins: {
            upload: {
                serverPath: textarea.dataset.url,
                fileFieldName: 'image',
                urlPropertyName: 'url',
                statusPropertyName: 'id',
                data: [
                    {name: 'attachable_type', value: textarea.dataset.type},
                    {name: 'attachable_id', value: textarea.dataset.id}
                ],
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            }
        }
    })
}

if (window.CKEDITOR) {

    var editor = AlloyEditor.editable(textarea)
    editor.get('nativeEditor').on('imageAdd', function (event) {
        var data = new FormData()
        data.append('attachable_id', textarea.dataset.id)
        data.append('attachable_type', textarea.dataset.type)
        data.append('image', event.data.file)
        axios.post(textarea.dataset.url, data)
            .then(function (res) {
                event.data.el.$.src = res.data.url
            })
            .catch(function (err) {
                alert(err.response.statusText)
                event.data.el.$.remove()
            })
    })

}
