 LabGenius Simulateur de Laboratoire de Synthèse Génétique

Projet réalisé par :BATANTOU Messie  
Groupe  :en solo
Date : 26 Février 2026  
Formateur :Mr Webster Sturgis MITHOU MBENGA



    DESCRIPTION DU PROJET

LabGenius est une application web qui simule le travail dans un laboratoire de synthèse génétique. 
L'idée c'est de permettre aux étudiants ou investisseurs de comprendre comment on manipule 
l'ADN de façon interactive.

L'utilisateur peut :
- Visualiser des séquences d'ADN sous forme de blocs colorés
- Faire des mutations aléatoires
- Calculer des brins complémentaires
- Transcrire l'ADN en ARN
- Sauvegarder ses séquences favorites
- Simuler une synthèse avec barre de progression



      INSTALLATION ET UTILISATION DE L'APPLICATION


- Un serveur PHP (WAMP, XAMPP, MAMP ?LARAGON ou un serveur en lignes)
- Un navigateur web moderne (Chrome, Firefox, edge ou autres.)


        LES ETAPES
1. Télécharger tous les fichiers du projet
2. Les placer dans le dossier de votre serveur web (ex: `WWW` pour Laragon)
3. Ouvrir le navigateur et aller à : `http://localhost/LABGENIUS/` (ou le nom de votre dossier)
4. La page d'accueil s'affiche normalement

> NB: Pas besoin de base de données, on utilise PHP sessions et localStorage pour stocker les données.



    FONCTIONNALITES

    Page d'accueil - Dashboard
- Hero section avec image de fond (ADN)
- Cartes de statistiques (séquences, synthèses, mutations, favoris)
- Journal du laboratoire avec entrées simulées
- Affichage de la dernière séquence analysée
- Mode sombre/clair bouton dans la navbar
- *Technologies Utilisées HTML5  Structure de l'application CSS3 et javascript 


               Séquenceur 
- Saisie de séquences ADN
- Affichage en blocs colorés (A=rouge, T=bleu, G=jaune, C=vert)
- Boutons :
  - Charger une séquence
  - Calculer le brin complémentaire
  - Muter aléatoirement une base
  - Copier la séquence
  - Ajouter aux favoris
- Métadonnées (longueur, %GC, extrait ARN)


           Machine de Synthèse
- Simulation de synthèse avec barre de progression animée
- Calcul du taux de réussite basé sur la longueur et le %GC
- Rapport détaillé à la fin (brin complémentaire, stats)

             Bibliothèque 
- Liste de gènes pré-enregistrés (GFP, résistance ampicilline, ...)
- Clic sur un gène pour voir les détails
- Boutons copier et favori pour chaque gène
- Chargement d'un gène dans le séquenceur



               Login
- Page de connexion 
- Vérification simple (admin/labgenius)
- Redirection vers l'accueil


### Mode sombre/clair
- Bascule avec icône dans la navbar
- Sauvegarde du choix dans localStorage



      Choix de conception et qualité logicielle

             Architecture
J'ai essayé de bien séparer les choses :
- PHP : la logique métier dans `functions/dna_functions.php`

- HTML: la structure dans les fichiers .php
- CSS: tout le style dans `assets/css/style.css`

- **JavaScript** : 
  - `app.js` pour l'initialisation
  - `dna.js` pour les fonctions ADN côté client (pas encore fait)
  - `storage.js` pour la gestion localStorage (pas encore fait)

          Principe DRY
J'ai factorisé les fonctions qui reviennent souvent :
- `verifier_sequence()` pour la validation
- `complementaire()` pour le calcul du brin
- Les constantes `BASES_VALIDES` et `MAP_COMPLEMENT` pour éviter les répétitions

### Robustesse
- Validation des entrées utilisateur (uniquement A,T,G,C)
- Messages d'erreur si séquence invalide
- Gestion des cas limites (séquence vide, localStorage vide)
- Désactivation des boutons pendant les opérations longues

### Nommage
J'ai essayé d'utiliser des noms explicites en français/anglais :
- `verifier_sequence` (plutôt que `check`)
- `complementaire` (plutôt que `comp`)
- `BASES_VALIDES` (constante)

### Expérience utilisateur
- Retour visuel immédiat (blocs colorés)
- Barre de progression animée
- Messages de confirmation/copie
- Design responsive (ordinateur et tablette)
- Thème sombre/clair



##  Structure du projet

LABGENIUS/
│
 ── assets/ 
│ ├── css/
│ │ └── style.css = Tout le style
│ ├── img/
│ │ └── logo.png = Logo 
│ └── js/
│ └── app.js  JavaScript 
│
├── functions/ = Fonctions PHP
│ ├── dna_functions.php = Manipulation 
│ └── favoris.php = Gestion des favoris 
│
├── includes/ 
│ ├── footer.php 
│ ├── header.php 
│ └── conf.php 
│
├── index.php = Dashboard
├── sequenceur.php = Séquenceur ADN
├── synthese.php = Machine de synthèse
├── bibliotheque.php = Bibliothèque de gènes + favoris
├── carnet.php = Carnet de notes (bonus)
├── login.php = Authentification
└── README.md = Documentation




     Difficultés rencontrées

 -les chemin en php  au debout je ne comprenais pa s grand chose
 - le js entier
 - la mutation aléatoire
- le design 
en somme j'ai eu beaucoup de difficulté



## Améliorations possibles 

-  Visualisation plus graphique (cercles au lieu de blocs)
-  Vraie base de données au lieu des sessions
- Plus de gènes dans la bibliothèque
- Historique des mutations
-  Export des séquences en fichier texte
-  Animations plus poussées
- refaire le js

J'AI  fais DE MON MIEUX le stricte 
minimun mais veridictement pour le 

