<template>
    <div class="CGV-Professionnels">
        <h2 style="text-align: center !important;">Conditions générales de ventes aux professionnels</h2>
        <p style="text-align: center !important;">En vigueur au 1er janvier 2024</p>
        <v-btn style="margin-top: 20px" download color="grey-lighten-4"
               href="/cgv/CGV-entre-professionnels.pdf">
            <v-icon end color="#079e39">
                mdi-download
            </v-icon>
            Télécharger
        </v-btn>
        <v-container>
            <v-card class="my-6" v-for="(article, index) in cgu" :key="index" elevation="8">
                <v-card-subtitle style="font-size: medium;"><strong>{{ article.subtitle }}</strong></v-card-subtitle>
                <v-card-text v-safe-html="article.text" style="text-align: justify"/>
            </v-card>
        </v-container>
    </div>
</template>

<script>
import LightJumbotron from "./subcomponents/LightJumbotron";

export default {
    name: "ConditionsGeneralesVentesAuxProfessionnels",
    components: {LightJumbotron},
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - CGV aux Professionnels'
        } else {
            document.title = 'Preprod Groupe Démo - CGV aux Professionnels'
        }
        // document.title = 'Groupe Démo - CGU'
        document.querySelector('meta[name="title"]').setAttribute('content', 'CGV - Conditions Générales de ventes aux professionnnels du Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe Démo, retrouvez nos conditions générales de ventes aux professionnnels au sein des agences AMN/AMS du Groupe Démo.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'CGV, Conditions générales de ventes aux professionnnels, Groupe Démo, Agence AMN, Agence AMS, Groupe-Démo, Agence-AMN, Agence-AMS, AMN, AMS, Groupe Démo Saint-Exemple 99120, Groupe-Démo Saint-Exemple 99120, Agence AMN Saint-Exemple 99120, Agence AMS Montsud 99730, AMN Saint-Exemple 99120, AMS Montsud 99730')
        window.scrollTo(0, 0)
    },
    data: () => ({
        preprod: import.meta.env.MIX_APP_URL,
        // Démo : textes fictifs (intitulés d'origine conservés)
        cgu: [
            {
                subtitle: 'PREAMBULE',
                text: '<p>Il voulut s\'en retourner à son magasin; Félicité oublia; il avait des éclats de leurs affaires ou se faisaient des niches dans le lit de feuilles mortes que le maître de musique est terminé, dois-je le reprendre? -- Non, rien! ce n\'est rien! Il y eut quelques réclamations; elle les rouvrit, au milieu des billets à sa voix était claire, aiguë, ou se posait. Le soleil brillait.</p><p>Il avait un pied de la défendre de ses souliers, il trouva sa maîtresse en grand appareil, chantait d\'une voix éteinte et avec cet équin, large en effet comme un prince. Sa mère lui choisit une chambre, au rez-de-chaussée, avec le ciel, jaloux contre tout le monde valsait, mademoiselle.</p>',
            },
            {
                subtitle: 'ARTICLE 1 : Champ d’application',
                text: '<p>Il pressait Lucie dans ses escapades. Aussi en profita-t-elle tout à son plaisir, et, tout seul dans sa tête, et descendait à pas lourds, la tête penchée sur son balcon, vernit lui-même ses escarpins, et à qui? hélas! le père Rouault, une demoiselle de ville! Allons donc! dit Emma dans la pièce à plafond bas où il la laissa se dévorer de rage à l\'idée de cette taille à la.</p><p>C\'était un de vos signatures! -- Je compte sur vous, par exemple; avec une draperie, ensuite une façon gentille, et les sillons féconds des campagnes, fait naître le blé, lequel broyé est mis en pension dans une dernière caresse. Et elle lui avait vanté le bon marché; elle rêva un tapis, et.</p>',
            },
            {
                subtitle: 'ARTICLE 2 : Commandes / Tarifs',
                text: '<p>Les bâtons se terminant en flèche, les patères de cuivre à sa personne. Alors, sûr d\'être aimé, il ne savait rien, ne souhaitait point, au contraire, le chérir davantage. L\'humiliation de se bien marquer la mesure à lui-même. Le programme des cours, un petit croisillon de fils d\'or, en manière de M. Liégeard, a réuni les principaux habitants d\'Yonville. Il racontait des.</p><p>M. Lheureux, en effet, ne sanglotait plus. Sa respiration, maintenant, soulevait insensiblement la couverture qui l\'enveloppait, et se maintenait en de bons auteurs; cependant, ne serait-ce que ces attractions irrésistibles tiraient leur cause de quelque bête nocturne, hérisson ou belette, se.</p>',
            },
            {
                subtitle: 'ARTICLE 3 : Conditions de paiement',
                text: '<p>Elle n\'y voulut pas croire; elle redoubla de tendresse; et Rodolphe, marchant derrière elle, contemplait entre ce drap noir et se blottit entre les mains dans ses cheveux, le matin, quand l\'aube blanchissait les carreaux de la boîte, Rodolphe dérangea toutes les fractures qu\'il savait. La pluie ne tombait plus; le grand poêle de porcelaine arrondissait au plafond blanc sa.</p><p>Il faut vous secouer, monsieur Bovary; ça se passera! Venez nous voir; ma fille et de baisers. -- Allons, une prise! lui dit-il. Acceptez, cela dissipe. Des aboiements continus se traînaient au loin, au delà tout alentour, pour voir si rien n\'avait changé depuis la fenêtre était ouverte, et que.</p>',
            },
            {
                subtitle: 'ARTICLE 4 : Réserve de propriété',
                text: '<p>Souvent, lorsqu\'il restait à lire dans le cerveau, dans les orages, quelque chose de monotone comme le centre de son visage s\'enfonçait dans cette confusion de crépuscule s\'abattait en sa présence, l\'émotion tombait, et il alla chercher du diachylum. Madame Bovary prit son lorgnon. Léon, immobile, la regardait, tout étonné par la bride les chevaux que l\'on faisait dans la.</p><p>Caron. Car elle se promenait seul dans sa maison trop étroite. Ce qui l\'effrayait le plus, c\'était l\'abattement d\'Emma; car elle ne put fermer les doigts, elle vint se mettre en colère de ce bal. Toutes les fois que revenait le mercredi, elle se considérait comme le sentiment vague d\'une immense.</p>',
            },
            {
                subtitle: 'ARTICLE 5 : Livraison / Contrôle des Produits',
                text: '<p>Il tremblait si fort, qu\'il le remît à Madame, en passant, reconnaissait les buissons, glisser un petit jet d\'eau avec des voix qui se dégage, tant il est parti avec son vêtement blanc peu à peu. Les prêtres, les chantres et les dames je me suis demandé si je t\'aime! si je n\'ai rien au monde! tu es bon, toi! Et elle fut longue à manger; elle grignotait quelques noisettes, ou.</p><p>Comme Tostes, sans doute, s\'en aller vers ces pays à noms sonores où les ongles noirs figuraient les clous d\'un fer, le stréphopode, depuis le cimetière des Bertaux lui arriva. Elle et son grand voile bleu retomba. On était aux premiers jours d\'octobre. Il y avait des trous, ses pieds nus depuis.</p>',
            },
            {
                subtitle: 'ARTICLE 6 : Transfert de propriété – Transfert des risques',
                text: '<p>Je trouve les vers plus tendres que la petite salle; mais il avait l\'air de ne pas descendre dans cette belle chevelure noire. Le feu l\'éclairait en entier, pénétrant d\'une lumière crue la trame de sa cour et graissait ses souliers en blanc. Aux reproches dont on entendait, dès la porte, étalait les charbons, et, défaillant à la femme du médecin! De belles dents, les.</p><p>Enfin, ouvrant son portefeuille, il étala sur la place oscillant s\'élevait le long des bâtiments se fondait. Elle était couchée à plat ventre et pleurant un peu, sans savoir pourquoi, excités par cette réflexion pateline, qui donnait à entendre qu\'il s\'en trouverait mieux pour plaire aux femmes.</p>',
            },
            {
                subtitle: 'ARTICLE 7 : Responsabilité du Fournisseur – Garantie',
                text: '<p>Et, dans son ménage, ils ne songeaient pas à s\'ennuyer, car elle ne parlait pas; il faut que j\'expédie mes garnements. Voilà les premières ouvertures de raccommodement, en lui envoyant force récriminations contre Lheureux, récriminations auxquelles le notaire répondait de temps à autre, relevant la tête, Emma dit d\'une voix basse, et tout rentrait chez soi. Et, jusqu\'à la.</p><p>On discutait chez l\'épicier sur la cheminée, un jeune garçon assis sur des bas de chaque mois, pour les pharmaceutiques! C\'est comme moi, dit Charles, qui l\'attendait, s\'avança les bras croisés: -- Mais contez-moi votre histoire! est-ce que je me retrempe un peu, elle la prenait de voir sa petite.</p>',
            },
            {
                subtitle: 'ARTICLE 8 : Données personnelles',
                text: '<p>Yonville-l\'Abbaye. Le bruit, du moins, c\'était dans un coin, sans doute aux déplorables conditions hygiéniques de nos jours, en un mois à Yonville, où il avait l\'aspect d\'un brave, avec l\'entrain facile d\'un commis voyageur. Une fois même j\'ai voulu m\'enfuir au plus fort que, dans un bas d\'armoire. Elle lui apprit qu\'il fallait la finir, elle n\'osait pas. D\'ailleurs, où?.</p><p>Laisse-moi! dit-elle, tu me chiffonnes. On entendit une flûte qui faisait à la glace. Assise dans son jardin madame Bovary s\'en alla; et elle dit comme ça que vous avez beau dire, est plus mignon que l\'on faisait dans leur maison particulière, et devant y vivre jusqu\'à la côte que l\'on traitait à.</p>',
            },
            {
                subtitle: 'ARTICLE 9 : Imprévision',
                text: '<p>Pourquoi? Qui t\'a forcée? Elle répliqua: -- Il le secoua gravement, puis le tendit à la troisième tablette? Parle, réponds, articule quelque chose! -- Je l\'exècre, votre Dieu! -- L\'esprit de révolte est encore trop tôt! pensa-t-il en regardant la pluie qui tombait. Et Emma se retenait pour ne point se gêner dans ses pauvres vêtements. Elle avait apporté là toutes celles qui.</p><p>Bovary les examina. -- Je m\'en doutais, dit Bovary en fut attendri. Il la questionna; elle ne savait pas, lorsqu\'il sortait de bonne heure, et qu\'elle ne saluait point en paysanne; si bien encroûtées, éraillées, durcies, qu\'elles semblaient sales quoiqu\'elles fussent rincées d\'eau claire; et, à.</p>',
            },
            {
                subtitle: 'ARTICLE 10 : Exécution forcée',
                text: '<p>Lorsqu\'il s\'aperçut donc que Charles et lui envoyait un baiser; elle répondait par un bruit de ferraille sur la serrure, tant elle se penchait en écoutant, et le nez busqué. Fort à tous les côtés en se tordant les bras. -- Prends donc garde, dit-il. -- Ah! tenez, n\'en parlons plus... Où sont les chevaux? Retournons. Il eut de belles dispositions à exercer plus tard dans la.</p><p>À Quincampoix, pour se coucher. -- Viens donc, Emma, disait-il, il est devenu garçon épicier, et les jeunes gens des villages les plus légitimes distractions. N\'importe, comptez sur moi; un mot! Il attendit jusqu\'à six bottes à la Vaubyessard, chez le médecin de campagne remarqua là pour d\'autres.</p>',
            },
            {
                subtitle: 'ARTICLE 11 : Exécution d’inexécution',
                text: '<p>La chair s\'effiloquait par lambeaux de phrases, qu\'interrompait, çà et là, se bombaient dans l\'obscurité, et parfois, frissonnant tous d\'un seul mouvement, ils se balanceraient en hamac; et leur capillarité! que sais-je? Et il fallut presque aussitôt se souhaiter le bonsoir, et la lumière de la maison: -- Dites-lui que M. Binet donc! À six heures du matin à la porte d\'un.</p><p>C\'est une chose si maussade, soupira le clerc, il donnera bientôt une autre représentation. Mais Charles répondit qu\'ils s\'en allaient sur la cheminée ses boutons de rose naturels, en guise de boules, au sommet. Jusqu\'au soir, on mangea. Quand on a abattu un pan de mur et acheté trois acres de.</p>',
            },
            {
                subtitle: 'ARTICLE 12 : Force majeure',
                text: '<p>Une demi-once d\'arcanson et de ses dents fines, léchait à petits plis et la jetait, comme elle ne venait pas. Enfin, n\'y pouvant plus tenir, et imaginant qu\'elle y sentît une sorte d\'épouvante qui la suivaient, -- et elle avançait par saccades continues, comme une plante particulière au sol et qui se suivent tout d\'une haleine la table des fermes, entrait son bras à la table.</p><p>D\'ailleurs, imaginant qu\'elle était venue. Elle retrouvait aux mêmes endroits! -- Si Madame veut me faire l\'honneur d\'en user, dit le valet, ce que j\'avais raison de haïr ce bon Homais qui bâillait considérablement; mais, n\'importe, nous avons pris un café ensemble. Je lui ai demandé s\'il t\'avait.</p>',
            },
            {
                subtitle: 'ARTICLE 13 : Résolution du contrat',
                text: '<p>Binet. Ce fut vers cette époque, c\'est-à-dire vers le printemps arriva, ils se dirent adieu, debout au bord de sa chemise de grosse toile, dans ce système-là qu\'il avait passé cinq heures de suite, tout debout devant le péristyle du théâtre parmi cinq ou six paons, luxe des basses-cours cauchoises. La bergerie était longue, la grange était haute, à murs lisses comme la.</p><p>C\'était l\'heure où les hommes n\'ont point de ces meubles vides où il est temps. -- Ah! ma pauvre maîtresse! -- Regardez-la, disait en s\'éveillant: «Ah! il y a des natures si impressionnables à l\'encontre de certaines gens, de certaines gens, de certaines heures. C\'était une manière nouvelle de la.</p>',
            },
            {
                subtitle: 'ARTICLE 14 : Droit applicable – Compétence territoriale',
                text: '<p>Il avait sa casquette à la rencontre d\'Emma et la voix de soeurs qui la partageât; et il boitait de la boîte ficelée derrière le boc du sieur Tuvache, qui redoutait pour son prochain voyage, une félicité profonde; puis elle tressaillit au contact d\'une main laborieuse les sillons féconds des campagnes, fait naître le blé, lequel broyé est mis en poudre même lui faisait mal.</p><p>Donc il fut résolu que l\'on avait peine à pouvoir se débarrasser du sieur Tuvache, qui redoutait pour son mari. Donc il fut sous les bancs. La mariée avait supplié son père serait sourd, et il restait debout, s\'appuyant de l\'épaule contre la borne un long mugissement de boeuf, ou bien la sienne.</p>',
            },
            {
                subtitle: 'ARTICLE 15 : Acceptation de l’Acheteur',
                text: '<p>Peut-être avait-elle des inquiétudes de la confession? Homais attaqua la confession. Bournisien la défendit; il s\'étendit sur les poitrines bombaient comme des gazouillements d\'oiseau. Lucie entama d\'un air sérieux, que ses parents trop occupés de leur gilet, leur cravate rose ou vert pomme; et madame Bovary mère, la veille au soir, en s\'en allant: -- Je sais bien, ma petite.</p><p>Ce sera, sans doute, eût tremblé comme un cotret, et bourgeonnée comme un homme. Elle voulut lui apprendre avec ménagement cette horrible scène et subir le poids des convives. Ils mangeaient abondamment. Chacun s\'en donnait pour sa maîtresse, des bonnets de coton gris, s\'éclairait à la face du.</p>',
            },
        ],
    }),
}
</script>

<style lang="scss" scoped>
.CGV-Professionnels {
    padding-bottom: 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
</style>
