---
title: Politique de confidentialité
description: Les données recueillies par TablePro, leurs usages, destinataires et durées de conservation, vos choix et droits.
updatedAt: "2027-01-01"
---

Cette politique couvre TablePro sur Mac, Windows, Linux, iPhone et iPad ; tablepro.app ; docs.tablepro.app ; et nos services de compte, achats, assistance et newsletter. L'[inventaire technique](https://docs.tablepro.app/account/privacy) précise champs, destinations et réglages. Le code figure dans le [dépôt public]({github}). Le compte TablePro est aussi le compte d'OSMates : cette politique couvre donc ce qu'OSMates lui envoie et les achats OSMates. La [politique de confidentialité d'OSMates](https://osmates.com/privacy) couvre son app et son site.

## En bref {#summary}

Les requêtes et résultats ordinaires passent entre votre appareil et votre base. Les données d'utilisation ne contiennent ni SQL, ni lignes, ni identifiants secrets. Le contenu que vous choisissez de synchroniser avec TablePro Sync ou de publier dans Team Library est différent : il est stocké sur notre serveur, ou sur celui de votre organisation si vous en utilisez un. Le contenu de TablePro Sync y arrive chiffré de bout en bout, et nous ne pouvons pas le lire ; nous voyons toujours des métadonnées, comme le nombre d'éléments de chaque type que vous synchronisez, leur taille approximative et le moment où ils changent. Le contenu de Team Library reste lisible pour nous, sauf ses mots de passe, qui y arrivent chiffrés de bout en bout. Les [liens partagés](#shared-links) sont aussi stockés sur notre serveur : nous pouvons les lire, et toute personne qui a le lien peut les ouvrir, avec le mot de passe si vous en définissez un. Le contenu envoyé à l'assistance ou partagé avec l'IA et des outils externes parvient à ces destinataires.

Les données d'utilisation sont activées par défaut sur Mac, Windows et Linux, avec un interrupteur. Les versions Windows jusqu'à 0.1.1 n'en envoient aucune. L'app iPhone et iPad publiée attend votre accord. L'analyse directe peut être liée à votre compte et vos achats. La désactiver n'arrête pas les requêtes du compte ni l'analyse du serveur.

Le site mesure les visites et charge Crisp sur chaque page. Les cookies Google Analytics nécessitent votre choix. Les newsletters mesurent ouvertures et clics. Supprimer le compte laisse certains dossiers, dont ceux chez PostHog et Crisp. Consultez la [conservation](#retention) et [vos droits](#rights). Le [responsable](#controller) traite aussi les demandes sans compte.

Un compte TablePro sert TablePro et OSMates. Les données de compte des deux produits sont dans une base de données, les événements serveur indiquent leur produit, et l'export et la suppression couvrent les deux. Voir [un compte pour les deux produits](#osmates).

<span id="contact"></span>

## Responsable {#controller}

{publisherName}, développeur indépendant installé au {publisherCountry}, est responsable des données personnelles décrites ici. Contact : [{email}](mailto:{email}). Nous n'avons pas de délégué à la protection des données. Pour les équipes, nous contrôlons les dossiers de compte, d'invitation et de service. Le contenu Team Library est traité sur instruction de l'équipe, qui choisit ce qu'elle publie et qui y accède. {publisherName} développe aussi OSMates et est responsable des données d'OSMates dans le compte TablePro. Pour les rapports des Mac d'une équipe OSMates, l'équipe est responsable du traitement et nous sommes son sous-traitant, comme le décrit [Rapports des Mac à une équipe OSMates](#osmates-team-macs).

<span id="lawful-basis"></span>

## Données et usages {#data-use}

Pour l'EEE et le Royaume-Uni, chaque fin indique sa base juridique : contrat (article 6(1)(b)), intérêt légitime (6(1)(f)), consentement (6(1)(a)) ou obligation légale (6(1)(c)). Nous ne prenons aucune décision automatisée produisant des effets juridiques ou aussi importants.

<span id="mac-account"></span>

### Comptes et appareils {#account}

L'usage local gratuit ne nécessite pas de compte. Les services de compte exigent votre adresse e-mail. Nous conservons nom, langue, méthodes de connexion, licences, commandes, appareils, rôles et places dans les équipes. L'enregistrement Mac/Windows/Linux transmet identifiant de machine, nom, plateforme et versions de l'app/système. Le nom de l'appareil peut contenir le vôtre. Ce flux est distinct des données d'utilisation. Le but et la base sont de fournir compte et formule au titre du contrat.

La connexion utilise liens et codes par e-mail, passkeys, Apple, GitHub ou Google. Les passkeys ont une clé publique, un nom, un état de synchronisation et des dates d'usage. Les fournisseurs d'identité transmettent un ID et une adresse vérifiée ; Apple peut aussi donner le nom. Son jeton est chiffré et révoqué si vous dissociez Apple ou supprimez le compte. Les changements sont journalisés avec IP et agent utilisateur. L'intérêt légitime est la sécurité et l'enquête sur les abus.

Le [portail]({account}) sert à modifier profil et méthodes de connexion, gérer les appareils, exporter en JSON et supprimer le compte. La suppression est indisponible si vous possédez une équipe avec d'autres membres. L'export et la suppression couvrent TablePro et OSMates : l'export rattache chaque licence, appareil et place à son produit, et avant la suppression le portail indique chaque produit du compte. La suppression annule tout abonnement actif des deux produits, sans remboursement. La [conservation](#retention) précise ce qui reste.

### Un compte pour TablePro et OSMates {#osmates}

Le compte TablePro est un seul compte pour TablePro et OSMates, sur le même serveur. Les données de compte des deux produits sont dans une base de données. Profil, méthodes de connexion et appartenance aux équipes servent aux deux ; licences, commandes, appareils et places appartiennent chacun à un produit, et une place dans un produit n'en est pas une dans l'autre. Team Library, Pro pour les élèves, étudiants et enseignants et la newsletter sont propres à TablePro.

Se connecter dans OSMates enregistre le Mac comme décrit sous [comptes](#account), avec un identifiant dérivé de son UUID matériel, jamais l'UUID lui-même. Le Mac reçoit ensuite ses licences OSMates sous forme de droit signé. Un Mac sans internet s'active avec un fichier d'activation créé pour son identifiant, qui contient votre ID de compte et ses licences ; nous gardons une trace de chaque fichier. AWS KMS signe les droits et fichiers d'activation d'OSMates et en reçoit donc le contenu.

Les comptes de l'ancien service de comptes d'OSMates, sur account.osmates.com, passent dans le compte TablePro selon ces règles. Un compte dont l'e-mail correspond à celui d'un compte TablePro est fusionné avec lui si les deux adresses sont vérifiées. Un compte sans correspondance passe comme compte distinct. Si seule une adresse non vérifiée ou une connexion liée correspond, nous fusionnons le compte avec ce compte à la main ou le laissons de côté ; un compte laissé de côté est supprimé avec l'ancienne base de données. Nous gardons l'ancien ID de compte lié au compte pour le retrouver en assistance, y compris depuis des fichiers d'activation émis avant le transfert. Les passkeys créées pour osmates.com ne sont pas transférées ; créez-en de nouvelles dans le portail. Le transfert et la fusion des comptes reposent sur notre intérêt légitime à garder un seul compte par personne, avec ses licences et appareils ; vous pouvez vous y opposer via [vos droits](#rights).

### Rapports des Mac à une équipe OSMates {#osmates-team-macs}

Les propriétaires et administrateurs d'une équipe OSMates peuvent activer des rapports quotidiens des Mac de l'équipe. Un Mac n'envoie de rapport que s'il exécute l'app officielle OSMates connectée à un compte qui a une place dans cette équipe, que le profil de configuration de l'organisation nomme l'équipe sur ce Mac et qu'un propriétaire ou administrateur a approuvé ce Mac sur la page Macs de l'équipe dans le portail. D'ici là, le Mac ne fait que demander, et l'équipe voit le nom de l'appareil et le nom ou l'e-mail de son membre.

Un rapport contient la version, le canal et l'édition de l'app ; le modèle, la version de macOS, la mémoire et l'espace libre du Mac, et si sa clé de connexion est dans sa Secure Enclave ; chaque réglage géré en vigueur, par nom avec un hachage SHA-256 de sa valeur ; le jour et le résultat du dernier export d'audit quotidien ; le nombre de machines temporaires ; et, pour jusqu'à 256 autres machines, un ID opaque, le système et la version, leur origine, leurs réglages de réseau, de partage de dossiers, de presse-papiers et de sandbox, ainsi que processeurs, mémoire et taille du disque. Il ne contient ni noms de machines, ni nom de l'appareil, ni chemins de fichiers, ni contenu d'une machine, ni usage. [La liste d'OSMates](https://osmates.com/privacy/macs) nomme chaque champ.

Pour ces rapports, l'équipe décide de ce qui est collecté et pourquoi : elle est donc responsable du traitement et nous sommes son sous-traitant. Nous les conservons sur notre serveur OVH, les montrons aux propriétaires et administrateurs de l'équipe selon ses instructions et ne les utilisons à rien d'autre. Ils n'arrivent jamais chez PostHog ni Crisp, ne sont jamais envoyés par e-mail et restent hors de l'export du compte, car ce sont des dossiers de l'équipe. Les événements d'audit de l'équipe notent quand un Mac a demandé, a été approuvé ou est parti, sans aucun rapport. [Conservation](#retention) indique quand les rapports sont supprimés.

### Achats {#purchases}

{merchant} (Polar Software, Inc.) est le merchant of record et revendeur. Il recueille nom, e-mail, adresse de facturation et données de paiement selon ses conditions. Il gère paiement, taxes, reçus et litiges. Nous ne recevons jamais les données complètes de carte. {merchant} vend TablePro et OSMates. Il tient un dossier client par compte, et un par équipe, pour les deux produits, et son portail client montre les commandes des deux.

Nous transmettons achat, langue, origine de visite et IP pour le paiement, les taxes et la devise. Nous recevons données de l'acheteur/facturation, montants, IDs de commande/abonnement, renouvellements, annulations et remboursements. Les commandes gardent e-mail, pays, montants et attribution. Un achat sans connexion crée si nécessaire un compte non vérifié pour cette adresse. Motifs et commentaires d'annulation vont à {merchant} et restent avec l'abonnement. Le traitement exécute le contrat ; les dossiers fiscaux et comptables répondent aux obligations légales. Sans les données nécessaires, l'achat ne peut aboutir. Gérez la facturation sur le [portail {merchant}]({portal}) ; consultez [conditions](/fr/terms) et [remboursements](/fr/refund-policy). Les achats OSMates exigent un compte connecté ; les [conditions](https://osmates.com/terms) et la [politique de remboursement](https://osmates.com/refund) d'OSMates s'y appliquent.

### Pro pour les élèves, étudiants et enseignants {#education}

Lorsque vous demandez Pro pour les élèves, étudiants et enseignants, nous demandons votre tranche d'âge (moins de 13 ans, 13 à 15, 16 à 17, ou 18 ans et plus) et, avant 18 ans, si l'un de vos parents ou votre tuteur légal est d'accord. Nous gardons la tranche et cette réponse, jamais une date de naissance, et refusons toute personne de moins de 13 ans. Nous comparons l'adresse e-mail de votre compte à une liste publique de domaines d'établissements d'enseignement, lui envoyons un code de confirmation et inscrivons sur la Licence le domaine de l'établissement qui y a donné droit. PostHog reçoit ce domaine, jamais votre adresse.

Si votre adresse ne peut pas être vérifiée ainsi, vous pouvez envoyer un document de votre établissement à partir de 16 ans. Nous gardons votre rôle (vous étudiez ou enseignez), vos nom et prénom, le nom et le site web de votre établissement, votre numéro d'étudiant uniquement sous forme de hachage à clé irréversible, le document ou un lien vers votre page sur le site de l'établissement, le pays indiqué par Cloudflare pour la demande, ainsi que l'heure et la version du texte de votre consentement. Nous les utilisons pour décider, à votre demande, si vous êtes éligible avant de vous donner la Licence ; la base est l'exécution de mesures précontractuelles prises à votre demande (article 6(1)(b)), et vous donnez aussi votre consentement dans le formulaire. Nous comparons l'empreinte d'un document et le hachage d'un numéro d'étudiant avec les demandes d'autres comptes pour prévenir les abus.

Le fichier attend dans un bucket Cloudflare R2 dédié, non sauvegardé, jusqu'à notre décision, et il est supprimé à ce moment-là, ou après 14 jours si personne ne l'a examiné. Il n'entre jamais dans notre base de données, nos journaux, nos e-mails ni nos sauvegardes. N'envoyez pas de carte nationale d'identité, de passeport ni de carte bancaire ; si l'un d'eux nous parvient, nous le refusons et le supprimons aussitôt. La [conservation](#retention) couvre le dossier de décision.

### Équipes et contenu partagé {#library}

L'auteur d'une invitation fournit e-mail, rôle et place. Propriétaires et administrateurs voient noms, e-mails, invitations et changements d'équipe, adresses invitées comprises, mais pas les IP ou navigateurs du journal. Les membres voient équipe, formule, nombre de places et leur rôle. Ces dossiers servent à exécuter le contrat d'équipe.

Sur Mac et Windows, publier dans Team Library envoie réglages de connexion et requêtes enregistrées au serveur pour les membres autorisés. Sont inclus hôte, port, base, utilisateur, SSH/SSL, commandes de démarrage, Tunnel Command et réglages IA. Les requêtes comprennent nom, SQL, mots-clés et dossiers. Nous pouvons lire ces réglages et requêtes. Le mot de passe, le mot de passe SSH et le secret TOTP d'une connexion partent chiffrés de bout en bout avec la clé de l'équipe, transmise à un membre une fois qu'un propriétaire ou un administrateur l'a confirmé ; nous les stockons sous forme de texte chiffré. Ils ne partent que tant que l'équipe synchronise les mots de passe, et désactiver cette option retire de notre serveur les mots de passe stockés de l'équipe. Les phrases secrètes des clés restent sur votre ordinateur. Les secrets écrits en SQL ou autre texte libre ne sont pas retirés et restent lisibles. La bibliothèque affiche le dernier auteur. Les membres voient aussi quand les clés d'un autre membre ont changé et qui a confirmé qui. Quitter l'équipe n'efface pas son contenu. Voir les [délais](#retention). Team Catalog écrit plutôt dans un dossier partagé choisi.

### Liens partagés {#shared-links}

Un lien partagé place une requête ou un résultat sur notre serveur. Toute personne qui a le lien, et son mot de passe si vous en définissez un, peut l'ouvrir sans compte. Nous stockons son titre, sa note, le type de base, le SQL et la date de fin que vous choisissez, ainsi que les lignes et les noms de colonnes d'un résultat. Le SQL est stocké même quand **Masquer le SQL (Hide SQL)** est activé. Les colonnes sont retirées ou masquées sur votre ordinateur : les valeurs d'une colonne retirée ne nous parviennent jamais, et celles d'une colonne masquée seulement telles que le masque les laisse. Le contenu d'un lien n'est pas chiffré de bout en bout, et nous pouvons le lire. Nous stockons le mot de passe sous forme de hachage.

Nous comptons combien de fois un lien est ouvert et gardons l'heure de la dernière consultation, sans trace par visiteur. Les journaux du serveur enregistrent toutefois l'adresse IP, l'agent utilisateur et la page de chaque requête, comme sur nos [sites](#website). Le but et la base sont de fournir le lien que vous créez, au titre du contrat.

**Report this link** nous envoie votre motif, avec des détails et un e-mail de contact si vous les donnez. Nous les gardons pour examiner le lien, avec un hachage à clé de votre adresse IP au lieu de l'adresse. Le formulaire charge Cloudflare Turnstile. Notre intérêt légitime est de prévenir les abus. Voir les [délais](#retention).

### TablePro Sync {#sync}

TablePro Sync reste désactivé tant que vous ne le choisissez pas dans l'app Mac ou Windows, et nécessite Pro, une place Team ou une place sur le serveur de votre organisation. Il envoie ce que vous synchronisez à notre serveur, ou au serveur de votre organisation si vous vous y êtes connecté. Cette organisation exploite son serveur et décide combien de temps les données y restent ; cette section couvre le nôtre.

Il synchronise connexions, groupes et tags, projets, profils SSH et d'identifiants, requêtes enregistrées et leurs dossiers, favoris, dossiers de tables, réglages et historique des requêtes. Les connexions marquées Local only restent sur l'appareil. Les mots de passe se synchronisent sauf si vous désactivez cette option : mots de passe des connexions, de SSH et des profils d'identifiants, phrases secrètes des clés et secrets TOTP.

Tout ce que TablePro Sync synchronise est chiffré de bout en bout sur votre appareil, avec des clés que détiennent vos appareils approuvés et que restaure votre clé de récupération : connexions avec leurs hôtes, noms d'utilisateur et chemins de fichiers, profils, requêtes enregistrées avec leur SQL, réglages, favoris, mots de passe et autres secrets, et historique des requêtes. Nous le stockons sous forme de texte chiffré, sous des identifiants qui ne nomment rien, et nous ne pouvons pas le lire. Les versions bêta antérieures à 0.89.0-beta.6 envoyaient ces éléments, hors mots de passe et historique, sous une forme lisible ; nous avons supprimé ces copies de notre serveur, et les [sauvegardes](#retention) peuvent encore les contenir. Pour faire fonctionner le service, nous voyons toujours ce qui suit. Qui et quand : votre compte, vos équipes et vos rôles ; vos appareils avec leur nom, leur plateforme et leur version de l'app ; l'heure et l'adresse IP de chaque synchronisation ; les demandes d'approbation d'appareils avec leur plateforme et leur heure, ainsi que les réinitialisations de clés en attente et leurs annulations ; une empreinte de clé qui rattache chaque requête à un appareil ; et le compte et l'appareil qui ont modifié en dernier chaque enregistrement. Clés : vos clés publiques et la date de leurs changements, par exemple quand vous retirez un appareil, récupérez le compte, remplacez votre clé de récupération ou réinitialisez vos clés ; les appareils que conserve chaque version de vos clés ; et dans une équipe, qui a confirmé qui et quand, et qui a remplacé chaque clé d'équipe. La forme de vos données : le type de chaque élément, donc combien d'éléments de chaque type vous avez et quand chacun a changé ; quels éléments contiennent quels types de secrets, par exemple quelles connexions ont un mot de passe, et à quel élément appartient chaque secret ; la version de clé et la taille approximative de chaque élément, secret et entrée d'historique ; et le nombre d'entrées d'historique, leur taille et le moment de leur envoi. Les identifiants des entrées d'historique sont aléatoires et envoyés par lots, ils ne révèlent donc pas quand vous avez exécuté une requête. Une session connectée mais pas encore approuvée peut lire les mêmes informations de clés. Les journaux serveur consignent l'adresse IP et l'agent utilisateur de chaque requête, et les actions importantes, comme approuver un appareil ou réinitialiser les clés, sont consignées avec ces informations dans les événements d'audit de votre compte.

Le but et la base sont de fournir le service de synchronisation que vous choisissez, au titre du contrat. Les données synchronisées restent jusqu'à ce que vous les supprimiez, réinitialisiez vos clés ou supprimiez votre compte, y compris après la fin de votre formule ; voir la [conservation](#retention). L'export du compte dans le portail n'inclut pas les données synchronisées ; vos appareils les détiennent.

### Analyse d'utilisation et du service {#analytics}

Notre intérêt légitime est de comprendre l'usage, corriger les problèmes et mesurer les achats. Mac, Windows et Linux envoient les données de [Vos apps](#apps). Le serveur transmet à PostHog connexions, achats, appareils et équipes, avec IDs de compte, sans noms ni e-mails. Ces IDs relient usage et service. Les événements serveur couvrent TablePro et OSMates : chaque événement d'un produit l'indique, et un compte qui utilise les deux est une seule personne dans PostHog. L'interrupteur arrête les événements de l'app, pas les requêtes nécessaires ni les événements serveur. Exercez [vos droits](#rights) pour vous opposer ou demander l'effacement.

### Newsletter et e-mails {#newsletter}

Amazon SES envoie codes, invitations, avis de compte et newsletters. Les e-mails de connexion, de compte et de licence couvrent TablePro et OSMates ; les newsletters sont propres à TablePro. Les messages de service exécutent votre demande. Les nouvelles inscriptions à la newsletter nécessitent confirmation et consentement. Nous gardons adresse, langue, dates, IP, agents utilisateurs, page d'inscription et version du texte accepté.

Chaque newsletter mesure ouvertures et clics de chaque destinataire avec une image et `links.news.tablepro.app`. Amazon SES reçoit heure, lien, IP et agent utilisateur, puis les transmet au serveur pour comptage. Bloquer les images arrête la mesure d'ouverture, pas celle des clics. Liens de désinscription et d'e-mail ne sont pas suivis. Aucun interrupteur séparé n'existe pour la mesure. Désinscrivez-vous dans la newsletter ou en un clic dans votre logiciel ; aucun e-mail de confirmation ne suit. Une nouvelle inscription exige confirmation. Rejets définitifs et signalements de spam arrêtent l'envoi. Demandez l'effacement via [contact](#controller).

L'ancienne liste a transféré toute adresse non désinscrite, confirmée ou non, dont acheteurs, titulaires de licences et inscriptions bêta. Les désinscriptions ont été conservées ; rejets et plaintes ont rejoint la liste de suppression. Voir la [conservation](#retention).

### Assistance {#support}

Messages, pièces jointes et diagnostics parviennent à nous et au service choisi. Ils peuvent contenir les données ou secrets que vous incluez. Au chargement du chat, Crisp reçoit IP, navigateur et pages vues sur site et portail. Il conserve l'IP si vous engagez une conversation. Nous donnons la langue et, connecté au portail, votre e-mail et ID de compte. Dans le portail, le chat indique aussi le produit de la page, TablePro ou OSMates. Charger le chat partout répond à notre intérêt légitime d'assistance. Les conversations engagées reposent sur le consentement.

## Vos apps {#apps}

| App et version | Données d'utilisation | Réglage |
| --- | --- | --- |
| Mac 0.86.0, dès 0.86.0-beta.1 | Directement à PostHog ; activées | Settings > General > Privacy |
| Windows jusqu'à 0.1.1 | Aucune envoyée par l'app | Inutile |
| Windows après 0.1.1 | Direct à PostHog ; activé par défaut | Settings > General > Privacy |
| Linux dès 0.1.0-beta.1 | Directement à PostHog ; activées | Preferences > General > Privacy |
| iPhone et iPad publiés | Rapport par notre serveur ; désactivé avant accord | Settings > Privacy |

<span id="mac-local"></span>

### Données sur l'appareil {#local-data}

Journaux locaux et onglets restent sur l'appareil. Connexions et historique y restent aussi, sauf si vous activez [TablePro Sync](#sync), qui les envoie chiffrés de bout en bout, ou choisissez un partage. Le trafic des bases va à vos serveurs. Les mots de passe utilisent le stockage d'identifiants de la plateforme ; TablePro Sync et Team Library les envoient aussi, chiffrés de bout en bout. Mac référence les clés SSH à leur emplacement. L'analyse exclut hôtes, utilisateurs, SQL, lignes et secrets. TablePro Sync, Team Library, les [liens partagés](#shared-links), les [intégrations](#integrations) et l'assistance ont les exceptions décrites ici.

### Mac {#mac-app}

L'analyse directe et le compte décrits commencent à 0.86.0, y compris 0.86.0-beta.1. La connexion enregistre le Mac et récupère la formule. Le jeton reste dans son Keychain et ne passe jamais par iCloud Keychain. Une ancienne clé de licence est échangée contre une connexion puis effacée localement.

#### Données d'utilisation Mac {#mac-usage-report}

Elles sont activées par défaut, sans question avant le premier événement. Désactivez **Partager des données d’utilisation (Share usage data)** dans **Réglages > Général > Confidentialité (Settings > General > Privacy)**. Un démarrage avec le réglage désactivé ne lance pas PostHog. Aucun rapport automatique de plantage n'est envoyé ; son collecteur est désactivé.

Les événements couvrent usage quotidien avec types/nombre de connexions ouvertes, premier essai, première réussite et première requête par type, blocages de fonctions payantes et motifs, clics de mise à niveau, méthode de connexion/déconnexion et demandes d'achat de licence avec réponses. PostHog ajoute contexte d'appareil, écran, réseau, session, app et système. Il reçoit l'IP et déduit une position approximative. Avant connexion, ID aléatoire d'installation sans profil personnel. Après, ID de compte et profil avec versions, architecture, langue et position. La déconnexion crée un nouvel ID. Voir [champs et destinations](https://docs.tablepro.app/account/usage-data).

#### Mises à jour et plugins {#mac-updates}

Flux de mises à jour et catalogue viennent de GitHub via updates.tablepro.app. Téléchargements et compteurs atteignent aussi GitHub. Les requêtes portent IP et agent utilisateur. Désactivez **Rechercher automatiquement les mises à jour (Automatically check for updates)** dans **Réglages > Général > Mise à jour de logiciels (Settings > General > Software Update)** pour arrêter les vérifications automatiques. Le catalogue n'a pas d'interrupteur. Les [détails](https://docs.tablepro.app/account/usage-data#older-versions) incluent l'ancien flux.

#### Anciennes versions Mac {#mac-license}

Avant 0.86.0, le même réglage activé commande un rapport au serveur. Il contient ID de machine haché, versions, types/nombre de connexions, état de licence et dates de premier essai/réussite. Les réglages de mise à jour envoyés sont écartés. Le serveur actuel relaie vers PostHog avec le pays Cloudflare, sans IP ni clé, sans profil personnel. L'ID peut relier les appareils du compte. Aucun historique dédié n'est conservé aujourd'hui, mais tâches, journaux, sauvegardes et archive peuvent garder des données. Voir [conservation](#retention).

Les anciennes versions appellent le service de licence après saisie d'une clé seulement. Elles envoient clé, ID, nom du Mac et versions. Les appareils appartiennent au compte ; activation/désactivation sont auditées avec IP et agent utilisateur. L'[inventaire](https://docs.tablepro.app/account/usage-data#older-versions) conserve champs et fréquence.

### Windows {#windows-app}

Se connecter enregistre l'ordinateur selon [comptes](#account), avec un identifiant dérivé de l'ID de machine Windows, jamais l'ID lui-même. Les mots de passe et votre connexion restent dans le Gestionnaire d'identification de Windows. Après un plantage, l'app enregistre un rapport sur votre ordinateur et propose de l'afficher. Elle ne l'envoie jamais.

Lorsque vous utilisez l'IA, l'app récupère une liste de modèles d'IA depuis updates.tablepro.app. La version 0.1.0 demande aussi à cette adresse un fichier de mise à jour au démarrage et une fois par jour. Ces requêtes transmettent votre adresse IP.

L'app et ses mises à jour proviennent du Microsoft Store, selon la [déclaration de confidentialité de Microsoft](https://privacy.microsoft.com/privacystatement). Microsoft nous fournit, en tant qu'éditeur, des rapports sur les installations, avec le pays, la tranche d'âge et le genre lorsqu'il les connaît, et le code de campagne du lien menant à notre page du Store ; sur l'utilisation, comme les appareils actifs, les sessions et les désinstallations ; et sur les plantages, avec le modèle de l'appareil et la version de build de Windows, et parfois une trace de pile ou un fichier de diagnostic. Les réglages de confidentialité de votre appareil peuvent limiter les données de plantage. Nous lisons ces rapports au titre de notre intérêt légitime à comprendre l'usage et à corriger les problèmes. Microsoft décide de leur durée de conservation.

#### Données d'utilisation Windows {#windows-usage-data}

Elles sont activées par défaut dans les versions après 0.1.1 ; les versions jusqu'à 0.1.1 n'en envoient aucune. Au premier lancement d'une version qui en envoie, une barre l'indique jusqu'à ce que vous la fermiez. Désactivez **Share usage data** dans **Settings > General > Privacy**. Votre organisation peut aussi les désactiver.

Les événements vont directement à PostHog EU. Ils couvrent usage quotidien avec types/nombre de connexions ouvertes, premier essai, première réussite et première requête par type, blocages de fonctions payantes et motifs, clics de mise à niveau, méthode de connexion/déconnexion et demandes d'achat de licence avec réponses. Ils portent un ID d'installation ou de compte et les versions de l'app et de Windows. PostHog reçoit l'IP et déduit une position approximative. Avant connexion, ID aléatoire d'installation sans profil personnel. Après, ID de compte et profil avec versions, architecture, langue d'affichage et position, qui relie usage et achats. La déconnexion crée un nouvel ID. Un compte sur un serveur d'entreprise n'est jamais envoyé. Aucun hôte, SQL, ligne ou secret. Voir [champs et destinations](https://docs.tablepro.app/account/usage-data).

Désactiver arrête les nouveaux envois. Une requête en cours peut finir. Les anciens événements restent, tout comme les requêtes de compte et l'analyse serveur. Voir [conservation](#retention) et [droits](#rights).

### iPhone et iPad {#ios-app}

L'app publiée ne rapporte rien sur l'usage avant **Share Usage Data**, au premier lancement ou dans **Settings > Privacy**. La base est le consentement. Un rapport quotidien passe par le serveur vers PostHog sans IP, avec pays Cloudflare et sans profil personnel. Il contient identifiant Apple haché, plateforme, versions, architecture, langue, types/nombre de connexions et dates de premier essai, réussite et première requête. Il indique toujours aucune licence, sans réglage de mise à jour. Aucun contrôle de compte, licence, mise à jour ou plugin n'est fait.

Bases/SSH, iCloud facultatif et connexion Microsoft Entra pour SQL Server envoient aux services concernés. Mots de passe et clés collées restent dans Keychain ; certificats et historique sur l'appareil. Les connexions entrent dans Spotlight local. Live Activity peut afficher le SQL sur écran verrouillé sauf avec Hide Query. Séparément, Share With App Developers d'Apple peut nous transmettre plantages et statistiques par App Store Connect. L'app n'a ni collecteur de plantage ni bibliothèque d'analyse tierce. Voir [iOS](https://docs.tablepro.app/ios/security).

### Linux {#linux-app}

Dès 0.1.0-beta.1, se connecter enregistre l'appareil selon [comptes](#account). Les secrets utilisent le trousseau du bureau. Les mises à jour du gestionnaire de paquets suivent votre distributeur. Aucun rapport automatique de plantage n'est envoyé.

#### Données d'utilisation Linux {#linux-usage-data}

Activées par défaut dès 0.1.0-beta.1. Désactivez Share usage data dans Preferences > General > Privacy. Envoi direct à PostHog EU : usage quotidien avec types/nombre de connexions, premier essai/réussite et requête par type, connexions/déconnexions, clics de mise à niveau et affichages de demande de licence/réponses Buy. Sont inclus IDs, versions, architecture, langue et métadonnées SDK. PostHog reçoit IP et position déduite. Avant connexion, ID aléatoire sans profil ; après, profil reliant usage et achats. La déconnexion réinitialise l'ID. Aucun hôte, SQL, ligne ou secret. L'enregistrement d'appareil inclut séparément le nom d'hôte.

Désactiver arrête les nouveaux envois. Une requête en cours peut finir. Les anciens événements restent, tout comme les requêtes de compte et l'analyse serveur. Voir [conservation](#retention), [droits](#rights) et [inventaire](https://docs.tablepro.app/account/usage-data).

<span id="mac-third-parties"></span>

## Services choisis {#integrations}

Vos bases, SSH et proxies reçoivent directement le trafic demandé. Les services de connexion reçoivent l'authentification quand ils sont configurés. Apple Maps fournit les cartes ; DuckDB, les extensions utilisées. Les auxiliaires de connexion et IA téléchargés contactent leurs fournisseurs. Leurs conditions s'appliquent.

### iCloud et Handoff {#icloud}

iCloud Sync facultatif garde connexions, groupes, tags, réglages, requêtes et profils SSH dans votre CloudKit privé. Sur Mac, la synchronisation inclut aussi les favoris et dossiers de tables et bases de données, ainsi que les noms, identifiants et modes de mot de passe des profils de connexion, jamais leur mot de passe. Apple l'héberge ; nous ne pouvons le lire. La synchronisation de mots de passe est séparée et désactivée, via iCloud Keychain chiffré de bout en bout. Sur Mac elle couvre aussi les autres secrets de ce magasin, comme clés IA et anciennes licences. Les jetons de compte ne synchronisent jamais. Mac exige Pro ou Team ; iOS est gratuit. Handoff transmet ID de connexion et table, ou nom/hôte sans table ouverte, entre appareils Apple, sans secrets. Voir [réglages](https://docs.tablepro.app/account/sync).

### IA et outils externes {#ai-tools}

L'IA contacte directement le fournisseur choisi ou modèle local. Instructions, schéma, SQL et conversation peuvent être envoyés. Joindre les lignes de la grille est désactivé par défaut. Les résultats d'un outil de requête autorisé rejoignent aussi la conversation et le fournisseur, indépendamment de ce réglage. GitHub Copilot télécharge un auxiliaire depuis npm et active initialement Envoyer la télémétrie à GitHub (Send telemetry to GitHub).

MCP est désactivé par défaut et ne démarre pas ainsi, même par pont ou jumelage. Activé, les clients authentifiés accèdent selon vos permissions. Un client IA peut transmettre les résultats à son service. Les serveurs MCP externes reçoivent les arguments approuvés. Voir [contrôles IA/MCP](https://docs.tablepro.app/account/privacy#ai).

## Sites et stockage du navigateur {#website}

Serveur et Cloudflare reçoivent IP, agent et pages. Cloudflare Web Analytics compte visites, sources, temps de chargement, catégories de navigateur/système/appareil et pays, sans stockage ni empreinte du navigateur. Notre intérêt légitime est comprendre et entretenir le site.

Google Analytics se charge en Consent Mode. Avant Allow, il envoie un signal sans cookie ni ID stocké. L'accord active cookies et mesure des visites, téléchargements et achats. Stockage publicitaire, personnalisation et données publicitaires sont toujours refusés. Google indique que GA4 ne stocke pas d'IP.

Crisp se charge partout sur site et portail selon [assistance](#support). Pointer ou tabuler vers Buy charge le script {merchant} de jsDelivr, qui reçoit IP et navigateur ; cliquer ouvre le paiement. Commencer le formulaire charge Turnstile contre les abus, intérêt légitime. Pays et fuseau servent aux suggestions de langue et remises régionales, sous intérêt légitime ; les requêtes omettent les cookies et la page ne garde pas les réponses.

La première visite crée `tablepro:attribution` pour 90 jours : tags/source, page d'arrivée et date. À l'achat, le serveur passe la source à {merchant} comme métadonnée, la garde avec la commande et l'envoie à PostHog avec achat/paiement. Page et date ne sont pas conservées. La base est l'intérêt légitime de mesurer les sources d'achat. Les requêtes publiques newsletter, achat et remise omettent les identifiants et ne fixent pas de cookie portail. Le portail n'a pas de script analytique, mais le serveur émet des événements.

### Documentation {#docs}

Mintlify héberge docs.tablepro.app et reçoit l'IP et les données du navigateur à chaque page. Le nombre d'étoiles transmet les mêmes données à GitHub. PostHog, dans l'UE, compte les visites des docs. Il n'y dépose aucun cookie et ne stocke aucun ID dans votre navigateur. Il utilise l'IP et les données du navigateur pour distinguer les visites d'une même journée. Notre intérêt légitime est de savoir quelles pages servent.

### Cookies et stockage {#cookies}

Cloudflare Web Analytics ne stocke rien dans le navigateur. Les pages publiques ne fixent pas de cookies propres. Ces durées diffèrent de la conservation chez les fournisseurs. Le stockage nécessaire maintient connexion ou choix ; consentement et intérêt légitime sont précisés ici.

| Nom/service | But et déclenchement | Durée et contrôle |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | Google Analytics après accord | Jusqu'à 2 ans ; refuser les efface |
| `tablepro:analytics-consent` | Choix nécessaire, distinct site/docs | Jusqu'à effacement |
| `tablepro:attribution` | Source initiale envoyée à l'achat ; intérêt légitime | 90 jours |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | Apparence, langues choisies/écartées, avis fermé, méthode d'installation Linux choisie ; intérêt légitime | Jusqu'à effacement ; thème du portail distinct |
| `mintlify_anonymous_id` | ID docs après accord local | Jusqu'à effacement ou refus |
| Cookies `crisp-client/` | Continuité du chat sur chaque page après chargement ; intérêt légitime | 6 mois, renouvelés au retour |
| `__Host-tp_session` | Connexion nécessaire au portail | 30 jours connecté ; 10 minutes maximum pendant la connexion ; déconnexion l'efface |
| `locale`, `context`, `sign-in-return-to` | Langue, vue Personal/équipe, retour ; intérêt légitime | Deux premiers jusqu'à effacement ; retour 15 minutes |

Modifiez l'accord analytique avec Cookie settings au pied de page ou ici :

<cookie-settings></cookie-settings>

## Destinataires {#sharing}

| Destinataire | Données et but |
| --- | --- |
| [OVH]({ovhPrivacy}) | Serveur, dossiers du service, données TablePro Sync et rapports des Mac des équipes OSMates |
| [Cloudflare]({cloudflarePrivacy}) | DNS/proxy, R2 et sauvegardes, documents scolaires en attente d'examen, Turnstile, Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | E-mails Amazon SES, livraison et engagement ; liens CloudFront, événements SNS/SQS ; KMS signe droits et fichiers d'activation d'OSMates |
| [PostHog EU]({posthogPrivacy}) | Analyse app/serveur/docs ; IDs sans noms/e-mails ; requêtes directes avec IP ; événements serveur indiquant TablePro ou OSMates |
| [{merchant}]({merchantPrivacy}) | Merchant of record indépendant ; paiement, facturation et achats ; vend TablePro et OSMates |
| [Crisp]({crispPrivacy}) | Chat, navigateur/pages et identité du compte connecté ; produit des chats du portail |
| [Google]({googlePrivacy}) | Analyse site ; connexion choisie |
| [Mintlify]({mintlifyPrivacy}) | Hébergement docs |
| [GitHub]({githubPrivacy}) | Téléchargements, mises à jour, plugins, étoiles, tickets publics et connexion facultative |
| [Apple]({applePrivacy}) | Connexion facultative ; services/diagnostics des sections apps/intégrations |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | Installations, mises à jour, rapports d'utilisation et diagnostics du Microsoft Store décrits dans la section apps |
| [jsDelivr]({jsdelivrPrivacy}) | Script de paiement avec IP et navigateur |

Les membres reçoivent contenu et informations selon leur rôle. Les intégrations reçoivent ce que vous leur adressez. Nous ne vendons pas les données et ne les partageons pas pour la publicité. Toute autre divulgation exige une obligation légale. Les politiques des fournisseurs s'appliquent aussi.

## Lieux de traitement {#transfers}

OVH et Amazon SES sont à Singapour (`ap-southeast-1` pour SES). Les clés AWS KMS qui signent les droits d'OSMates s'y trouvent aussi. PostHog est dans l'UE. Crisp est basé en France. {publisherName} opère depuis le Vietnam. Les fournisseurs américains, dont {merchant}, Google, GitHub, Cloudflare, Amazon Web Services et Mintlify, traitent aux États-Unis. Stockage et sauvegardes peuvent concerner d'autres pays. Les garanties EEE/Royaume-Uni reposent sur les clauses contractuelles types ou autres mécanismes approuvés des fournisseurs ; Google utilise aussi EU-US Data Privacy Framework. Demandez des informations via [contact](#controller).

## Conservation {#retention}

Aucune limite n'est fixée là où le tableau le dit. Supprimer le compte n'efface pas PostHog ou Crisp. Écrivez via [contact](#controller) pour obtenir leur effacement sur demande.

| Dossiers | Conservation et effacement |
| --- | --- |
| Analyse PostHog | Aucune limite fixée. Désactiver laisse les événements passés. Demandez l'effacement. |
| Tâches et journaux serveur | Les tâches gardent les rapports en envoi/nouvel essai. Les journaux servent à la sécurité et au diagnostic. Aucune limite globale ; aucune promesse d'absence de copies. |
| Appareils | Même retirés, jusqu'à suppression du compte |
| Compte et audit | Compte, accès, appareils, traces des fichiers d'activation, licences et adhésions sont supprimés. Cela vaut pour les deux produits et l'ancien ID d'un compte OSMates transféré. Les audits restent sans limite ; champs e-mail et IP/agent de l'acteur sont retirés, mais des adresses en texte libre peuvent rester. |
| Commandes et avis fournisseurs | Commandes pour fiscalité/comptabilité sans limite fixée. Les liens compte/e-mail sont retirés. Les événements {merchant}, Amazon SES et Apple restent ; données personnelles d'achat et de destinataire/engagement sont nettoyées pour le compte supprimé. |
| TablePro Sync | Les enregistrements synchronisés et l'historique des requêtes restent jusqu'à ce que vous les supprimiez, réinitialisiez vos clés ou supprimiez votre compte, y compris après la fin de votre formule. Un élément supprimé laisse un marqueur sans son contenu, pour que vos autres appareils le suppriment aussi. Une réinitialisation des clés qui repart à vide supprime vos enregistrements synchronisés et votre historique. Supprimer votre compte les supprime immédiatement, avec vos clés et vos appareils ; vos modifications de la bibliothèque d'une équipe restent à l'équipe, sans votre nom. Les sauvegardes gardent des copies antérieures. |
| Team Library | Un élément supprimé garde sa dernière version pour sync. Suppression ordinaire d'équipe : bibliothèque effacée après 30 jours, restaurable avant. Suppression du compte du seul propriétaire : équipe/bibliothèque effacées immédiatement. Fin de licence sans effacement. |
| Liens partagés | Un lien reste jusqu'à sa date de fin ou jusqu'à sa révocation. Révoquer un résultat supprime ses lignes immédiatement, sauf si un signalement du lien est ouvert. Le reste, SQL compris, est supprimé après 7 jours. Un lien expiré est supprimé avec ses lignes 7 jours après son expiration. Un lien que nous retirons est supprimé après 180 jours. Les signalements sont supprimés avec leur lien. Supprimer le compte du créateur supprime le lien immédiatement. Les liens d'une équipe supprimée cessent immédiatement de fonctionner et sont supprimés avec l'équipe. Les sauvegardes gardent des copies antérieures. |
| Rapports des Mac OSMates | Un rapport par Mac, remplacé par chaque nouveau, avec l'heure de son arrivée. Supprimé quand un propriétaire ou administrateur de l'équipe retire le Mac ou désactive les rapports, quand son membre se déconnecte ou perd sa place, quand la formule de l'équipe n'inclut plus les rapports ou que le profil nomme une autre équipe, et quand le compte ou l'équipe est supprimé. Une trace de chaque suppression (ID de l'appareil et de l'équipe, motif et heure) reste sans limite de durée, pour qu'une restauration supprime de nouveau le rapport. Les sauvegardes gardent des copies antérieures. |
| Authentification | Liens/codes expirent après 15 minutes, effacés 7 jours plus tard. Sessions : 30 jours. Jetons : expirent 90 jours après usage, effacés 30 jours après. Tâches e-mail gardent le texte clair jusqu'au nettoyage : un jour après envoi ou 7 après abandon. |
| Newsletter | Nouvelles adresses non confirmées : 30 jours. Confirmées/migrées jusqu'à demande ou suppression du compte de cette adresse. Désinscription garde l'adresse marquée désinscrite. |
| Suppression d'envoi | Adresses rejetées/plaignantes et premières/dernières dates restent après suppression du compte/inscription pour bloquer l'envoi. Aucune limite. |
| Google Analytics | Données utilisateur/événement : 2 mois ; rapports standard totaux distincts |
| Cloudflare Web Analytics | Totaux des six derniers mois accessibles |
| Assistance | Crisp et boîte e-mail jusqu'à effacement, notamment sur demande. Aucune limite fixée. |
| Pro pour les élèves, étudiants et enseignants | Un document de l'établissement est supprimé lors de notre décision, ou 14 jours après son envoi si personne ne l'a examiné, et n'entre jamais dans les sauvegardes. Le dossier de décision (nom, établissement, rôle, tranche d'âge, hachage du numéro d'étudiant, empreinte du document, pays de la demande, consentement et décision) reste jusqu'à 12 mois après la fin de la Licence accordée, ou 12 mois après un refus, et est supprimé avec le compte. La tranche d'âge reste jusqu'à la suppression du compte. |
| Sauvegardes et archive | Aucune limite. Supprimer le compte ne les efface pas. L'ancienne base complète contient noms/e-mails, licences, commandes, équipes, noms d'appareils, abonnés, inscriptions bêta, e-mails, rapports d'usage et journaux de licence avec IP. L'ancienne base de comptes d'OSMates est supprimée 14 jours après le transfert de ses comptes ; une copie finale reste avec les sauvegardes. |

## Choix et droits {#rights}

Utilisez les interrupteurs, Cookie settings du site et désinscription. Retirer le consentement agit pour l'avenir sans invalider le passé. Les interrupteurs n'effacent rien et n'arrêtent pas l'analyse serveur. Dans [Settings du portail]({account}), exportez ou supprimez le compte ; cela ne couvre pas tous les dossiers conservés. L'export omet les données TablePro Sync, que détiennent vos appareils.

Selon votre résidence, demandez accès, correction, effacement, restriction, portabilité ou opposition à l'intérêt légitime. Aucun compte requis : écrivez via [contact](#controller). Nous pouvons demander des détails pour retrouver les dossiers, comme l'ID d'installation. N'envoyez jamais une clé de licence en clair par e-mail. Nous répondons sous un mois. Vous pouvez saisir votre autorité de protection des données. Les obligations légales peuvent limiter l'effacement.

### Droits régionaux {#regional-rights}

**Résidents de Californie.** Le California Consumer Privacy Act vous donne le droit de savoir quelles informations personnelles nous collectons, d’en demander la suppression, de refuser leur vente et de ne pas être traité différemment pour avoir exercé ces droits. Nous ne vendons pas d’informations personnelles.

## Enfants {#children}

Les comptes TablePro sont destinés aux personnes de 13 ans ou plus. Avant 18 ans, ou avant l'âge de la majorité là où vous vivez, l'un de vos parents ou votre tuteur légal doit donner son accord, comme l'indiquent les [conditions](/fr/terms#account). Pro pour les élèves, étudiants et enseignants demande d'abord votre tranche d'âge, ne garde que cette tranche, refuse toute personne de moins de 13 ans et n'accepte un document de l'établissement qu'à partir de 16 ans. Si vous pensez qu'un enfant de moins de 13 ans nous a donné des données personnelles, contactez-nous et nous les supprimerons.

## Sécurité {#security}

Nos services utilisent HTTPS. TablePro Sync chiffre tout ce qu'il synchronise, et Team Library chiffre les mots de passe, sur votre appareil avant qu'ils ne le quittent. Les comptes n'ont pas de mots de passe. Identifiants de connexion et jetons API d'équipe sont hachés, sauf la tâche e-mail temporaire en [conservation](#retention). L'accès est limité à {publisherName} et aux [destinataires](#sharing). Aucun système n'est parfaitement sûr. Signalez les failles via la [page sécurité](/fr/security#report).

## Modifications {#changes}

La date de mise à jour figure sur la page. Les versions antérieures restent dans l'[historique du dépôt web public]({webGithub}/commits/main/resources/data/legal/en/privacy.md). Nous actualisons avant un nouvel usage, avertissons directement lorsque la loi l'exige et recueillons à nouveau le consentement si nécessaire.
