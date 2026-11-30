var textarea = document.querySelector('#editor')
const p = document.querySelector('#user')

if (window.tinyMCE) {
    const author = p.innerText;
    let toggleText = 0;
    let toggleImg = 0;

    // F2 : TinyMCE auto-hébergé (licence GPL, comme la version du CDN) ; sans clé, il signale l'absence de licence.
    tinymce.overrideDefaults({...tinymce.defaultOptions, license_key: 'gpl', promotion: false}); // promotion : bouton « Get all features »

    // let scriptLoader = new tinyMCE.dom.ScriptLoader();
    // scriptLoader.load('https://cdn.jsdelivr.net/gh/AmauriC/tarteaucitron.js@1.9.6/tarteaucitron.js');

    // scriptLoader.loadQueue(function () {
    //     alert('All scripts are now loaded.');
    // });

    tinymce.init({
        selector: '#editor',
        language: 'fr_FR',
        language_url: '/js/tinymce/langs/fr_FR.js',
        directionality: 'ltr',
        // referrer_policy: 'strict-origin-when-cross-origin',
        // font_formats:'\"Trebuchet MS\", Helvetica, Verdana, sans-serif',
        content_langs: [
            {title: 'English', code: 'en'},
            {title: 'Spanish', code: 'es'},
            {title: 'French', code: 'fr'},
            {title: 'German', code: 'de'},
        ],
        mobile: {
            menubar: true,
        },
        //     plugins: 'image imagetools a11ychecker advcode code casechange export formatpainter linkchecker autolink lists checklist media mediaembed pageembed permanentpen powerpaste table advtable tinycomments tinymcespellchecker advlist link insertdatetime charmap emoticons hr searchreplace toc visualblocks preview print wordcount quickbars',
        plugins: 'image code autolink lists media table advlist link insertdatetime charmap emoticons searchreplace visualblocks preview wordcount quickbars anchor', // F3 : « scribensplugin » retiré, il n'a jamais existé (404, déjà sur le CDN),
        // toolbar: 'language preview | undo redo | removeformat formatselect styleselect | bold italic casechange| alignleft aligncenter alignright alignjustify | media image bullist link charmap emoticons hr toc table insertdatetime | searchreplace | wordcount code quickbars anchor | ad_lineheight',
        toolbar1: 'language preview | Cut Copie Paste undo redo | formatselect styleselect | media image charmap emoticons hr table insertdatetime | searchreplace | wordcount code quickbars | anchor BLOCKQUOTE',
        toolbar2: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript | alignleft aligncenter alignright alignjustify | Bullist Outdent Indent | link Unlink | h2 h3 h4',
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
        advlist_bullet_styles: 'default',
        paste_data_images: true,
        automatic_uploads: true,
        visualblocks_default_state: true,
        default_link_target: '_blank',
        link_default_protocol: 'https',
        quickbars_selection_toolbar: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript | alignleft aligncenter alignright alignjustify | quicklink Unlink | h2 h3 h4',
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
        toolbar3: 'OmbrageText | OmbrageImg | custom_dialog ',
        formats: {
            ombrageText: {
                inline: 'span',
                styles: {
                    'text-shadow': '0px 0px 10px rgba(0,0,0,0.4)',
                }
            },
            noshadowText: {
                inline: 'span',
                styles: {
                    'text-shadow': '0px 0px 0px rgba(0,0,0,0)',
                }
            },
            ombrageImg: {
                selector: '*',
                styles: {
                    'box-shadow': '0px 0px 10px currentColor',
                }
            },
            noshadowImg: {
                selector: '*',
                styles: {
                    'box-shadow': '0px 0px 0px rgba(0,0,0,0)',
                }
            }
        },
        setup: function (editor) {
            // editor.on('SkinLoaded', function () {
            //     editor.execCommand("ToggleSidebar", false, "showcomments", {skip_focus: true});
            // });
            editor.ui.registry.addButton('ombrageText', {
                text: 'Ombrage texte',
                onAction: () => {
                    if (!toggleText) {
                        editor.formatter.apply('ombrageText');
                        toggleText = !0;
                    } else {
                        editor.formatter.apply('noshadowText');
                        toggleText = 0;
                    }
                    return false;
                }
            });
            editor.ui.registry.addButton('ombrageImg', {
                text: 'Ombrage image',
                onAction: () => {
                    if (!toggleImg) {
                        editor.formatter.apply('ombrageImg');
                        toggleImg = !0;
                    } else {
                        editor.formatter.apply('noshadowImg');
                        toggleImg = 0;
                    }
                    return false;
                }
            });
            editor.ui.registry.addButton('custom_dialog', {
                allow_html_in_named_anchor: true,
                text: 'Ajout vidéos externes',
                onAction: function () {
                    // Open a Dialog
                    editor.windowManager.open({
                        title: 'Custom dialog box',
                        body: {
                            type: 'panel',
                            items: [
                                {
                                    type: 'selectbox',
                                    name: 'video_type',
                                    label: 'Provenance',
                                    items: [
                                        {text: 'Youtube', value: 'Youtube'},
                                        {text: 'Dailymotion', value: 'Dailymotion'},
                                    ],
                                    flex: true
                                },
                                {
                                    type: 'input',
                                    name: 'videoID',
                                    label: 'videoID',
                                    flex: true
                                },
                                {
                                    type: 'htmlpanel', // component type
                                    html: '<br><p>Où trouver l\'id de la vidéo ? <br><br>Pour chacun dans la barre d\'url :</p>' +
                                        '<ul>' +
                                        '<li><img src="/assets/other/id-video-youtube.png"></li>' +
                                        '<li><img src="/assets/other/id-video-dailymotion.png"></li>' +
                                        '</ul>' +
                                        '<p>ou, en cliquant sur le bouton partagé :</p>'+
                                        '<li>Youtube : <img src="/assets/other/partager-youtube.png"></li>' +
                                        '<li>Dailymotion : <img src="/assets/other/partager-dailymotion.png"></li>' +
                                        '</ul>'
                                }
                            ]
                        },
                        onSubmit: function (api) {
                            let videoID = api.getData().videoID;
                            // insert markup
                            if (api.getData().video_type === "Youtube") {
                                // Malgré le nocookie, Google ajoute des cookies !!!
                                editor.insertContent(`<iframe class="youtube_player mx-auto" title="Youtube iframe" type="text/html" width="560" height="315" src="//www.youtube-nocookie.com/embed/${videoID}?theme=light&amp;rel=0&amp;controls=controls&amp;showinfo=1&amp;autoplay=autoplay&amp;mute=0&amp;loop=loop"></iframe>`);
                                // let customYoutube = editor.schema.addCustomElements("videoID='"+videoID+"'", "width='560'", "height='315'", "theme='light'", "rel='0'", "controls='1'", "showinfo='1'", "autoplay='0'", "mute='0'", "loop='0'", "loading='0'");
                                // let customYoutube = "videoID='"+videoID+"' width='560' height='315' theme='light' rel='0' controls='1' showinfo='1' autoplay='0' mute='0' loop='0' loading='0'";
                                // editor.insertContent(`<h3>Integration Tinymce</h3><div class='youtube_player mx-auto' videoID='${videoID}' width='560' height='315' theme='light' rel='1' controls='1' showinfo='1' autoplay='0' mute='0' loop='0' loading='0'></div>`);
                                // editor.insertContent(`<h3>Integration Tinymce</h3><div class='youtube_player mx-auto' id='${videoID}' ${customYoutube} >${customYoutube}</div>`);

                            } else {
                                // Malgré les refus de cookie, dailymotion ajoute des cookies !!!
                                editor.insertContent(`<iframe class='dailymotion_player mx-auto' title="Dailymotion iframe" src="//www.dailymotion.com/embed/video/${videoID}?info=1&amp;autoPlay=autoplay&amp;api=null" width="560" height="315"></iframe>`);
                                // editor.insertContent(`<div class='dailymotion_player mx-auto' id='${videoID}' width='560' height='315' showinfo='1' autoplay='1' embedType='video'></div>`);
                            }
                            // close the dialog
                            api.close();
                            return videoID;
                        },
                        buttons: [
                            {
                                text: 'Close',
                                type: 'cancel',
                                onclick: 'close'
                            },
                            {
                                text: 'Insert',
                                type: 'submit',
                                primary: true,
                                enabled: true
                            }
                        ]
                    });
                    editor.options.register('scribens', {
                        processor: 'object',
                        default: {
                            api_key: 'mpJKQ4NSCQI5lQ8ihHha',
                            limit: '50000',
                            lang: "fr"
                        }
                    });
                }
            });
            // editor.ui.registry.addButton('HelloWorld', {
            //     text: 'HelloWorld !',
            //     // onAction: () => alert('Button clicked!'),
            //     onAction: (_) => {
            //         editor.insertContent("Hello the World my button is done !!!");
            //     }
            // });
            // editor.ui.registry.addButton('Alert', {
            //     text: 'Alert !',
            //     onAction: () => alert('Button clicked!'),
            // });
            // const toDateHtml = (date) => `<time datetime="${date.toString()}">${date.toDateString()}</time>`;
            // const toGmtHtml = (date) => `<time datetime="${date.toString()}">${date.toGMTString()}</time>`;
            // const toIsoHtml = (date) => `<time datetime="${date.toString()}">${date.toISOString()}</time>`;
            // editor.ui.registry.addSplitButton('Listbox', {
            //     text: 'Insert Date',
            //     onAction: (_) => editor.insertContent('<p>Its Friday!</p>'),
            //     onItemAction: (buttonApi, value) => editor.insertContent(value),
            //     fetch: (callback) => {
            //         const items = [
            //             {
            //                 type: 'choiceitem',
            //                 text: 'Insert Date',
            //                 value: toDateHtml(new Date())
            //             },
            //             {
            //                 type: 'choiceitem',
            //                 text: 'Insert GMT Date',
            //                 value: toGmtHtml(new Date())
            //             },
            //             {
            //                 type: 'choiceitem',
            //                 text: 'Insert ISO Date',
            //                 value: toIsoHtml(new Date())
            //             }
            //         ];
            //         callback(items);
            //     }
            // });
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
            // theme: 'mobile'
        },
        plugins: 'image code autolink lists media table advlist link insertdatetime charmap emoticons searchreplace visualblocks preview wordcount quickbars',
        // toolbar: 'language preview | undo redo | removeformat formatselect styleselect | bold italic casechange| alignleft aligncenter alignright alignjustify | media image bullist link charmap emoticons hr toc table insertdatetime | searchreplace addcomment | wordcount code quickbars',
        toolbar1: 'language preview | Cut Copie Paste undo redo | formatselect styleselect | media image charmap emoticons hr table insertdatetime | searchreplace | wordcount code quickbars | anchor BLOCKQUOTE',
        toolbar2: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript | alignleft aligncenter alignright alignjustify | Bullist Outdent Indent | link Unlink | h2 h3 h4',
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
        quickbars_selection_toolbar: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript | alignleft aligncenter alignright alignjustify | quicklink Unlink | h2 h3 h4',
        entity_encoding: 'raw',
        default_link_target: '_blank',
        relative_urls: false,
        link_default_protocol: 'https',
        toolbar3: 'OmbrageText | OmbrageImg | custom_dialog ',
        formats: {
            ombrageText: {
                inline: 'span',
                styles: {
                    'text-shadow': '0px 0px 10px rgba(0,0,0,0.4)',
                }
            },
            noshadowText: {
                inline: 'span',
                styles: {
                    'text-shadow': '0px 0px 0px rgba(0,0,0,0)',
                }
            },
            ombrageImg: {
                selector: '*',
                styles: {
                    'box-shadow': '0px 0px 10px currentColor',
                }
            },
            noshadowImg: {
                selector: '*',
                styles: {
                    'box-shadow': '0px 0px 0px rgba(0,0,0,0)',
                }
            }
        },
        setup: function (editor) {
            editor.on('SkinLoaded', function () {
                editor.execCommand("ToggleSidebar", false, "showcomments", {skip_focus: true});
            });
            editor.ui.registry.addButton('ombrageText', {
                text: 'Ombrage texte',
                onAction: () => {
                    if (!toggleText) {
                        editor.formatter.apply('ombrageText');
                        toggleText = !0;
                    } else {
                        editor.formatter.apply('noshadowText');
                        toggleText = 0;
                    }
                    return false;
                }
            });
            editor.ui.registry.addButton('ombrageImg', {
                text: 'Ombrage image',
                onAction: () => {
                    if (!toggleImg) {
                        editor.formatter.apply('ombrageImg');
                        toggleImg = !0;
                    } else {
                        editor.formatter.apply('noshadowImg');
                        toggleImg = 0;
                    }
                    return false;
                }
            });
            editor.ui.registry.addButton('custom_dialog', {
                allow_html_in_named_anchor: true,
                text: 'Ajout vidéos externes',
                onAction: function () {
                    // Open a Dialog
                    editor.windowManager.open({
                        title: 'Custom dialog box',
                        body: {
                            type: 'panel',
                            items: [
                                {
                                    type: 'selectbox',
                                    name: 'video_type',
                                    label: 'Provenance',
                                    items: [
                                        {text: 'Youtube', value: 'Youtube'},
                                        {text: 'Dailymotion', value: 'Dailymotion'},
                                    ],
                                    flex: true
                                },
                                {
                                    type: 'input',
                                    name: 'videoID',
                                    label: 'videoID',
                                    flex: true
                                },
                                {
                                    type: 'htmlpanel', // component type
                                    html: '<br><p>Où trouver l\'id de la vidéo ? <br><br>Pour chacun dans la barre d\'url :</p>' +
                                        '<ul>' +
                                        '<li><img src="/assets/other/id-video-youtube.png"></li>' +
                                        '<li><img src="/assets/other/id-video-dailymotion.png"></li>' +
                                        '</ul>' +
                                        '<p>ou, en cliquant sur le bouton partagé :</p>'+
                                        '<li>Youtube : <img src="/assets/other/partager-youtube.png"></li>' +
                                        '<li>Dailymotion : <img src="/assets/other/partager-dailymotion.png"></li>' +
                                        '</ul>'
                                }
                            ]
                        },
                        onSubmit: function (api) {
                            let videoID = api.getData().videoID;
                            // insert markup
                            if (api.getData().video_type === "Youtube") {
                                // Malgré le nocookie, Google ajoute des cookies !!!
                                editor.insertContent(`<iframe class="youtube_player mx-auto" title="Youtube iframe" type="text/html" width="560" height="315" src="//www.youtube-nocookie.com/embed/${videoID}?theme=light&amp;rel=0&amp;controls=controls&amp;showinfo=1&amp;autoplay=autoplay&amp;mute=0&amp;loop=loop"></iframe>`);

                            } else {
                                // Malgré les refus de cookie, dailymotion ajoute des cookies !!!
                                editor.insertContent(`<iframe class='dailymotion_player mx-auto' title="Dailymotion iframe" src="//www.dailymotion.com/embed/video/${videoID}?info=1&amp;autoPlay=autoplay&amp;api=null" width="560" height="315"></iframe>`);
                            }
                            // close the dialog
                            api.close();
                            return videoID;
                        },
                        buttons: [
                            {
                                text: 'Close',
                                type: 'cancel',
                                onclick: 'close'
                            },
                            {
                                text: 'Insert',
                                type: 'submit',
                                primary: true,
                                enabled: true
                            }
                        ]
                    });
                }
            });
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
            // theme: 'mobile'
        },
        plugins: 'image code autolink lists media table advlist link insertdatetime charmap emoticons searchreplace visualblocks preview wordcount quickbars',
        // toolbar: 'language preview | undo redo | removeformat formatselect styleselect | bold italic casechange| alignleft aligncenter alignright alignjustify | media image bullist link charmap emoticons hr toc table insertdatetime | searchreplace addcomment | wordcount code quickbars',
        toolbar1: 'language preview | Cut Copie Paste undo redo | formatselect styleselect | media image charmap emoticons hr table insertdatetime | searchreplace | wordcount code quickbars | anchor BLOCKQUOTE',
        toolbar2: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript | alignleft aligncenter alignright alignjustify | Bullist Outdent Indent | link Unlink | h2 h3 h4',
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
        quickbars_selection_toolbar: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript | alignleft aligncenter alignright alignjustify | quicklink Unlink | h2 h3 h4',
        entity_encoding: 'raw',
        default_link_target: '_blank',
        relative_urls: false,
        link_default_protocol: 'https',
        toolbar3: 'OmbrageText | OmbrageImg | custom_dialog ',
        formats: {
            ombrageText: {
                inline: 'span',
                styles: {
                    'text-shadow': '0px 0px 10px rgba(0,0,0,0.4)',
                }
            },
            noshadowText: {
                inline: 'span',
                styles: {
                    'text-shadow': '0px 0px 0px rgba(0,0,0,0)',
                }
            },
            ombrageImg: {
                selector: '*',
                styles: {
                    'box-shadow': '0px 0px 10px currentColor',
                }
            },
            noshadowImg: {
                selector: '*',
                styles: {
                    'box-shadow': '0px 0px 0px rgba(0,0,0,0)',
                }
            }
        },
        setup: function (editor) {
            editor.on('SkinLoaded', function () {
                editor.execCommand("ToggleSidebar", false, "showcomments", {skip_focus: true});
            });
            editor.ui.registry.addButton('ombrageText', {
                text: 'Ombrage texte',
                onAction: () => {
                    if (!toggleText) {
                        editor.formatter.apply('ombrageText');
                        toggleText = !0;
                    } else {
                        editor.formatter.apply('noshadowText');
                        toggleText = 0;
                    }
                    return false;
                }
            });
            editor.ui.registry.addButton('ombrageImg', {
                text: 'Ombrage image',
                onAction: () => {
                    if (!toggleImg) {
                        editor.formatter.apply('ombrageImg');
                        toggleImg = !0;
                    } else {
                        editor.formatter.apply('noshadowImg');
                        toggleImg = 0;
                    }
                    return false;
                }
            });
            editor.ui.registry.addButton('custom_dialog', {
                allow_html_in_named_anchor: true,
                text: 'Ajout vidéos externes',
                onAction: function () {
                    // Open a Dialog
                    editor.windowManager.open({
                        title: 'Custom dialog box',
                        body: {
                            type: 'panel',
                            items: [
                                {
                                    type: 'selectbox',
                                    name: 'video_type',
                                    label: 'Provenance',
                                    items: [
                                        {text: 'Youtube', value: 'Youtube'},
                                        {text: 'Dailymotion', value: 'Dailymotion'},
                                    ],
                                    flex: true
                                },
                                {
                                    type: 'input',
                                    name: 'videoID',
                                    label: 'videoID',
                                    flex: true
                                },
                                {
                                    type: 'htmlpanel', // component type
                                    html: '<br><p>Où trouver l\'id de la vidéo ? <br><br>Pour chacun dans la barre d\'url :</p>' +
                                        '<ul>' +
                                        '<li><img src="/assets/other/id-video-youtube.png"></li>' +
                                        '<li><img src="/assets/other/id-video-dailymotion.png"></li>' +
                                        '</ul>' +
                                        '<p>ou, en cliquant sur le bouton partagé :</p>'+
                                        '<li>Youtube : <img src="/assets/other/partager-youtube.png"></li>' +
                                        '<li>Dailymotion : <img src="/assets/other/partager-dailymotion.png"></li>' +
                                        '</ul>'
                                }
                            ]
                        },
                        onSubmit: function (api) {
                            let videoID = api.getData().videoID;
                            // insert markup
                            if (api.getData().video_type === "Youtube") {
                                // Malgré le nocookie, Google ajoute des cookies !!!
                                editor.insertContent(`<iframe class="youtube_player mx-auto" title="Youtube iframe" type="text/html" width="560" height="315" src="//www.youtube-nocookie.com/embed/${videoID}?theme=light&amp;rel=0&amp;controls=controls&amp;showinfo=1&amp;autoplay=autoplay&amp;mute=0&amp;loop=loop"></iframe>`);
                            } else {
                                // Malgré les refus de cookie, dailymotion ajoute des cookies !!!
                                editor.insertContent(`<iframe class='dailymotion_player mx-auto' title="Dailymotion iframe" src="//www.dailymotion.com/embed/video/${videoID}?info=1&amp;autoPlay=autoplay&amp;api=null" width="560" height="315"></iframe>`);
                            }
                            // close the dialog
                            api.close();
                            return videoID;
                        },
                        buttons: [
                            {
                                text: 'Close',
                                type: 'cancel',
                                onclick: 'close'
                            },
                            {
                                text: 'Insert',
                                type: 'submit',
                                primary: true,
                                enabled: true
                            }
                        ]
                    });
                }
            });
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
            // theme: 'mobile'
        },
        plugins: 'image code autolink lists media table advlist link insertdatetime charmap emoticons searchreplace visualblocks preview wordcount quickbars',
        // toolbar: 'language preview | undo redo | removeformat formatselect styleselect | bold italic casechange| alignleft aligncenter alignright alignjustify | bullist link charmap emoticons hr toc table insertdatetime | searchreplace addcomment | wordcount code quickbars',
        toolbar1: 'language preview | Cut Copie Paste undo redo | formatselect styleselect | charmap emoticons hr table insertdatetime | searchreplace | quickbars | BLOCKQUOTE',
        toolbar2: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript | alignleft aligncenter alignright alignjustify | Bullist Outdent Indent | link Unlink',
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
        quickbars_selection_toolbar: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript | alignleft aligncenter alignright alignjustify | quicklink Unlink',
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
        mobile: {
            menubar: true,
            // theme: 'mobile'
        },
        plugins: 'image code autolink lists media table advlist link insertdatetime charmap emoticons searchreplace visualblocks preview wordcount quickbars',
        // toolbar: 'language | undo redo | removeformat formatselect | bold italic |  charmap | searchreplace | wordcount code quickbars',
        toolbar1: 'language | Cut Copie Paste undo redo | formatselect styleselect | charmap | searchreplace | wordcount code quickbars ',
        toolbar2: 'removeformat | forecolor Backcolor fontsize | Bold Italic Underline Strikethrough subscript superscript',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        tinycomments_author_name: 'Name of the commenter',
        advlist_bullet_styles: 'none',
        visualblocks_default_state: true,
        quickbars_image_toolbar: 'alignleft aligncenter alignright | rotateleft rotateright | imageoptions',
        quickbars_selection_toolbar: 'removeformat formatselect | alignleft aligncenter alignright alignjustify | bold italic',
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
