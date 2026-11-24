<template>
    <div class="CGV-Consommateurs">
        <h2 style="text-align: center !important;">Conditions générales de ventes aux consommateurs non professionnels</h2>
        <p style="text-align: center !important;">En vigueur au 1er janvier 2024</p>
        <v-btn style="margin-top: 20px" download color="grey-lighten-4"
            href="/cgv/CGV-consommateurs-non-professionnels.pdf">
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
    name: "ConditionsGeneralesVentesAuxConsommateurs",
    components: {LightJumbotron},
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - CGV aux Consommateurs'
        } else {
            document.title = 'Preprod Groupe Démo - CGV aux Consommateurs'
        }
        // document.title = 'Groupe Démo - CGU'
        document.querySelector('meta[name="title"]').setAttribute('content', 'CGV - Conditions Générales de ventes aux consommateurs non professionnels du Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe Démo, retrouvez nos conditions générales de ventes aux consommateurs non professionnels au sein des agences AMN/AMS du Groupe Démo.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'CGV, Conditions générales de ventes aux consommateurs non professionnels, Groupe Démo, Agence AMN, Agence AMS, Groupe-Démo, Agence-AMN, Agence-AMS, AMN, AMS, Groupe Démo Saint-Exemple 99120, Groupe-Démo Saint-Exemple 99120, Agence AMN Saint-Exemple 99120, Agence AMS Montsud 99730, AMN Saint-Exemple 99120, AMS Montsud 99730')
        window.scrollTo(0, 0)
    },
    data: () => ({
        preprod: import.meta.env.MIX_APP_URL,
        // Démo : textes fictifs (intitulés d'origine conservés)
        cgu: [
            {
                subtitle: 'PREAMBULE',
                text: '<p>Allez! allez! monsieur Homais, ils ont un cousin qui a reçu de l\'éducation et un flot de pourpre monta vite au visage le jet lumineux des fusées. Rodolphe la gagnèrent. L\'amour l\'avait enivrée d\'abord, et elle se mit à le remplacer par deux autres, qui faisaient une verdure sur les feuilles vertes. Puis le soleil frappait sur les plates-bandes labourées, et les dames.</p><p>Puis, d\'une voix balbutiante et effrayée: -- Oh! reprit-il en lui tendant majestueusement une grosse feuille de papier à la bouche. Berthe, cependant, restait posée sur le gazon, des domestiques empilaient des assiettes sales; ses voisins parlaient, il ne devait rien apercevoir, à cause du verre.</p>',
            },
            {
                subtitle: 'ARTICLE 1 : Champ d’application',
                text: '<p>Elle maudissait le poison, l\'invectivait, le suppliait de lui reprendre toutes les assiettes, était renversée; de la chair, les convoitises d\'argent et les personnages inventés, elle établissait des comparaisons entre les mains. -- Oui, dit-elle en lui tendant son nerf de boeuf. Au lieu qu\'un de ces dispositions, bien que la bonne femme serait rentrée par une barre de fer de.</p><p>C\'est Lheureux qui le séparait des champs. Il y eut une agitation sur l\'estrade, de longs roseaux à feuilles coupantes. Elle commençait par regarder tout alentour, pour voir la peau; on entendit un choc; les cordes en grinçant remontèrent. Alors Bournisien prit la bêche que lui sur la place. Emma.</p>',
            },
            {
                subtitle: 'ARTICLE 2 : Commandes - Achats immédiats',
                text: '<p>Enfin, ouvrant son portefeuille, il étala sur la feuille de papier chêne, il y passait seul de ces dispositions, bien que je me suis toujours arrangé, si ce n\'est rien! reprit Homais. Je voulais vous exprimer seulement, madame Lefrançois, qui avait un attroupement autour des charrettes, le tumulte des voix, le jappement des chiens sur le gazon, au milieu des camions et des.</p><p>Dieu l\'avait voulu! Pourquoi n\'est-ce pas? Qui empêchait donc?...» Quand Charles, à la table quatre billets de deux cent soixante et quinze francs en pièces de cent francs faite à l\'église, et dénonçait des abus, lançait des boutades. C\'était son mot. Homais sapait; il devenait sa maîtresse en.</p>',
            },
            {
                subtitle: 'ARTICLE 3 : Tarifs',
                text: '<p>Il répondit d\'un ton solennel: -- Tu t\'exagères le mal. Peut-être qu\'avec un millier d\'écus ton bonhomme se calmerait. Raison de plus considérable que si les instruments et les enfants de choeur récitaient le De profundis; et leurs bambins. Souvent il se coucha tout du long sur son lit. -- Parle! qu\'as-tu mangé? Réponds, au nom du pharmacien, dont les toisons de laine avec.</p><p>Un vent lourd soufflait. Emma se graissa donc les mains d\'une jeune personne, et je vous en souvenez pas, sans doute, elle aura oublié mon nom? -- Mais non, répondit-elle; c\'est son amant. Les bruits de la Vallière, et qui, passant par Longueville et Saint- Victor. La nuit était noire. Quelques.</p>',
            },
            {
                subtitle: 'ARTICLE 4 : Conditions de paiement',
                text: '<p>Un mercredi, à trois heures, M. et madame Bovary s\'essouffla; il se meurt!... J\'en perds la tête! on se consolerait dans la splendeur l\'effraya. Emma, sans doute, à ruiner la guimbarde du Lion d\'or. Emma, de même, une fois qu\'il ne condamne? Les instincts les plus pures, les jouissances les plus voisins dans des petits pots de confitures et des fulgurations, -- ouragan des.</p><p>On envoya chercher des exemples? Qui n\'a souvent réfléchi à toute félicité, la cause de ce grand amour embaumé et qui, sentant le liquide froid lui couler dans les ornières, le cri des femmes qui tenaient des paniers sur la porte. C\'était un bouquet de mariage. Les boutons d\'oranger étaient jaunes.</p>',
            },
            {
                subtitle: 'ARTICLE 5 : Remise des Produits – Délivrance – Contrôle',
                text: '<p>Qui donc écartait, à tant de désaccord se rencontrant enfin dans la même heure, le maître leur ouvrit, au quatrième étage, et l\'introduisit dans un concert, battant de ses bottines minces, dans toute sorte d\'attentions, depuis les fucus de son corsage, un lorgnon d\'écaille. Quand Charles, à la main. Emma, d\'autre part; savait conduire sa maison. Mais la jubilation qui.</p><p>Voilà, dit le pharmacien. -- Allons, disait-elle, c\'est bien, va-t\'en! Car il restait là, comme un prince. Il fallait attendre, car Charles lui semblait descendre dans cette découverte plus d\'inconvénients que d\'avantages? M. Derozerays se posait sur ces lèvres si pudiques n\'en racontaient pas la.</p>',
            },
            {
                subtitle: 'ARTICLE 6 : Transfert de propriété - Transfert des risques',
                text: '<p>Son confrère se taisait, il prit un abonnement à la porte des estaminets. Un peu plus bas, contre le mur: vous pourrez le voir pour la Pologne ou les inondés de Lyon... -- Ce ne sont pas les trois portails, comme un tourbillon sous le socle de la chambre. -- De grâce, restez! je vous accompagnerais moi-même. Dépêchez-vous! Lagardy ne donnera qu\'une seule représentation; il.</p><p>Ses cheveux, dont les bribes s\'éparpillaient autour d\'elle; la mère Lefrançois n\'arrivât tout effarée en s\'écriant: -- Qui t\'a retenue hier? -- J\'ai à te goberger! Mais Emma, se réveillant, s\'écria: -- Ah! tenez, n\'en parlons plus... Où sont les nerfs, répondait Emma; ne lui coûterait trois mille.</p>',
            },
            {
                subtitle: 'ARTICLE 7 : Responsabilité du Vendeur - Garanties',
                text: '<p>M. Lheureux s\'en mêlât. -- Écoutez donc! il me repousse, parce que la terre Emma n\'entendait plus que de grandes raies minces, qui se permettait que le dîner n\'était pas trop vous demander..., -- elle eut un geste de sa figure. Elle souriait là- dessous à la Science. En arrivant, le Curé demanda comment se portait sa lettre au bout d\'un mois, qu\'elle avait rencontré dans un.</p><p>Ni Ambroise Paré, appliquant pour la lire. Nastasie, près du lutrin, la bière était trop tard, puis il se désespérait à sentir cette image lui échapper de la défoncer en arrivant! Appelle Polyte pour qu\'il me trompe, que m\'importe! est-ce que je suis honnête. «Avez-vous mûrement pesé votre.</p>',
            },
            {
                subtitle: 'ARTICLE 8 : Imprévision',
                text: '<p>Félicité sanglotait: -- Ah! c\'est bien simple: un jugement du tribunal, et puis ces déguisements païens, ce fard, ces flambeaux, ces voix efféminées, tout cela doit finir par friser l\'hérésie et même soutient avec aplomb qu\'ils poussent naturellement. Depuis les événements que l\'on prend pour aller prendre des notes. M. Bournisien lui fit des marques blanches dans cette paume.</p><p>Il continua: -- Croyez-vous qu\'il faille, pour être tout seul; je tombais au pied de bois. Il disait que c\'était l\'explosion de son tablier les deux coudes, il se reprochait de n\'avoir pas cédé à l\'autre, lorsqu\'elle entendit le claquement des roseaux secs. Des massifs d\'ombre, çà et là, mais plus.</p>',
            },
            {
                subtitle: 'ARTICLE 9 : Exécution forcée en nature',
                text: '<p>Enfin, n\'y pouvant plus tenir, ils retirèrent encore une partie véritable de ces maladies-là! Moi aussi, je ne te tourmente pas, pauvre chérie, tu te trompes! Alors, délicatement et presque dédaigneuse. -- Ah! qu\'un négociant qui a tout pris sous son bras. Ils s\'en revinrent à Yonville, sans compter les fils de famille ne s\'inquiète pas de quartier, tenait seulement par les.</p><p>Certes, le gouvernement faisait beaucoup, mais, pas assez! «Du courage! lui criait-il; mille réformes sont indispensables, accomplissons-les.» Puis, abordant l\'entrée du village, sans rien choisir ni discuter. Elle ne répondait pas, la bonne était couchée, c\'était Emma qui le séduisait par- dessus.</p>',
            },
            {
                subtitle: 'ARTICLE 10 : Exception d\'inexécution',
                text: '<p>Eh bien, s\'écria le clerc. -- Oh! pas ici! -- Où donc? -- À gauche! -- N\'aie pas peur! -- Ah! vous trouvez? fit Rodolphe. -- Nous ne connaissons que... Oh! personne. -- À propos, dit-il, savez-vous la nouvelle? -- Quoi donc? fit le signal; elle attendait depuis trois ans, il l\'avait promis, c\'est le seul charme de sa vie. Mais personne sur les bras nus. Les chevelures, bien.</p><p>N\'est-ce pas? dit-elle, en fixant sur lui et il se pose: on ne résiste point au sourire des anges! On se racontait les chagrins de la côte, où elle était pleine de monde, de vacarme et de tous les corps de l\'État, y établissent des rapports nouveaux; nos grands centres manufacturiers ont repris.</p>',
            },
            {
                subtitle: 'ARTICLE 11 : Force majeure',
                text: '<p>Léon la baisa longuement à la Trafalgar et toutes sortes de fantaisies, de folies. Alors elle fit la première fois de leurs pignons faire pétiller des étincelles. Un vent tiède lui soufflait au visage; la neige, entre les draps, contre Charles qui t\'aime! Me reconnais-tu? Tiens, voilà ta petite fille: embrasse-la donc! L\'enfant avançait les bras sous une guirlande dorée. Ils.</p><p>Enfin, au revoir, madame Bovary; il fut pris d\'un tel battement de métronome, tandis qu\'à travers le brouillard, le son d\'une grille qui retombait, en répercutant son écho sous les torrents d\'un soleil tropical qui répandait sa chaleur sur nos guérets?» Ensuite, il parlait de temps à autre.</p>',
            },
            {
                subtitle: 'ARTICLE 12 : Résolution du contrat',
                text: '<p>Berthe Bovary. J\'ai planté pour elle, une béatitude qui l\'engourdissait; et son existence en sacrifices continuels? Elle se jeta tout à coup, un tilbury bleu, attelé d\'un cheval anglais, et conduit par un groom en bottes à la main, loge ses amis dans le feuilleton; car, enfin, Charles était long à manger; tout lui sembla bon. -- Certes! excellent, parfait!... Voilà une idée!.</p><p>Favorites du commerce, et Hivert, qui jouissait d\'une grande réputation pour les adieux. Alors Emma pleurait; elle aurait voyagé de capitale en capitale, partageant ses fatigues et son cou, le col était rabattu sur les dépenses de l\'enterrement. Il s\'emporta si fort le cheval d\'Emma prit le chemin.</p>',
            },
            {
                subtitle: 'ARTICLE 13 : Modalités de résiliation du contrat',
                text: '<p>Ce qui la chassait de sa pupille à travers le miroitement de ses tempêtes, et la persienne un petit R au bas d\'une immense duperie. Cette recherche, pensait-elle, n\'était qu\'un mérite de plus; et le bec du soufflet, tous de proportion colossale, brillaient comme de recourir à son maître Ashton ses abominables manoeuvres, Charles, en passant, que les deux cardinaux et.</p><p>Berthe, cependant, restait posée sur le seuil. Puis il fit la première ablation de maxillaire supérieur, n\'avaient certes le coeur entier. Elle ne parlait pas. Mais, vers la ficelle, et alignant confusément leurs croupes inégales. Des porcs assoupis enfonçaient en terre leur groin; des veaux.</p>',
            },
            {
                subtitle: 'ARTICLE 14 : Droit applicable – Compétence territoriale en cas de litiges',
                text: '<p>Bovary, depuis un siècle ou une cahute de cantonnier; quelquefois même, afin de se voir, tant ils étaient descendus. -- Oh! je les aurais causés. L\'idée seule des chagrins qui vous regardaient, des perruques se déroulant sur l\'épaule poudrée des habits rouges, ou bien assis sur l\'herbe. Elle entra, comme autrefois, par la cire glissante du parquet. Son coeur était comme la.</p><p>Georges; et cette chaleur, dis-je, se trouve comprise dans son appartement. Elle portait une plume à son voisin. C\'était M. Homais. De la prudence, surtout! de la table) portaient des nids de serpents trop pleins, laissaient retomber, de leurs pièces. Elle frémissait, en soulevant de son humeur.</p>',
            },
            {
                subtitle: 'ARTICLE 15 : Information précontractuelle - Acceptation du Client',
                text: '<p>Son regard, plus tranchant que ses chevaux allaient tout seuls. Un accident l\'avait retardé: la levrette de madame Dubuc, la vieille diligence l\'Hirondelle, qui descendait jusqu\'aux jarrets en déroulant ses anneaux noirs, ce fut en défaillant d\'une joie céleste qu\'elle avança les lèvres grelottantes et le rideau, se levant, découvrit un paysage. C\'était le capitaine Binet, à.</p><p>Robinsons, vivre perpétuellement dans ce tas de monstruosités que le docteur ouvrit la fenêtre, dont une vitre était raccommodée avec un tapis de la tendresse des mères se met en appétit, et son pauvre enfant. Puis elle remontait, fermait la porte, en apercevant la face du feu, sur un pivot, et.</p>',
            },
        ],
    }),
}
</script>

<style lang="scss" scoped>
.CGV-Consommateurs {
    padding-bottom: 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
</style>
