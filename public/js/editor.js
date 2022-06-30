var textarea = document.querySelector('#editor')
const p = document.querySelector('#user')

if (window.tinyMCE) {

    const author = p.innerText;

    tinymce.init({
        selector: '#editor',
        language: 'fr_FR',
        language_url: '/js/tinymce/langs/fr_FR.js',
        directionality: 'ltr',
        content_langs: [
            {title: 'English', code: 'en'},
            {title: 'Spanish', code: 'es'},
            {title: 'French', code: 'fr'},
            {title: 'German', code: 'de'},
        ],
        //     plugins: 'image imagetools a11ychecker advcode code casechange export formatpainter linkchecker autolink lists checklist media mediaembed pageembed permanentpen powerpaste table advtable tinycomments tinymcespellchecker advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print wordcount quickbars',
        plugins: 'image code autolink lists media table advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print wordcount quickbars anchor',
        toolbar: 'language preview | undo redo | removeformat formatselect styleselect | bold italic casechange| alignleft aligncenter alignright alignjustify | media image bullist link charmap emoticons hr toc table insertdatetime | searchreplace | wordcount code quickbars anchor | ad_lineheight',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: author,
        tinycomments_author_name: author,
        table_class_list: [
            {title: 'Texte centré', value: 'ResponsiveTableCenter'},
            {title: 'Texte à gauche', value: 'ResponsiveTableLeft'},
            {title: 'Texte à droite', value: 'ResponsiveTableRight'},
            {title: 'Pas de formatage spécifique', value: 'None'},
        ],
        table_use_colgroups: false,
        table_style_by_css: true,
        mobile: {
            menubar: true,
            theme: 'mobile'
        },
        advlist_bullet_styles: 'default',
        paste_data_images: true,
        automatic_uploads: true,
        visualblocks_default_state: true,
        default_link_target: '_blank',
        link_default_protocol: 'https',
        quickbars_image_toolbar: 'alignleft aligncenter alignright | rotateleft rotateright | imageoptions',
        quickbars_selection_toolbar: 'removeformat formatselect | alignleft aligncenter alignright alignjustify | bold italic | quicklink h1 h2 h3',
        spellchecker_language: 'fr_FR',
        entity_encoding: 'raw',
        relative_urls: false,
        a11y_advanced_options: true,
        image_caption: true,
        images_upload_handler: function (blobinfo, success, failure) {
            var data = new FormData()
            data.append('attachable_id', textarea.dataset.id)
            data.append('attachable_type', textarea.dataset.type)
            data.append('image', blobinfo.blob(), blobinfo.filename())
            axios.post(textarea.dataset.url, data,
                {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    },
                    location: "public/uploads/"
                })
                .then(function (res) {
                    console.log(res.data.url)
                    // success(res.data.url)
                })
                .catch(function (err) {
                    // alert(err.response.statusText)
                    // success('Error')
                    failure(err.response.statusText)
                })
        },
        setup: function (editor) {
            editor.on('SkinLoaded', function () {
                editor.execCommand("ToggleSidebar", false, "showcomments", {skip_focus: true});
                // editor.addButton('ad_lineheight', {
                //     type: 'listbox',
                //     text: 'line-height',
                //     icon: true,
                //     values: [
                //         {text: '1', value: '1'},
                //         {text: '1.5', value: '1.5'},
                //         {text: '2', value: '2'},
                //         {text: '2.5', value: '2.5'},
                //         {text: '3', value: '3'}
                //     ],
                //     onselect: function(e) {
                //         var selected    =   tinyMCE.activeEditor.selection.getContent();
                //         var content     =   '<p style="line-height: '+this.value()+';">' + (selected != '' ? selected : '') + '</p>';
                //         editor.insertContent(content);
                //     }
                // });
            });
        },
        video_template_callback: function (data) {
            return '<video width="' + data.width + '" height="' + data.height + '"' + (data.poster ? ' poster="' + data.poster + '"' : '') + ' controls="controls" style="display: block; margin-left: auto; margin-right: auto">' +
                '\n' +
                '<source src="' + data.source + '"' + (data.sourcemime ? ' type="' + data.sourcemime + '"' : '') + ' />' +
                '\n' + (data.altsource ? '<source src="' + data.altsource + '"' + (data.altsourcemime ? ' type="' + data.altsourcemime + '"' : '') + ' />' +
                    '\n' : '') + '</video>';
        },

    })

    tinymce.init({
        selector: '#editor2',
        language: 'fr_FR',
        language_url: '/js/tinymce/langs/fr_FR.js',
        directionality: 'ltr',
        content_langs: [
            {title: 'English', code: 'en'},
            {title: 'Spanish', code: 'es'},
            {title: 'French', code: 'fr'},
            {title: 'German', code: 'de'},
        ],
        mobile: {
            menubar: true,
            theme: 'mobile'
        },
        plugins: 'image imagetools code autolink lists media table advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print wordcount quickbars',
        toolbar: 'language preview | undo redo | removeformat formatselect styleselect | bold italic casechange| alignleft aligncenter alignright alignjustify | media image bullist link charmap emoticons hr toc table insertdatetime | searchreplace addcomment | wordcount code quickbars',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        tinycomments_author_name: 'Name of the commenter',
        table_class_list: [
            {title: 'Texte centré', value: 'ResponsiveTableCenter'},
            {title: 'Texte à gauche', value: 'ResponsiveTableLeft'},
            {title: 'Texte à droite', value: 'ResponsiveTableRight'},
            {title: 'Pas de formatage spécifique', value: 'None'},
        ],
        table_use_colgroups: false,
        table_style_by_css: true,
        advlist_bullet_styles: 'default',
        visualblocks_default_state: true,
        spellchecker_language: 'fr_FR',
        quickbars_image_toolbar: 'alignleft aligncenter alignright | rotateleft rotateright | imageoptions',
        quickbars_selection_toolbar: 'removeformat formatselect | alignleft aligncenter alignright alignjustify | bold italic | quicklink h1 h2 h3',
        entity_encoding: 'raw',
        default_link_target: '_blank',
        relative_urls: false,
        link_default_protocol: 'https',
        setup: function (editor) {
            editor.on('SkinLoaded', function () {
                editor.execCommand("ToggleSidebar", true, "showcomments");
            })
        },
    })

    tinymce.init({
        selector: '#editor3',
        language: 'fr_FR',
        language_url: '/js/tinymce/langs/fr_FR.js',
        directionality: 'ltr',
        content_langs: [
            {title: 'English', code: 'en'},
            {title: 'Spanish', code: 'es'},
            {title: 'French', code: 'fr'},
            {title: 'German', code: 'de'},
        ],
        mobile: {
            menubar: true,
            theme: 'mobile'
        },
        plugins: 'image imagetools code autolink lists media table advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print wordcount quickbars',
        toolbar: 'language preview | undo redo | removeformat formatselect styleselect | bold italic casechange| alignleft aligncenter alignright alignjustify | media image bullist link charmap emoticons hr toc table insertdatetime | searchreplace addcomment | wordcount code quickbars',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        tinycomments_author_name: 'Name of the commenter',
        table_class_list: [
            {title: 'Texte centré', value: 'ResponsiveTableCenter'},
            {title: 'Texte à gauche', value: 'ResponsiveTableLeft'},
            {title: 'Texte à droite', value: 'ResponsiveTableRight'},
            {title: 'Pas de formatage spécifique', value: 'None'},
        ],
        table_use_colgroups: false,
        table_style_by_css: true,
        advlist_bullet_styles: 'default',
        visualblocks_default_state: true,
        spellchecker_language: 'fr_FR',
        quickbars_image_toolbar: 'alignleft aligncenter alignright | rotateleft rotateright | imageoptions',
        quickbars_selection_toolbar: 'removeformat formatselect | alignleft aligncenter alignright alignjustify | bold italic | quicklink p h2 h3',
        entity_encoding: 'raw',
        default_link_target: '_blank',
        relative_urls: false,
        link_default_protocol: 'https',
        setup: function (editor) {
            editor.on('SkinLoaded', function () {
                editor.execCommand("ToggleSidebar", true, "showcomments");
            })
        },
    })

    tinymce.init({
        selector: '#editorFooter',
        language: 'fr_FR',
        language_url: '/js/tinymce/langs/fr_FR.js',
        directionality: 'ltr',
        content_langs: [
            {title: 'English', code: 'en'},
            {title: 'Spanish', code: 'es'},
            {title: 'French', code: 'fr'},
            {title: 'German', code: 'de'},
        ],
        mobile: {
            menubar: true,
            theme: 'mobile'
        },
        plugins: 'image imagetools code autolink lists media table advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print wordcount quickbars',
        toolbar: 'language preview | undo redo | removeformat formatselect styleselect | bold italic casechange| alignleft aligncenter alignright alignjustify | bullist link charmap emoticons hr toc table insertdatetime | searchreplace addcomment | wordcount code quickbars',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        tinycomments_author_name: 'Name of the commenter',
        table_class_list: [
            {title: 'Texte centré', value: 'ResponsiveTableCenter'},
            {title: 'Texte à gauche', value: 'ResponsiveTableLeft'},
            {title: 'Texte à droite', value: 'ResponsiveTableRight'},
            {title: 'Pas de formatage spécifique', value: 'None'},
        ],
        table_use_colgroups: false,
        table_style_by_css: true,
        advlist_bullet_styles: 'none',
        visualblocks_default_state: true,
        spellchecker_language: 'fr_FR',
        quickbars_image_toolbar: 'alignleft aligncenter alignright | rotateleft rotateright | imageoptions',
        quickbars_selection_toolbar: 'removeformat formatselect | alignleft aligncenter alignright alignjustify | bold italic | quicklink h1 h2 h3',
        entity_encoding: 'raw',
        default_link_target: '_blank',
        relative_urls: false,
        link_default_protocol: 'https',
        setup: function (editor) {
            editor.on('SkinLoaded', function () {
                editor.execCommand("ToggleSidebar", true, "showcomments");
            })
        },
    })

    tinymce.init({
        selector: '#editorTitre',
        language: 'fr_FR',
        language_url: '/js/tinymce/langs/fr_FR.js',
        directionality: 'ltr',
        content_langs: [
            {title: 'English', code: 'en'},
            {title: 'Spanish', code: 'es'},
            {title: 'French', code: 'fr'},
            {title: 'German', code: 'de'},
        ],
        plugins: 'image imagetools code autolink lists media table advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print wordcount quickbars',
        toolbar: 'language | undo redo | removeformat formatselect | bold italic |  charmap | searchreplace addcomment | wordcount code quickbars',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        tinycomments_author_name: 'Name of the commenter',
        advlist_bullet_styles: 'none',
        visualblocks_default_state: true,
        quickbars_image_toolbar: 'alignleft aligncenter alignright | rotateleft rotateright | imageoptions',
        quickbars_selection_toolbar: 'removeformat formatselect | alignleft aligncenter alignright alignjustify | bold italic | quicklink h1 h2 h3',
        spellchecker_language: 'fr_FR',
        default_link_target: '_blank',
        entity_encoding: 'raw',
        relative_urls: false,
        link_default_protocol: 'https',
        setup: function (editor) {
            editor.on('SkinLoaded', function () {
                editor.execCommand("ToggleSidebar", true, "showcomments");
            })
        },
    })

    tinymce.init({
        selector: '#preview',
        readonly: true,
    })

    tinymce.init({
        selector: '#preview2',
        readonly: true,
    })

    tinymce.init({
        selector: '#preview3',
        readonly: true,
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
