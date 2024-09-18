<template>
    <div class="CGV-Consommateurs">
        <h2 style="text-align: center !important;">Conditions générales de ventes aux consommateurs non professionnels</h2>
        <p style="text-align: center !important;">En vigueur au 1er janvier 2024</p>
        <v-btn style="margin-top: 20px"
               download
            color="light"
            href="/cgv/CGV-consommateurs-non-professionnels.pdf"
            target="_blank"
        >
            <v-icon
                right
                href="/cgv/CGV-entre-professionnels.pdf"
                color="#079e39"
                class="pr-5"
            >
                mdi-download
            </v-icon>
            Télécharger
        </v-btn>
        <v-container>
            <v-card class="my-6" v-for="(article, index) in cgu" :key="index" elevation="8">
                <v-card-subtitle style="font-size: medium;"><strong>{{ article.subtitle }}</strong></v-card-subtitle>
                <v-card-text v-html="article.text" style="text-align: justify"/>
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
        if (this.preprod !== 'https://www.preprod.groupe-mo.fr') {
            document.title = 'Groupe MO - CGV aux Consommateurs'
        } else {
            document.title = 'Preprod Groupe MO - CGV aux Consommateurs'
        }
        // document.title = 'Groupe MO - CGU'
        document.querySelector('meta[name="title"]').setAttribute('content', 'CGV - Conditions Générales de ventes aux consommateurs non professionnels du Groupe MO')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe MO, retrouvez nos conditions générales de ventes aux consommateurs non professionnels au sein des agences CMO/DMO du Groupe MO.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'CGV, Conditions générales de ventes aux consommateurs non professionnels, Groupe MO, Agence CMO, Agence DMO, Groupe-MO, Agence-CMO, Agence-DMO, CMO, DMO, Groupe MO Saint-Egrève 38120, Groupe-MO Saint-Egrève 38120, Agence CMO Saint-Egrève 38120, Agence DMO Chambéry 73000, CMO Saint-Egrève 38120, DMO Chambéry 73000')
        window.scrollTo(0, 0)
    },
    data: () => ({
        preprod: process.env.MIX_APP_URL,
        cgu: [
            {
                subtitle: 'PREAMBULE',
                text: 'Conditions générales de ventes à destination des clients non professionnels dît consommateurs, si vous êtes un client professionnel, nous vous invitons à prendre connaissance des conditions générales des ventes à destination des clients professionnels. <a target="_blank" href="/conditions-generales-ventes-professionnels">Voir les CGV aux professionnels</a>',
            },
            {
                subtitle: 'ARTICLE 1 : Champ d’application',
                text: "Les présentes Conditions Générales de Vente (les « <strong>CGV</strong> ») s'appliquent, sans restriction ni réserve à l'ensemble des ventes conclues par la société GROUPE MO (RCS GRENOBLE 878 304 831) (le « <strong>Fournisseur</strong> ») et ses filiales (le « <strong>Vendeur</strong> ») auprès de consommateurs et d'acheteurs non professionnels (les « <strong>Clients</strong> » ou le « <strong>Client</strong> »), désirant acquérir les produits proposés à la vente par le Vendeur (les « <strong>Produits</strong> »), par achat immédiat ou au moyen de la passation d'une commande.<br>\n" +
                    "Les CGV précisent notamment les conditions d'achat immédiat, de passation de commande, de paiement, et de délivrance des Produits commandés par les Clients.<br>\n" +
                    "Les offres de Produits s'entendent dans la limite des stocks disponibles.<br>\n" +
                    "Les présentes Conditions Générales de Vente s'appliquent à l'exclusion de toutes autres conditions, et notamment celles applicables pour les ventes sur internet ou au moyen d'autres circuits de distribution et de commercialisation.<br>\n" +
                    "Ces Conditions Générales de Vente sont systématiquement communiquées à tout Client préalablement à l'achat immédiat ou à la passation de commande et prévaudront, le cas échéant, sur toute autre version ou tout autre document contradictoire.<br>\n" +
                    "Le Client déclare avoir pris connaissance des présentes Conditions Générales de Ventes et les avoir acceptées avant son achat immédiat ou la passation de sa commande. Ces Conditions Générales de Vente pouvant faire l'objet de modifications ultérieures, la version applicable à l'achat du Client est celle en vigueur à la date de l'achat immédiat ou à la date de la passation de la commande.<br>\n" +
                    "La validation de la commande par le Client vaut acceptation sans restriction ni réserve des présentes Conditions Générales de Vente.<br>\n" +
                    "Ces Conditions Générales de Vente pouvant faire l'objet de modifications ultérieures, la version applicable à l'achat du Client est celle en vigueur au jour de la conclusion du contrat.<br>\n"
            },
            {
                subtitle: 'ARTICLE 2 : Commandes - Achats immédiats',
                text: "Les commandes de Produits et les achats immédiats sont effectués directement en magasin étant précisé que dans l’hypothèse d’une indisponibilité du/des Produit(s), une commande sera générée par le Vendeur en interne.<br>\n" +
                    "La vente ne sera considérée comme définitive qu’après encaissement par le Vendeur de l’intégralité du prix.<br>\n" +
                    "Le Vendeur se réserve le droit d'annuler ou de refuser toute commande d'un Client avec lequel il existerait un litige relatif au paiement d'une commande antérieure.<br>\n" +
                    "En cas d'annulation de la commande par le Client après son acceptation par le Vendeur, pour quelque raison que ce soit hormis le cas de la force majeure, l'acompte versé à la commande, tel que défini à l'article “Conditions de paiement” des présentes CGV sera de plein droit acquis au Vendeur et ne pourra donner lieu à un quelconque remboursement.\n"
            },
            {
                subtitle: 'ARTICLE 3 : Tarifs',
                text: "Les Produits sont fournis aux tarifs en vigueur figurant sur le catalogue tarif du Vendeur, au jour de l'achat immédiat ou de l'enregistrement de la commande par le Vendeur. Les prix sont exprimés en euros, hors taxe (HT) et toutes taxes comprises (TTC). Ces tarifs sont fermes et non révisables pendant leur période de validité, telle qu'indiqué sur le catalogue tarif du Vendeur, celui-ci se réservant le droit, hors cette période de validité, de modifier les prix à tout moment.<br>\n" +
                    "Pour les Produits qui ne sont pas retirés par le Client lui-même, les prix ne comprennent pas les frais de traitement, d'expédition, de transport et de livraison, qui sont facturés en supplément, dans les conditions indiquées sur le catalogue tarif du Vendeur et calculés préalablement à l'achat immédiat ou à la passation de la commande. Le paiement demandé au Client correspond au montant total de la vente, y compris ces frais.<br>\n" +
                    "D'éventuelles commandes spécifiques du Client peuvent être envisagées. Le cas échéant, elles feront l'objet d'un devis préalablement accepté par celui-ci.<br>\n" +
                    "Les devis établis par le Vendeur sont valables pour une durée de trente (30 jours calendaires, à compter de leur date d'établissement.<br>\n" +
                    "La commande sur devis n'est considérée comme acceptée qu'après le versement d'un acompte de trente pour cent (30%) du montant de la commande.<br><br>\n" +
                    "Une facture est établie par le Vendeur et remise au Client lors de l'enlèvement ou de la délivrance des Produits achetés immédiatement ou commandés.<br><br>\n" +
                    "Toute annonce de réduction de prix devra indiquer le prix pratiqué par le Vendeur avant l'application de la réduction de prix, ce prix antérieur étant défini comme le prix le plus bas pratiqué par le Vendeur à l'égard de tous les Clients au cours des trente derniers jours précédant l'application de la réduction de prix.\n"
            },
            {
                subtitle: 'ARTICLE 4 : Conditions de paiement',
                text: "Les Produits proposés par le Vendeur sont délivrés au Client en contrepartie d'un prix.<br>\n" +
                    "Toute somme versée d'avance sur le prix, arrhes ou acompte, est productive d'intérêt au taux légal à l'expiration d'un délai de trois (3) mois à compter du versement et jusqu'à la date de livraison (<a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000032226988'>art. L 214-2 du Code de la consommation</a>).<br><br>\n" +
                    "Le prix est payable comptant, en totalité au jour de l'achat immédiat ou de la passation de la commande par le Client, soit au moyen de cartes bancaires soit par espèces et dans la limite d’un montant de cinq cents euros (500 €).<br>\n" +
                    "Le paiement par carte bancaire est irrévocable, sauf en cas d'utilisation frauduleuse de la carte. Dans ce cas, le Client peut demander l'annulation du paiement et la restitution des sommes correspondantes.<br>\n" +
                    "Un acompte correspondant à trente pour cent (30%) du prix total d'acquisition des Produits commandés est exigé lors de la passation de la commande par le Client.<br><br>\n" +
                    "En cas de retard de paiement et de versement des sommes dues par le Client au-delà des délais ci-dessus fixés, et après la date de paiement figurant sur la facture adressée à celui-ci, des pénalités de retard calculées dans les conditions légales en vigueur, seront acquises automatiquement et de plein droit au Vendeur, sans formalité aucune ni mise en demeure préalable et entraînera l'exigibilité immédiate de l'intégralité des sommes dues par le Client, sans préjudice de toute autre action que le Vendeur serait en droit d'intenter, à ce titre, à l'encontre du Client.<br>\n" +
                    "En outre, le Vendeur se réserve le droit, en cas de non-respect des conditions de paiement figurant ci-dessus, de suspendre ou d'annuler la délivrance des commandes en cours effectuées par le Client.<br>\n" +
                    "Aucun frais supplémentaire, supérieur aux coûts supportés par le Vendeur pour l'utilisation d'un moyen de paiement ne pourra être facturé au Client.<br>\n"
            },
            {
                subtitle: 'ARTICLE 5 : Remise des Produits – Délivrance – Contrôle',
                text: "La délivrance des Produits s'entend du transfert au Client de la possession physique ou du contrôle du/des Produit(s) commandé(s).<br>\n" +
                    "Conformément aux dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044142481'>l'article L. 216-4 du Code de la consommation</a>, la délivrance des Produits s'accompagne de la remise de la notice d'emploi et des instructions d'installation.<br><br>\n" +
                    "Les Produits faisant l'objet d'un achat immédiat peuvent être immédiatement emportés par le Client, à partir du magasin du Vendeur.<br>\n" +
                    "Les Produits faisant l'objet d'une commande peuvent également être délivrés dans l'un des magasins, du Vendeur, dont la liste est remise au Client étant précisé que le Vendeur s’engage à contacter le Client par tous moyens afin de le prévenir de la disponibilité du/des Produits commandés.<br><br>\n" +
                    "Sauf cas particulier ou indisponibilité d'un ou plusieurs Produits, les Produits commandés seront délivrés en une seule fois. Le Vendeur s'engage à faire ses meilleurs efforts pour délivrer les Produits commandés par le Client dans les meilleurs délais.<br>\n" +
                    "Si les Produits commandés n'ont pas été livrés, pour toute autre cause que la force majeure, le Client pourra notifier au Vendeur, dans les conditions prévues à <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044142472'>l'article L. 216-6 du Code de la consommation</a> :<br><ul>\n" +
                    "(i)\tsoit la suspension du paiement de tout ou partie du prix jusqu'à ce que le Vendeur s'exécute, dans les conditions des <a target='_blank' href='https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006070721/LEGISCTA000032009921/'>articles 1219 et 1220 du Code civil</a> <i>(exception d'inexécution)</i><br>\n" +
                    "(ii)\tsoit la résolution de la vente, après avoir mis le Vendeur en demeure de s'exécuter dans un délai supplémentaire raisonnable non respecté par le Vendeur</ul>\n" +
                    "La résolution peut être immédiate si le Vendeur refuse de s'exécuter ou s'il est manifeste qu'il ne pourra pas délivrer le(s) Produit(s) ou si le délai de délivrance annoncé constituait, pour le Client, une condition essentielle de la vente.<br>\n" +
                    "En cas de résolution de la vente, les sommes versées par le Client lui seront alors restituées au plus tard dans les quatorze (14) jours qui suivent la date de dénonciation du contrat, sans préjudice de l'allocation éventuelle de dommages et intérêts au profit du Client.<br>\n" +
                    "En cas de livraison assurée par un transporteur indépendant, celle-ci sera assurée par un transporteur indépendant du Client, à l'adresse mentionnée par le Client lors de la commande ou de l'achat immédiat et à laquelle le transporteur pourra facilement accéder. Le Client reconnaît donc que c'est au transporteur qu'il appartient d'effectuer la livraison et ne dispose d'aucun recours en garantie contre le Vendeur en cas de défaut de livraison des marchandises transportées.<br><br>\n" +
                    "Le Client est tenu de vérifier l'état des Produits délivrés. Il dispose d'un délai de vingt-quatre heures (24h) à compter de la délivrance pour formuler par écrit (par tous moyens en ce compris par tous moyens électroniques) toutes réserves ou réclamations en cas de défaut ou de vice apparent des Produits délivrés <i>(par exemple : colis endommagé, colis déjà ouvert etc.)</i>, comme en cas de défaut de remise de la notice d'emploi ou des instructions d'installation avec tous les justificatifs y afférents (photos illustratives notamment).<br>\n" +
                    "Passé ce délai et à défaut d'avoir respecté ces formalités, les Produits seront réputés exempts de tout vice apparent.<br>\n" +
                    "Il est rappelé que l'absence de réserve formulée par le Client lors de la délivrance du/des Produit(s) n'exonère pas le Vendeur de la garantie de conformité, telle que décrite ci-dessous.\n"
            },
            {
                subtitle: 'ARTICLE 6 : Transfert de propriété - Transfert des risques',
                text:"Le transfert de propriété des Produits du Vendeur, au profit du Client, qu'il s'agisse d'un achat immédiat ou d'une commande, ne sera réalisé qu'après complet paiement du prix par ce dernier, et ce quelle que soit la date de délivrance desdits Produits.<br>\n" +
                    "Sauf lorsque le Client fait appel à un transporteur qu'il a lui-même choisi, indépendant du Vendeur, auquel cas le transfert des risques est effectué au moment de la remise des Produits commandés par le Vendeur au transporteur choisi par le Client, quelle que soit la date du transfert de propriété des Produits, le transfert des risques de perte et de détérioration s'y rapportant, ne sera réalisé qu'au moment où le Client prendra physiquement possession des Produits qui voyagent donc aux risques et périls du Vendeur.\n"
            },
            {
                subtitle: 'ARTICLE 7 : Responsabilité du Vendeur - Garanties',
                text: "Les Produits proposés à la vente sont conformes à la réglementation en vigueur en France et ont des performances compatibles avec des usages non professionnels.<br>\n" +
                    "Le Client bénéficie de plein droit et sans paiement complémentaire, de la garantie légale de conformité et de la garantie légale des vices cachés.<br><br>\n" +
                    "<strong><u>7-1. Garantie légale de conformité</u></strong><br>\n" +
                    "Le Vendeur s'engage à délivrer un bien conforme à la description contractuelle ainsi qu'aux critères énoncés à <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044142571'>l'article L. 217-5 du code de la consommation.</a><br>\n" +
                    "Il répond des défauts de conformité existants au moment de la délivrance des Produits et qui apparaissent dans un délai de deux (2) ans à compter de celle-ci.<br>\n" +
                    "Ce délai de garantie s'applique sans préjudice des dispositions prévues aux <a target='_blank' href='https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006070721/LEGISCTA000006136435/'>articles 2224 et suivants du code civil</a>, la prescription commençant à courir au jour de la connaissance du défaut de conformité par le Client.<br>\n" +
                    "Les défauts de conformité qui apparaissent dans un délai de vingt-quatre (24) mois ou de douze (12) mois s'il s'agit d'un bien d'occasion à compter de la délivrance des Produits, sont, sauf preuve contraire, présumés exister au moment de la délivrance.<br>\n" +
                    "En cas de défaut de conformité, le Client peut exiger la mise en conformité des Produits délivrés par réparation ou leur remplacement ou, à défaut, une réduction du prix ou la résolution de la vente, dans les conditions légales.<br>\n" +
                    "Il peut également suspendre le paiement de tout ou partie du prix ou la remise de l'avantage prévu au contrat jusqu'à ce que le Vendeur ait satisfait aux obligations qui lui incombent au titre de la garantie légale de conformité, dans les conditions des <a target='_blank' href='https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006070721/LEGISCTA000032009921/'>articles 1219 et 1220 du code civil.</a><br>\n" +
                    "Il appartient au Client de solliciter auprès du Vendeur la mise en conformité des Produits, en choisissant entre la réparation et le remplacement. La mise en conformité du bien a lieu dans un délai ne pouvant excéder trente (30) jours suivant la demande du Client.<br><br>\n" +
                    "La réparation ou le remplacement du Produit non conforme inclut, s'il y a lieu, l'enlèvement et la reprise de celui-ci ainsi que l'installation du Produit mis en conformité ou remplacé.<br>\n" +
                    "Tout Produit mis en conformité dans le cadre de la garantie légale de conformité bénéficie d'une extension de cette garantie de six (6) mois.<br>\n" +
                    "En cas de remplacement du Produit non conforme lorsque, malgré le choix du Client, la mise en conformité n'a pas pu être effectuée par le Vendeur, le remplacement fait courir, au profit du Client, un nouveau délai de garantie légale de conformité, à compter de la délivrance du Produit remplacé.\n" +
                    "Si la mise en conformité sollicitée est impossible ou entraîne des coûts disproportionnés dans les conditions prévues à <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044152610'>l'article L. 217-12 du Code de la consommation</a>, le Vendeur peut refuser celle-ci. Si les conditions prévues à <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044152610'>l'article L 217-12 du Code de la consommation</a> ne sont pas remplies, le Client peut, après mise en demeure, poursuivre l'exécution forcée en nature de la solution initialement sollicitée, conformément aux dispositions des <a target='_blank' href='https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006070721/LEGISCTA000032009923/#LEGISCTA000032009923'>articles 1221 et suivants du Code civil.</a><br>\n" +
                    "Le Client peut enfin exiger une réduction de prix ou la résolution de la vente (sauf si le défaut de conformité est mineur) dans les cas prévus à <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044142539'>l'article L. 217-14 du Code de la consommation.</a><br>\n" +
                    "Lorsque le défaut de conformité est si grave qu'il justifie la réduction du prix ou la résolution immédiate de la vente, le Client n'est alors pas tenu de demander au préalable la réparation ou le remplacement du Produit non conforme.<br><br>\n" +
                    "La réduction du prix est proportionnelle à la différence entre la valeur du Produit délivré et la valeur de ce bien en l'absence du défaut de conformité.<br>\n" +
                    "En cas de résolution de la vente, le Client est remboursé du prix payé contre restitution du/des Produit(s) non conforme(s) au Vendeur, aux frais de ce dernier.<br>\n" +
                    "Le remboursement est effectué dès réception du/des Produit(s) non conforme(s) ou de la preuve de son/leur renvoi par le Client et au plus tard dans les quatorze (14) jours suivants, avec le même moyen de paiement que celui utilisé par le Client lors du paiement, sauf accord exprès de ce dernier et en tout état de cause sans frais supplémentaire.<br><br>\n" +
                    "<strong><u>7-2. Garantie légale contre les vices cachés</u></strong><br>\n" +
                    "Le Vendeur répond des vices cachés dans le cadre de la garantie légale contre les vices cachés provenant d'un défaut de matière, de conception ou de fabrication affectant les Produits délivrés et les rendant impropres à l'utilisation.<br>\n" +
                    "Le Client peut décider de mettre en œuvre la garantie contre les défauts cachés des Produits en application des dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000006441924'>l'article 1641 du Code civil</a> ; dans ce cas, le Client peut choisir entre la résolution de la vente ou une réduction du prix de vente conformément aux dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000030254091'>l'article 1644 dudit Code civil.</a><br><br>\n" +
                    "<strong><u>7-3. Exclusion de garanties</u></strong><br>\n" +
                    "La responsabilité du Vendeur ne saurait être engagée dans les cas suivants : <ul>\n" +
                    "(i)\tEn cas de non-respect de la législation du pays dans lequel les Produits sont délivrés, qu'il appartient au Client de vérifier avant passation de sa commande,<br>\n" +
                    "(ii)\tEn cas de mauvaise utilisation, en cas d'utilisation à des fins professionnelles, de négligence ou de défaut d'entretien de la part du Client, comme en cas d'usure normale du Produit, d'accident ou de cas de force majeure.</ul>\n" +
                    "<strong>Encadré inséré aux présentes CGV et ce, en application des dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000045987267'>l'article D 211-2 du Code de la consommation</a> concernant les garanties légales de conformité et des vices cachés :</strong><br><br>\n" +
                    "<div style=' border-width: 1pt; border-color:lightgrey; border-style: solid; padding: 1%; text-align: justify' ><i>Le consommateur dispose d'un délai de deux (2) ans à compter de la délivrance du bien pour obtenir la mise en œuvre de la garantie légale de conformité en cas d'apparition d'un défaut de conformité. Durant ce délai, le consommateur n'est tenu d'établir que l'existence du défaut de conformité et non la date d'apparition de celui-ci. Lorsque le contrat de vente du bien prévoit la fourniture d'un contenu numérique ou d'un service numérique de manière continue pendant une durée supérieure à deux ans, la garantie légale est applicable à ce contenu numérique ou ce service numérique tout au long de la période de fourniture prévue. Durant ce délai, le consommateur n'est tenu d'établir que l'existence du défaut de conformité affectant le contenu numérique ou le service numérique et non la date d'apparition de celui-ci. La garantie légale de conformité emporte obligation pour le professionnel, le cas échéant, de fournir toutes les mises à jour nécessaires au maintien de la conformité du bien. La garantie légale de conformité donne au consommateur droit à la réparation ou au remplacement du bien dans un délai de trente jours suivant sa demande, sans frais et sans inconvénient majeur pour lui. Si le bien est réparé dans le cadre de la garantie légale de conformité, le consommateur bénéficie d'une extension de six mois de la garantie initiale. Si le consommateur demande la réparation du bien, mais que le vendeur impose le remplacement, la garantie légale de conformité est renouvelée pour une période de deux ans à compter de la date de remplacement du bien. Le consommateur peut obtenir une réduction du prix d'achat en conservant le bien ou mettre fin au contrat en se faisant rembourser intégralement contre restitution du bien, si : 1° Le professionnel refuse de réparer ou de remplacer le bien ; 2° La réparation ou le remplacement du bien intervient après un délai de trente jours ; 3° La réparation ou le remplacement du bien occasionne un inconvénient majeur pour le consommateur, notamment lorsque le consommateur supporte définitivement les frais de reprise ou d'enlèvement du bien non conforme, ou s'il supporte les frais d'installation du bien réparé ou de remplacement ; 4° La non-conformité du bien persiste en dépit de la tentative de mise en conformité du vendeur restée infructueuse. Le consommateur a également droit à une réduction du prix du bien ou à la résolution du contrat lorsque le défaut de conformité est si grave qu'il justifie que la réduction du prix ou la résolution du contrat soit immédiate. Le consommateur n'est alors pas tenu de demander la réparation ou le remplacement du bien au préalable. Le consommateur n'a pas droit à la résolution de la vente si le défaut de conformité est mineur. Toute période d'immobilisation du bien en vue de sa réparation ou de son remplacement suspend la garantie qui restait à courir jusqu'à la délivrance du bien remis en état. Les droits mentionnés ci-dessus résultent de l'application des <a target='_blank' href='https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006069565/LEGISCTA000032221261/'>articles L. 217-1 à L. 217-32 du Code de la consommation</a>. Le vendeur qui fait obstacle de mauvaise foi à la mise en œuvre de la garantie légale de conformité encourt une amende civile d'un montant maximal de 300 000 euros, qui peut être porté jusqu'à 10 % du chiffre d'affaires moyen annuel (<a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044142730'>article L. 241-5 du Code de la consommation</a>). Le consommateur bénéficie également de la garantie légale des vices cachés en application des <a target='_blank' href='https://www.legifrance.gouv.fr/codes/id/LEGISCTA000006165624/'>articles 1641 à 1649 du Code civil</a>, pendant une durée de deux ans à compter de la découverte du défaut. Cette garantie donne droit à une réduction de prix si le bien est conservé ou à un remboursement intégral contre restitution du bien.</i></div>\n"
            },
            {
                subtitle: 'ARTICLE 8 : Imprévision',
                text: "Les présentes Conditions Générales de Vente excluent expressément le régime légal de l'imprévision prévu à <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000032041302'>l'article 1195 du Code civil</a> pour toutes les opérations de Vente de Produits du Vendeur au Client. Le Vendeur et le Client renoncent donc chacun à se prévaloir des dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000032041302'>l'article 1195 du Code civil</a> et du régime de l'imprévision qui y est prévu, s'engageant à assumer leurs obligations respectives, même si l'équilibre contractuel se trouve bouleversé par des circonstances qui étaient imprévisibles lors de la conclusion de la vente, quand bien même leur exécution s'avèrerait excessivement onéreuse et à en supporter toutes les conséquences économiques et financières.<br>\n" +
                    "Cependant, si le changement de circonstances imprévisibles lors de la conclusion du contrat était définitif ou perdurait au-delà de trente (30) jours calendaires les présentes seraient purement et simplement résolues selon les modalités définies à l'article 13.1 ci-après.\n"
            },
            {
                subtitle: 'ARTICLE 9 : Exécution forcée en nature',
                text: "En cas de manquement de l'une ou l'autre des Parties à ses obligations, la Partie victime de la défaillance dispose du droit de requérir l'exécution forcée en nature des obligations découlant des présentes. Par dérogation aux dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000036829851'>l'article 1221 du Code civil</a>, le créancier de l'obligation pourra poursuivre cette exécution forcée après une simple mise en demeure, adressée au débiteur de l'obligation par lettre recommandée avec demande d’avis de réception demeurée infructueuse, quelles qu'en soient les circonstances et quand bien même il existerait une disproportion manifeste entre son coût pour le débiteur, de bonne foi, et son intérêt pour le créancier sous réserve des dispositions d'ordre public de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044152610'>l’article L. 217-12 du Code de la consommation</a>.<br>\n" +
                    "La Partie victime de la défaillance pourra, en cas d'inexécution de l'une quelconque des obligations incombant à l'autre Partie, demander la résolution du contrat selon les modalités définies à l'article 13.\n"
            },
            {
                subtitle: 'ARTICLE 10 : Exception d\'inexécution',
                text: "Il est rappelé qu'en application des dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000032041509'>l'article 1219 du Code civil</a>, chaque Partie pourra refuser d'exécuter son obligation, alors même que celle-ci est exigible, si l'autre Partie n'exécute pas la sienne et si cette inexécution est suffisamment grave, c'est-à-dire, susceptible de remettre en cause la poursuite du contrat ou de bouleverser fondamentalement son équilibre économique. La suspension d'exécution prendra effet immédiatement, à réception par la partie défaillante, de la notification de manquement qui lui aura été adressée à cet effet par la partie victime de la défaillance indiquant l'intention de faire application de l'exception d'inexécution et ce, tant que la partie défaillante n'aura pas remédié au manquement constaté, signifiée par lettre recommandée avec demande d'avis de réception ou sur tout autre support durable écrit permettant de ménager une preuve de l'envoi.<br><br>\n" +
                    "Cette exception d'inexécution pourra également être utilisée à titre préventif, conformément aux dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000032041503'>l'article 1220 du Code civil</a>, s'il est manifeste que l'une des parties n'exécutera pas à l'échéance les obligations qui lui incombent et que les conséquences de cette inexécution sont suffisamment graves pour la partie victime de la défaillance.<br>\n" +
                    "Cette faculté est utilisée aux risques et périls de la partie qui en prend l'initiative.<br>\n" +
                    "La suspension d'exécution prendra effet immédiatement, à réception par la partie présumée défaillante de la notification de l'intention de faire application de l'exception d'inexécution préventive jusqu'à ce que la partie présumée défaillante exécute l'obligation pour laquelle un manquement à venir est manifeste, signifiée par lettre recommandée avec demande d'avis de réception ou sur tout autre support durable écrit permettant de ménager une preuve de l'envoi.<br>\n" +
                    "Cependant, si l'empêchement était définitif ou perdurait au-delà de trente (30) jours calendaires, le contrat serait purement et simplement résolu selon les modalités définies à l'article 13.\n"
            },
            {
                subtitle: 'ARTICLE 11 : Force majeure',
                text: "Les Parties ne pourront être tenues pour responsables si la non-exécution ou le retard dans l'exécution de l'une quelconque de leurs obligations, telles que décrites dans les présentes découle d'un cas de force majeure, au sens de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000032041431'>l'article 1218 du Code civil</a> ou d'aléas sanitaires ou climatiques exceptionnels indépendants de la volonté des Parties.<br><br>\n" +
                    "La Partie constatant l'événement devra sans délai informer l'autre Partie de son impossibilité à exécuter sa prestation et s'en justifier auprès de celle-ci. La suspension des obligations ne pourra en aucun cas être une cause de responsabilité pour non-exécution de l'obligation en cause, ni induire le versement de dommages et intérêts ou pénalités de retard.<br><br>\n" +
                    "L'exécution de l'obligation est suspendue pendant toute la durée de la force majeure si elle est temporaire. Par conséquent, dès la disparition de la cause de la suspension de leurs obligations réciproques, les parties feront tous leurs efforts pour reprendre le plus rapidement possible l'exécution normale de leurs obligations contractuelles. A cet effet, la partie empêchée avertira l'autre de la reprise de son obligation par lettre recommandée avec demande d'avis de réception. Si l'empêchement est définitif, le contrat serait purement et simplement résolu selon les modalités définies à l'article 13.<br><br>\n"
            },
            {
                subtitle: 'ARTICLE 12 : Résolution du contrat',
                text: "<strong><u>13.1 – Résolution pour imprévision</u></strong><br>\n" +
                    "La résolution pour l'impossibilité de l'exécution d'une obligation devenue excessivement onéreuse ne pourra, nonobstant la clause « Résolution pour manquement d'une partie à ses obligations » figurant ci-après, intervenir que trente (30) jours calendaires après la réception d'une mise en demeure déclarant l’intention d’appliquer la présente clause, notifiée par lettre recommandée avec demande d'avis de réception.<br><br>\n" +
                    "<strong><u>13.2 – Résolution pour manquement d’une partie à ses obligations</u></strong><br>\n" +
                    "En cas de non-respect par l'une ou l'autre des parties des obligations résultant des présentes CGV <i>(ex : non-paiement à l’échéance des Produits commandés par le Client)</i> le contrat pourra être résolu au gré de la partie lésée.<br>\n" +
                    "Il est expressément entendu que cette résolution pour manquement d'une partie à ses obligations aura lieu de plein droit trente (30) jours calendaires après la réception d'une mise en demeure de s'exécuter, restée, en tout ou partie, sans effet. La mise en demeure pourra être notifiée par lettre recommandée avec demande d'avis de réception. Cette mise en demeure devra mentionner l'intention d'appliquer la présente clause.<br><br>\n" +
                    "<strong><u>13.3 – Résolution pour inexécution d’une obligation suffisamment grave</u></strong><br>\n" +
                    "La Partie victime de la défaillance pourra, nonobstant la clause « Résolution pour manquement d'une partie à ses obligations » figurant ci-après, en cas d'inexécution suffisamment grave de l'une quelconque des obligations incombant à l'autre partie, notifier par lettre recommandée avec demande d’avis de réception à la partie Défaillante, la résolution fautive des présentes, trente (30) jours calendaires après la réception d'une mise en demeure de s'exécuter restée infructueuse, et ce en application des dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000032041482'>l'article 1224 du Code civil</a>.<br><br>\n" +
                    "<strong><u>13.4 – Résolution pour force majeure</u></strong><br>\n" +
                    "La résolution de plein droit pour force majeure, ne pourra, nonobstant la clause « Résolution pour manquement d'une partie à ses obligations » figurant ci-après, avoir lieu que soixante (60) jours calendaires après la réception d'une mise en demeure notifiée par lettre recommandée avec demande d'avis de réception.\n"
            },
            {
                subtitle: 'ARTICLE 13 : Modalités de résiliation du contrat',
                text: "Il est rappelé que, conformément aux dispositions légales, la résiliation du contrat par voie électronique est possible lorsque le contrat a été conclu par voie électronique ou, lorsqu'au jour de la résiliation, le Vendeur offre au(x) Client(s) la possibilité de conclure des contrats par voie électronique."
            },
            {
                subtitle: 'ARTICLE 14 : Droit applicable – Compétence territoriale en cas de litiges',
                text: "<strong>15.1</strong> - Les présentes CGV et les opérations qui en découlent sont régies par le droit français.<br><br>\n" +
                    "<strong>15.2</strong> - TOUS LES LITIGES AUXQUELS LES OPERATIONS D'ACHAT ET DE VENTE CONCLUES EN APPLICATION DES PRESENTES CGV POURRAIENT DONNER LIEU, CONCERNANT TANT LEUR VALIDITE, LEUR INTERPRETATION, LEUR EXECUTION, LEUR RESILIATION, LEURS CONSEQUENCES ET LEURS SUITES ET QUI N'AURAIENT PAS PU ETRE RESOLUS A L'AMIABLE ENTRE LE VENDEUR ET LE CLIENT, SERONT SOUMIS AUX TRIBUNAUX COMPETENTS DANS LES CONDITIONS DE DROIT COMMUN.<br><br>\n" +
                    "Si le litige doit être porté devant les tribunaux, il est rappelé qu'en application de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000020625546'>l'article L. 141-5 du Code de la consommation</a> : <i>« le consommateur peut saisir à son choix, outre l'une des juridictions territorialement compétentes en vertu du code de la procédure civile, la juridiction du lieu où il demeurait au moment de la conclusion du contrat ou de la survenance du fait dommageable »</i>. Il est également rappelé que, conformément à l'article 14 du Règlement (UE) n°524/2013, la Commission Européenne a mis en place une plateforme de Règlement en Ligne des Litiges, facilitant le règlement indépendant par voie extrajudiciaire des litiges en ligne entre consommateurs et professionnels de l'Union européenne\n"
            },
            {
                subtitle: 'ARTICLE 15 : Information précontractuelle - Acceptation du Client',
                text: "Le Client reconnaît avoir été informé par le Vendeur de manière lisible et compréhensible, au moyen de la mise à disposition des présentes Conditions Générales de Vente, préalablement à son achat immédiat ou à la passation de la commande et conformément aux dispositions de <a target='_blank' href='https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000044142438'>l'article L. 111-1 du Code de la consommation</a> :<ul>\n" +
                    "<li>sur les caractéristiques essentielles des Produits et notamment les spécifications, illustrations et indications de dimensions ou de capacité lui permettant d'acquérir les Produits en toute connaissance de cause, notamment en ce qui concerne leurs conditions d'utilisation. Les photographies et graphismes présentés ne sont pas contractuels et ne sauraient engager la responsabilité du Vendeur. Le Client est tenu de se reporter au descriptif de chaque Produit afin d'en connaître les propriétés et les particularités essentielles ;</li>\n" +
                    "<li>sur le prix des Produits ou, en l'absence de paiement d'un prix, sur tout avantage procuré au lieu ou en complément de celui-ci et sur la nature de cet avantage;</li>\n" +
                    "<li>sur l'identité du Vendeur et l'ensemble de ses coordonnées ;</li>\n" +
                    "<li>sur l'existence et les modalités de mise en œuvre des garanties (garantie légale de conformité, garantie des vices cachés, éventuelles garanties commerciales) et le cas échéant, sur le service après-vente ;</li>\n" +
                    "<li>sur les moyens de paiement acceptés.</li></ul>\n" +
                    "Le fait pour le Client, d'effectuer un achat immédiat ou de commander un/des Produit(s) emporte adhésion et acceptation pleine et entière des présentes Conditions Générales de Vente et obligation au paiement intégral du/des Produit(s) commandé(s), ce qui est expressément reconnu par le Client, qui renonce, notamment, à se prévaloir de tout document contradictoire, qui serait inopposable au Vendeur.\n"
            },
        ]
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
