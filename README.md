# Gestion des Inscriptions Académiques

## Vue d'ensemble
Ce projet est une application web de gestion des inscriptions académiques en PHP procédural, MySQL, HTML/CSS/JavaScript vanilla.

Le système gère deux types d'utilisateurs :
- Administrateur / Super administrateur
- Étudiant

Chaque utilisateur dispose de son espace dédié :
- **Admin** : gestion des étudiants, inscriptions, facultés, départements, promotions, années académiques, utilisateurs et statistiques.
- **Étudiant** : création de compte, inscription académique, téléversement de documents, suivi du dossier, consultation du profil et de l'historique.

## Architecture du projet

- `config/`
  - `config.php` : constantes d'application, configuration d'upload et URL.
  - `database.php` : connexion PDO MySQL.

- `includes/`
  - `functions.php` : fonctions utilitaires, redirections, flash messages, authentification et validation.
  - `auth.php` : gestion de session, login/logout, rôle d'utilisateur.
  - `header.php`, `footer.php`, `navbar.php`, `sidebar.php` : mise en page et navigation commune.

- `admin/`
  - Pages de gestion centralisées pour l'administration.
  - Exemples : `dashboard.php`, `etudiants.php`, `inscriptions.php`, `facultes.php`, `departements.php`, `promotions.php`, `annees.php`, `statistiques.php`, `utilisateurs.php`.

- `etudiant/`
  - Pages pour l'espace étudiant : `dashboard.php`, `inscription.php`, `documents.php`, `profil.php`, `historique.php`, `dossier.php`.

- `pdf/`
  - `inscription.php` : génération de fiche d'inscription en HTML ou PDF (si Dompdf installé).

- `database/`
  - `script.sql` : schéma de base de données complet.
  - `demo.sql` : données de démonstration et comptes de test.

- `uploads/` : stockage des fichiers téléversés par les étudiants.
- `assets/` : CSS et JavaScript front-end.
- `actions/` : dossier prévu pour les actions métier, actuellement vide.

## Fonctionnalités déjà implémentées

- Authentification utilisateur (login / enregistrement / réinitialisation de mot de passe).
- Espace étudiant : inscription, gestion du profil, upload de documents, consultation du dossier et de l'historique.
- Panneau admin : visualisation des entités et des listes de données.
- Statistiques de base via Chart.js sur la page admin.
- Gestion de la base de données et du modèle relationnel pour : rôles, utilisateurs, facultés, départements, promotions, années, étudiants, inscriptions, documents, notifications et journaux.
- Génération de fiche d'inscription en PDF/HTML.

## Ce qui reste à faire pour que le projet soit fini

### Priorité haute
- **Implémenter la plupart des actions métier dans `actions/`** pour séparer la logique de traitement du routage.
- **Ajouter les formulaires de modification et suppression** pour les entités admin : facultés, départements, promotions, années académiques, étudiants, utilisateurs.
- **Compléter la gestion des inscriptions côté admin** avec commentaire et validation/rejet en masse.
- **Configurer un vrai envoi d'email** pour les réinitialisations de mot de passe et notifications.
- **Installer et configurer Dompdf** via Composer pour générer les PDF correctement.

### Priorité moyenne
- **Améliorer le flux d'inscription étudiant** : choix dépendants faculté → département → promotion, validation côté client/serveur.
- **Ajouter des notifications** et historique d'activité utilisable dans l'interface.
- **Gérer les permissions plus finement** (super administrateur vs administrateur) avec des interfaces séparées.
- **Sécuriser les uploads** : vérifier davantage le type MIME, empêcher l'accès direct aux fichiers non autorisés.
- **Ajouter des logs d'accès** et journaux d'activités plus complets.

### Optionnel / UX
- **Améliorer l'interface utilisateur** avec un style plus abouti et un design responsive.
- **Ajouter une page d'accueil publique plus complète** et des instructions d'utilisation.
- **Ajouter des tests unitaires / fonctionnels** pour les flux critiques.
- **Créer un guide d'installation** et un script d'initialisation automatique.

## Comptes de démonstration

- superadmin@universite.local / `SuperAdmin123!`
- admin@universite.local / `Admin123!`
- etudiant@universite.local / `Etudiant123!`

## Notes d'installation

1. Importer `database/script.sql` puis `database/demo.sql` dans MySQL.
2. Mettre à jour `config/database.php` avec les identifiants de connexion.
3. Vérifier que le dossier `uploads/documents/` est accessible en écriture.
4. Installer Composer si nécessaire puis `composer require dompdf/dompdf` pour activer la génération PDF.
5. Lancer le projet via un serveur local configuré sur `http://localhost/gestion-inscriptions`.

---

Ce fichier résume l'application actuelle et liste les tâches restantes pour la finaliser complètement.