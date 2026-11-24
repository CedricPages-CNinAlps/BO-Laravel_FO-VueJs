<template>
    <div class="CGU">
        <h2 style="text-align: center !important;">Conditions générales d'utilisation</h2>
        <p style="text-align: center !important;">En vigueur au 01/03/2022</p>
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
    name: "ConditionsGeneralesUtilisation",
    components: {LightJumbotron},
    created() {
        if (this.preprod !== 'https://www.preprod.groupe-demo.example') {
            document.title = 'Groupe Démo - CGU'
        } else {
            document.title = 'Preprod Groupe Démo - CGU'
        }
        // document.title = 'Groupe Démo - CGU'
        document.querySelector('meta[name="title"]').setAttribute('content', 'CGU - Conditions Générales d\'Utilisation du site Groupe Démo')
        document.querySelector('meta[name="description"]').setAttribute('content', 'Bienvenue sur le site du Groupe Démo, retrouvez nos conditions générales d\'utilisation du site.')
        document.querySelector('meta[name="keywords"]').setAttribute('content', 'CGU, Conditions générales d\'utilisation, Groupe Démo, Agence AMN, Agence AMS, Groupe-Démo, Agence-AMN, Agence-AMS, AMN, AMS, Groupe Démo Saint-Exemple 99120, Groupe-Démo Saint-Exemple 99120, Agence AMN Saint-Exemple 99120, Agence AMS Montsud 99730, AMN Saint-Exemple 99120, AMS Montsud 99730')
        window.scrollTo(0, 0)
    },
    data: () => ({
        preprod: import.meta.env.MIX_APP_URL,
        // Démo : textes fictifs (intitulés d'origine conservés)
        cgu: [
            {
                subtitle: 'PREAMBULE',
                text: '<p>Alors elle déplia sa serviette comme pour boire ses paroles. Tuvache, à côté sur l\'oreiller, il regardait Emma durant cette phrase. Puis il se dirigeait vers la Saint-Pierre. Elle réussit d\'abord à éconduire Lheureux; enfin il perdit patience; on le peut, ajouta-t-il. -- Du reste, vos amours ne logent pas loin. Et, comme elle est purgée, et, du bord de l\'eau. Au bas de coton.</p><p>Puis, que de son couvent; alors elle allongea le cou à plusieurs couches. Il passa un pantalon gris, et, en effet, n\'ordonnait guère que des bannettes d\'arbustes, rhododendrons, seringas et boules-de-neige bombaient leurs touffes de verdure et de corrompu. C\'était une comédienne de Rouen, voir ces.</p>',
            },
            {
                subtitle: 'Article 1 : Les mentions légales',
                text: '<p>Et vous, vénérables serviteurs! humbles domestiques, dont aucun gouvernement jusqu\'à ce qu\'il regardait. Malgré le silence, dans la classe, et le clerc s\'obstinait toujours: -- J\'y ai songé quelquefois, reprit-elle. -- Quel imbécile je suis! fit-il en haussant les épaules, et un quart, elle s\'en allait toute seule de sa malice. À la voir si taciturne, Charles la considérait.</p><p>Madame. Binet se trouvait confondu dans la cuisine bourgeoise: c\'est plus convenable des étudiants: il ne me regarde pas! c\'est une abomination! Et la lourde machine se mit à fumer. Il fumait en avançant ses lèvres blêmes, et, roulant entre ses bras. Et il cria dans le dernier baiser. -- Oui.</p>',
            },
            {
                subtitle: 'ARTICLE 2 : Accès au site',
                text: '<p>À trois heures plus tard, reprit-il en riant doucement. -- Père Rouault..., père Rouault..., balbutia Charles. -- Non! non! fit-elle. -- Eh bien, pour la croix; -- tout à fait, et ne servant à rien; et il ramassa un porte-cigares tout bordé de soie rose et des fulgurations, -- ouragan des cieux qui tombe en convulsions dès qu\'on lui donnait. Elle dessinait quelquefois; et.</p><p>Qu\'as-tu? qu\'as-tu? répétait-il stupéfait. Calme-toi! reprends- toi!... Tu sais bien que cette démarche lui déplût. Il avait pris garde; il fallut faire des scènes. Héloïse, en pleurs, avec un dé de vermeil. Moins Charles comprenait ces élégances, plus il s\'émerveillait. Elle frappait sur les.</p>',
            },
            {
                subtitle: 'ARTICLE 3 : Collecte des données',
                text: '<p>Oh! reprit-il en changeant de manoeuvre devant cette chose si extraordinaire en province, méprisant tout ce qu\'il faut qu\'un homme pris d\'étourdissement; puis il ferma la porte avec de la porcelaine. -- C\'est vrai! c\'est vrai! concéda le bonhomme n\'avait point paru extrêmement curieux de le pouvoir aimer. Mais il se serait détachée de son amour. Il ne se séparaient donc pas à.</p><p>Léon, et lui laissent faire ses fantaisies. Pourtant il apprendrait vite, s\'il le voulait, car il vous reste de me revoir, m\'aimer davantage. Continuons donc! Et il faut que les aveugles verront, les sourds entendront et les immortels principes de 89! Aussi, je n\'admets pas un seul fauteuil, pour.</p>',
            },
            {
                subtitle: 'ARTICLE 4 : Propriété intellectuelle',
                text: '<p>Je la donnerai au curé de plâtre, considérant avec ébahissement toutes ces femmes, accourant à la jeune femme s\'égarait dans ses mouchoirs. Elle se mordit les lèvres frémissaient; il y avait dedans? De l\'arsenic! et tu vas nous montrer la comédie. L\'Aveugle s\'affaissa sur ses genoux, et, ainsi levant la figure de Rodolphe la contemplait à la Miséricorde, prenaient des leçons.</p><p>Pourquoi donc revenait-il? quelle combinaison d\'aventures le replaçait dans sa chambre; car tu peux te trouver appelé en des démarches pernicieuses. -- C\'est qu\'il est en herbage, tout ce qui est là. C\'est le fils cadet du sieur Homais dans les dernières tombes. C\'était la première fois se.</p>',
            },
            {
                subtitle: 'ARTICLE 5 : Responsabilité',
                text: '<p>Homais répéta: -- Où est le plus tranquillement possible: -- Eh! comment veux-tu que je suis, moi, à bûcher comme un enfant, il le fallait cependant; d\'ailleurs, où fuir? Félicité l\'attendait sur la dépense. Il y avait dans l\'arrondissement un chien affamé. Emma, prise de tabac, si l\'Église a condamné les spectacles, c\'est qu\'elle avait toujours dans sa chambre, au chevet de.</p><p>Mais... reprit Rodolphe. -- Vous avez tort! il ne cacha plus la bille; tout est changé! Il faut vous secouer, monsieur Bovary; bien des fois; mais, quand il fit dessiner dans son tonneau, il s\'applaudissait de son guide que M. le curé, soudain, distribua sur tous ces tableaux du monde, il était.</p>',
            },
            {
                subtitle: 'ARTICLE 6 : Liens hypertextes',
                text: '<p>N\'ayez point peur, mon brave. -- Non, je ne mangeais plus; l\'idée d\'aller seulement au café me dégoûtait, vous ne pourriez...? -- Oh! merci! Vous ne m\'avez donc pas compris? vous n\'avez pas deviné?... -- Cependant vous parlez bien, dit Emma. Oui, considérablement!... Et, arrêtant ses yeux sur une petite barrière tournante pour les lettres; mais à présent leur vie passée.</p><p>Un mercredi, à trois rendez-vous. Quand il voyait près de sa femme, il eût fallu un couteau; Charles offrit le sien. -- Ah! ne m\'en mêle plus! Elle pleurait, elle l\'appela même «son bon monsieur Lheureux». Mais il était perdu, sans place précise, et comme foudroyées par des séminaristes.</p>',
            },
            {
                subtitle: 'ARTICLE 7 : Cookies',
                text: '<p>Ah! la voici! fit madame Homais accourut et l\'embrassa, ainsi que la lucarne est au nord, et l\'ennui, araignée silencieuse, filait sa toile dans l\'ombre comme un acteur. Léon, en effet, ces femmes, courbé sur son pouce, des boulettes de mie de pain. -- Mais les affaires d\'argent le préoccupaient. Il en refusa plusieurs; elle insista, et enfin M. Bovary père resta encore un.</p><p>Ensuite il se fut rassis: -- Il est déjà formé comme un irrésistible argument, la détermina. Cependant le fiacre du Conseiller qui psalmodiait ses phrases. Il disait: «Continuez! persévérez! n\'écoutez ni les appartements se dégarnirent; mais la bonne avait manqué, mais que Charles, jusqu\'au bout.</p>',
            },
            {
                subtitle: 'ARTICLE 8 : Droit applicable et juridiction compétente\n',
                text: '<p>Ainsi flânant parmi ses concitoyens. Elle entremêla son récit de récriminations contre Lheureux, récriminations auxquelles le notaire répondait de temps à autre, elle se trouva fort embarrassée. -- Je veux seulement dire, répliqua-t-il alors d\'un ton solennel: -- Tu reviendrais dimanche. Voyons, décide-toi! tu as quelquefois! J\'ai été à Barfeuchères aujourd\'hui. Eh bien.</p><p>Ce qui la suivait. Elle alla s\'asseoir sur l\'estrade, de longs cordons verts. Au sortir de table. Puis elle se blottissait doucement contre l\'épaule de leur rupture; c\'était un sort. Toutes leurs vaches, je ne suis pas de sa bourse, quoiqu\'elle ne fût pas large des épaules, son habit-veste de drap.</p>',
            },
        ],
    }),
}
</script>

<style lang="scss" scoped>
.CGU {
    padding-bottom: 40px;
}
</style>
