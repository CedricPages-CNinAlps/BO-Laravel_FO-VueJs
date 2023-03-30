<template>
    <div class="CGU">
        <h2 style="text-align: center !important;">Conditions générales de ventes</h2>
        <p style="text-align: center !important;">En vigueur au ...</p>
        <v-container>
            <v-card class="my-6" v-for="(article, index) in cgu" :key="index" elevation="8">
                <v-card-subtitle>{{ article.subtitle }}</v-card-subtitle>
                <v-card-text v-html="article.text"/>
            </v-card>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from "./subcomponents/LightJumbotron";

export default {
    name: "ConditionsGeneralesVentes",
    components: {LightJumbotron},
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - CGV'
        } else {
            document.title = 'Preprod Groupe MO - CGV'
        }
        // document.title = 'Groupe MO - CGU'
        document.querySelector('meta[name="title"]').setAttribute('content', 'CGV - Conditions Générales de ventes du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe MO, retrouvez nos conditions générales de ventes au sein des agences CMO/DMO du Groupe MO.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'CGV, Conditions générales de ventes, Groupe MO, Agence CMO, Agence DMO, Agence EMO, Groupe-MO, Agence-CMO, Agence-DMO, Agence-EMO, CMO, DMO, EMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000, Agence EMO Sainte-Blandine 38110, CMO Saint-Egrève 38120, DMO Chambéry 73000, EMO Sainte-Blandine 38110')
    },
    data: () => ({
        preprod: process.env.MIX_APP_URL,
        cgu: [
            {
                subtitle: 'PREAMBULE',
                text: 'Page en cours de construction'
            },
            // {
            //     subtitle: 'Article 1 : Les mentions légales',
            //     text: 'L\'édition du site <a target="_blank" href="/">' + process.env.MIX_APP_URL + '</a> est assurée par la Société SAS Groupe MO au capital de 2 702 900 euros, immatriculée au <a target="_blank" href="https://www.infogreffe.fr/entreprise-societe/878304831-groupe-mo-380119B020350000.html">RCS de GRENOBLE sous le numéro 878 304 831</a>, dont le siège social est situé au 94 rue des Moutonnées - 38120 St-Egrève - France <ul> <li>Numéro de téléphone <a target="_blank" href="tel:+33476561515">+33 (0)4 76 56 15 15</a> </li> <li>Adresse e-mail : <a target="_blank" href="mailto:web@groupe-mo.fr">web@groupe-mo.fr</a> </li> <li>Le Directeur de la publication est : Service Web du Groupe MO ;</li> <li>Numéro de TVA intracommunautaire : FR06 878 304 831 ;</li> </ul> L\'hébergeur du site <a target="_blank" href="/">' + process.env.MIX_APP_URL + '</a> est la société <a target="_blank" href="https://www.ovhcloud.com/fr/">OVHcloud</a>, dont le siège social est situé au au 2 rue Kellermann - 59100 Roubaix - France, avec le numéro de téléphone : <a target="_blank" href="tel:+338 99 70 17 61">+33 (0)8 99 70 17 61</a>.'
            // },
            // {
            //     subtitle: 'ARTICLE 2 : Accès au site',
            //     text: 'Le site <a target="_blank" href="/">' + process.env.MIX_APP_URL + '</a> permet à l\'Utilisateur un accès gratuit aux\n' +
            //         '                    services suivants :\n' +
            //         '                    Informations sur le Groupe MO (histoire, catalogue produits, actualité, localisation) et contact.\n' +
            //         '\n' +
            //         '                    Le site est accessible gratuitement en tout lieu à tout Utilisateur ayant un accès à Internet. Tous\n' +
            //         '                    les frais supportés par l\'Utilisateur pour accéder au service (matériel informatique, logiciels,\n' +
            //         '                    connexion Internet, etc.) sont à sa charge.'
            // },
            // {
            //     subtitle: 'ARTICLE 3 : Collecte des données',
            //     text: 'Le site assure à l\'Utilisateur une collecte et un traitement d\'informations personnelles dans le\n' +
            //         '                    respect de la vie privée conformément à la <a target="_blank"\n' +
            //         '                                                                  href="https://www.legifrance.gouv.fr/loda/id/LEGISCTA000006095896">loi\n' +
            //         '                    n°78-17 du 6 janvier 1978</a> relative à l\'informatique,\n' +
            //         '                    aux fichiers et aux libertés.\n' +
            //         '\n' +
            //         '                    En vertu de la loi Informatique et Libertés, en date du 6 janvier 1978, l\'Utilisateur dispose d\'un\n' +
            //         '                    droit d\'accès, de rectification, de suppression et d\'opposition de ses données personnelles.\n' +
            //         '                    L\'Utilisateur exerce ce droit :\n' +
            //         '                    <ul>\n' +
            //         '                        <li>par mail à l\'adresse email <a target="_blank" href="mailto:web@groupe-mo.fr">web@groupe-mo.fr</a>\n' +
            //         '                            ;\n' +
            //         '                        </li>\n' +
            //         '                        <li>par voie postale au Groupe MO - Service administration Web - 94 rue des Moutonnées - 38120\n' +
            //         '                            St-Egrève - France ;\n' +
            //         '                        </li>\n' +
            //         '                        <li>via un formulaire de <a target="_blank" href="contact-prenons-un-cafe">contact ' + process.env.MIX_WEB + '</a> ;\n' +
            //         '                        </li>\n' +
            //         '                    </ul>'
            // },
            // {
            //     subtitle: 'ARTICLE 4 : Propriété intellectuelle',
            //     text: 'Les marques, logos, signes ainsi que tous les contenus du site (textes, images, son…) font l\'objet\n' +
            //         '                    d\'une protection par le Code de la propriété intellectuelle et plus particulièrement par le droit\n' +
            //         '                    d\'auteur.\n' +
            //         '\n' +
            //         '                    La marque Groupe MO est une marque déposée par SAS Groupe MO.Toute représentation et/ou reproduction\n' +
            //         '                    et/ou exploitation partielle ou totale de cette marque, de quelque nature que ce soit, est\n' +
            //         '                    totalement prohibée.\n' +
            //         '\n' +
            //         '                    L\'Utilisateur doit solliciter l\'autorisation préalable du site pour toute reproduction, publication,\n' +
            //         '                    copie des différents contenus. Il s\'engage à une utilisation des contenus du site dans un cadre\n' +
            //         '                    strictement privé, toute utilisation à des fins commerciales et publicitaires est strictement\n' +
            //         '                    interdite.\n' +
            //         '\n' +
            //         '                    Toute représentation totale ou partielle de ce site par quelque procédé que ce soit, sans\n' +
            //         '                    l’autorisation expresse de l’exploitant du site Internet constituerait une contrefaçon sanctionnée\n' +
            //         '                    par l’<a target="_blank"\n' +
            //         '                             href="https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000032655082/">article L\n' +
            //         '                    335-2 et suivants du Code de la propriété intellectuelle</a>.\n' +
            //         '\n' +
            //         '                    Il est rappelé conformément à l’<a target="_blank"\n' +
            //         '                                                       href="https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000037388886/">article\n' +
            //         '                    L122-5 du Code de propriété intellectuelle</a> que l’Utilisateur\n' +
            //         '                    qui reproduit, copie ou publie le contenu protégé doit citer l’auteur et sa source.'
            // },
            // {
            //     subtitle: 'ARTICLE 5 : Responsabilité',
            //     text: 'Les sources des informations diffusées sur le site <a target="_blank" href="/">' + process.env.MIX_APP_URL + '</a> sont\n' +
            //         '                    réputées fiables mais le site\n' +
            //         '                    ne garantit pas qu’il soit exempt de défauts, d’erreurs ou d’omissions.\n' +
            //         '\n' +
            //         '                    Les informations communiquées sont présentées à titre indicatif et général sans valeur\n' +
            //         '                    contractuelle. Malgré des mises à jour régulières, le site <a target="_blank"\n' +
            //         '                                                                                  href="/">' + process.env.MIX_APP_URL + '</a> ne peut être\n' +
            //         '                    tenu\n' +
            //         '                    responsable de la modification des dispositions administratives et juridiques survenant après la\n' +
            //         '                    publication. De même, le site ne peut être tenue responsable de l’utilisation et de l’interprétation\n' +
            //         '                    de l’information contenue dans ce site.\n' +
            //         '\n' +
            //         '                    Le site <a target="_blank" href="/">' + process.env.MIX_APP_URL + '</a> ne peut être tenu pour responsable d’éventuels\n' +
            //         '                    virus qui pourraient infecter\n' +
            //         '                    l’ordinateur ou tout matériel informatique de l’Internaute, suite à une utilisation, à l’accès, ou\n' +
            //         '                    au téléchargement provenant de ce site.\n' +
            //         '\n' +
            //         '                    La responsabilité du site ne peut être engagée en cas de force majeure ou du fait imprévisible et\n' +
            //         '                    insurmontable d\'un tiers.'
            // },
            // {
            //     subtitle: 'ARTICLE 6 : Liens hypertextes',
            //     text: 'Des liens hypertextes peuvent être présents sur le site. L’Utilisateur est informé qu’en cliquant\n' +
            //         '                    sur ces liens, il sortira du site <a target="_blank" href="/">' + process.env.MIX_APP_URL + '</a>. Ce dernier n’a pas\n' +
            //         '                    de contrôle sur les pages web sur\n' +
            //         '                    lesquelles aboutissent ces liens et ne saurait, en aucun cas, être responsable de leur contenu.'
            // },
            // {
            //     subtitle: 'ARTICLE 7 : Cookies',
            //     text: 'L’Utilisateur est informé que lors de ses visites sur le site, un cookie peut s’installer\n' +
            //         '                    automatiquement sur son logiciel de navigation.\n' +
            //         '\n' +
            //         '                    Les cookies sont de petits fichiers stockés temporairement sur le disque dur de l’ordinateur de\n' +
            //         '                    l’Utilisateur par votre navigateur et qui sont nécessaires à l’utilisation du site <a\n' +
            //         '                    target="_blank" href="/">' + process.env.MIX_APP_URL + '</a>. Les\n' +
            //         '                    cookies ne contiennent pas d’information personnelle et ne peuvent pas être utilisés pour identifier\n' +
            //         '                    quelqu’un. Un cookie contient un identifiant unique, généré aléatoirement et donc anonyme. Certains\n' +
            //         '                    cookies expirent à la fin de la visite de l’Utilisateur, d’autres restent.\n' +
            //         '\n' +
            //         '                    L’information contenue dans les cookies est utilisée pour améliorer le site <a target="_blank"\n' +
            //         '                                                                                                   href="/">' + process.env.MIX_APP_URL + '</a>.\n' +
            //         '\n' +
            //         '                    En naviguant sur le site, L’Utilisateur les accepte.\n' +
            //         '\n' +
            //         '                    L’Utilisateur doit toutefois donner son consentement quant à l’utilisation de certains cookies.\n' +
            //         '\n' +
            //         '                    A défaut d’acceptation, l’Utilisateur est informé que certaines fonctionnalités ou pages risquent de\n' +
            //         '                    lui être refusées.\n' +
            //         '\n' +
            //         '                    L’Utilisateur pourra désactiver ces cookies par l’intermédiaire des paramètres figurant au sein de\n' +
            //         '                    son logiciel de navigation, localisé en pied de page du site dans la partie "Gestion de l\'accord de\n' +
            //         '                    suivi de navigation".'
            // },
            // {
            //     subtitle: 'ARTICLE 8 : Droit applicable et juridiction compétente\n',
            //     text: 'La législation française s\'applique au présent contrat. En cas d\'absence de résolution amiable d\'un\n' +
            //         '                    litige né entre les parties, les tribunaux français seront seuls compétents pour en connaître.\n' +
            //         '\n' +
            //         '                    Pour toute question relative à l’application des présentes CGU, vous pouvez joindre l’éditeur aux\n' +
            //         '                    coordonnées inscrites à l’<a href="/conditions-generales-utilisation#:~:text=Article%201">ARTICLE\n' +
            //         '                    1</a>.'
            // },
        ]
    }),
}
</script>

<style lang="scss" scoped>
.CGU {
    padding-bottom: 40px;
}
</style>
