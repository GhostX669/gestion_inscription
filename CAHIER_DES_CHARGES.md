# Cahier des charges

## 1. Contexte du projet
L'établissement d'enseignement supérieur souhaite moderniser et digitaliser la gestion des inscriptions académiques. Le système actuel est principalement manuel et dispersé entre plusieurs services. Le projet vise à proposer une plateforme web sécurisée pour les candidats, les étudiants et les personnels administratifs.

## 2. Objectifs généraux
- Fournir un portail en ligne pour la gestion complète des inscriptions académiques.
- Automatiser le suivi des dossiers et la communication entre étudiants et administration.
- Offrir des outils d'administration puissants pour gérer les structures pédagogiques et les inscriptions.
- Garantir un niveau de sécurité adapté aux données personnelles et académiques.

## 3. Acteurs principaux
- Étudiant / candidat
- Administrateur / gestionnaire
- Super administrateur
- Système (serveur web, base de données, génération de PDF)

## 4. Besoins métiers
### Besoins côté étudiant
- Créer un compte sécurisé.
- Se connecter et gérer sa session.
- Compléter et mettre à jour son profil personnel.
- Remplir un formulaire d'inscription académique.
- Choisir la faculté, le département, la promotion et l'année académique.
- Téléverser les pièces justificatives demandées.
- Consulter le statut de son dossier (en cours, validé, rejeté).
- Télécharger et imprimer sa fiche d'inscription.
- Modifier son dossier tant qu'il n'est pas validé.

### Besoins côté administration
- Consulter un tableau de bord global et des statistiques.
- Gérer les étudiants et leurs dossiers.
- Gérer les entités académiques : facultés, départements, promotions, années.
- Valider, rejeter ou archiver des inscriptions.
- Rechercher et filtrer les dossiers par critères multiples.
- Exporter des listes et des dossiers en PDF.
- Imprimer des listes d'inscrits.
- Suivre l'historique des actions et des notifications.

## 5. Fonctionnalités détaillées
### 5.1 Authentification
- Inscription d'un nouvel utilisateur.
- Connexion sécurisée.
- Déconnexion.
- Mot de passe oublié et réinitialisation.
- Changement de mot de passe.
- Gestion des rôles et des accès.

### 5.2 Gestion des profils étudiants
- Affichage du profil complet.
- Edition du profil personnel.
- Validation du profil avant inscription.
- Historique des modifications.

### 5.3 Gestion des inscriptions
- Formulaire d'inscription avec sélection de la faculté, du département, de la promotion et de l'année académique.
- Téléversement sécurisé de documents (PDF, JPG, PNG).
- Visualisation du statut de dossier.
- Possibilité de modifier les informations avant validation.
- Génération de fiche d'inscription imprimable.

### 5.4 Gestion académique
- Création, modification, suppression de facultés.
- Création, modification, suppression de départements.
- Création, modification, suppression de promotions.
- Gestion des années académiques.
- Association des départements aux facultés et des promotions aux départements.

### 5.5 Administration et reporting
- Tableau de bord avec indicateurs clés.
- Statistiques par faculté, département, promotion et année.
- Liste des dernières inscriptions.
- Recherche multicritère et filtrage.
- Export PDF des listes et inscriptions.
- Envoi de notifications internes.
- Journal d'activités.

### 5.6 Documents
- Upload sécurisé et validé côté serveur.
- Types autorisés : PDF, JPG, PNG.
- Prévisualisation des documents uploadés.
- Téléchargement et suppression.
- Stockage organisé dans `uploads/`.

## 6. Exigences techniques
### 6.1 Frontend
- HTML5 et CSS3.
- JavaScript Vanilla pour les interactions.
- Utilisation de Google Fonts : Poppins.
- Utilisation de Font Awesome pour les icônes.
- Graphiques Chart.js pour les statistiques.
- Design responsive pour mobile, tablette et desktop.
- Interface moderne avec sidebar, navbar, cards, tableaux et formulaires élégants.

### 6.2 Backend
- PHP 8 en mode procédural.
- Architecture claire avec séparation fonctionnelle des fichiers.
- Utilisation de PDO pour les accès à la base de données.
- Requêtes préparées pour toutes les requêtes.
- Contrôle d'accès par rôle utilisateur.
- Vérification des sessions.
- Protection contre les injections SQL et XSS.
- Validation stricte des fichiers uploadés.

### 6.3 Base de données
- Système de gestion : MySQL.
- Utilisation de PDO dans les scripts PHP.
- Tables principales : `utilisateurs`, `roles`, `etudiants`, `facultes`, `departements`, `promotions`, `annees_academiques`, `inscriptions`, `documents`, `notifications`, `journaux_activites`.
- Clés primaires et étrangères.
- Index sur les colonnes de recherche fréquente.
- Contraintes d'intégrité référentielle.

## 7. Contraintes de développement
- Interdit : Laravel, Symfony, React, Vue, Angular, Bootstrap, Tailwind CSS, jQuery.
- Tous les composants doivent être développés manuellement.
- Le code doit rester maintenable malgré le PHP procédural.
- L'interface doit rester professionnelle et accessible.
- Les ressources doivent être localisées dans l'arborescence prévue.

## 8. Architecture prévue
- `index.php` : page d'accueil publique et redirection.
- `login.php`, `register.php`, `forgot-password.php`, `reset-password.php`, `logout.php`.
- `config/` : paramètres de connexion et constantes.
- `includes/` : en-tête, footer, barre de navigation, sidebar, fonctions réutilisables, authentification.
- `admin/` : espace privé d'administration.
- `etudiant/` : espace privé étudiant.
- `actions/` : traitement des formulaires et actions métier.
- `assets/` : CSS, JS, images et polices.
- `uploads/` : documents uploadés.
- `database/` : script SQL et données de démonstration.
- `pdf/` : génération de PDF via DomPDF.

## 9. Livrables attendus
1. Cahier des charges complet.
2. Analyse des besoins.
3. Diagrammes UML.
4. Modèle Merise (MCD, MLD, MPD).
5. Script SQL complet.
6. Arborescence détaillée.
7. Développement fichier par fichier.
8. Code HTML.
9. Code CSS.
10. Code JavaScript.
11. Code PHP procédural.
12. Tests.
13. Corrections.
14. Optimisations.
15. Guide d'installation.
16. Documentation.
17. README.

## 10. Critères de réussite
- Application fonctionnelle pour les deux profils : étudiant et administration.
- Interface professionnelle, claire et responsive.
- Données sécurisées et cohérentes.
- Application prête à être présentée devant un jury universitaire.
- Code commenté, propre et conforme aux bonnes pratiques.

## 11. Validation
- Chaque étape doit être livrée séparément.
- Validation du cahier des charges avant passage à l'analyse des besoins.
- Test des fonctionnalités au fur et à mesure du développement.
- Ajustements documentés et appliqués.

## 12. Plan de livraison initial
- Étape 1 : Cahier des charges.
- Étape 2 : Analyse des besoins et cas d'utilisation.
- Étape 3 : Diagrammes UML et modèle Merise.
- Étape 4 : Script SQL et arborescence.
- Étape 5 : Développement des pages publiques et du système d'authentification.
- Étape 6 : Développement des espaces étudiant et administration.
- Étape 7 : Intégration des fichiers uploadés et de la génération PDF.
- Étape 8 : Tests, corrections et documentation.
