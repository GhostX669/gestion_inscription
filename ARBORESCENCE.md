# Arborescence détaillée du projet

gestion-inscriptions/

- index.php
- login.php
- register.php
- forgot-password.php
- reset-password.php
- logout.php

- config/
  - database.php
  - config.php

- includes/
  - header.php
  - navbar.php
  - sidebar.php
  - footer.php
  - functions.php
  - auth.php
  - messages.php
  - pagination.php

- admin/
  - dashboard.php
  - etudiants.php
  - inscriptions.php
  - facultes.php
  - departements.php
  - promotions.php
  - annees.php
  - utilisateurs.php
  - statistiques.php
  - profil.php
  - notifications.php

- etudiant/
  - dashboard.php
  - inscription.php
  - documents.php
  - profil.php
  - historique.php
  - dossier.php

- actions/
  - login.php
  - register.php
  - logout.php
  - forgot_password.php
  - reset_password.php
  - ajouter_etudiant.php
  - modifier_etudiant.php
  - supprimer_etudiant.php
  - valider_inscription.php
  - rejeter_inscription.php
  - upload_document.php
  - supprimer_document.php
  - modifier_profil.php
  - changer_mot_de_passe.php

- uploads/
  - documents/

- assets/
  - css/
    - style.css
    - admin.css
    - etudiant.css
  - js/
    - main.js
    - admin.js
    - etudiant.js
  - images/
    - logo.png
    - banner.jpg
  - icons/

- database/
  - script.sql
  - demo.sql

- pdf/
  - inscription.php


## Notes
- `config/database.php` contiendra la connexion PDO à MySQL.
- `includes/auth.php` gérera le contrôle de session et l’autorisation par rôle.
- `admin/` contient tous les écrans réservés à l’administration.
- `etudiant/` contient tous les écrans réservés aux étudiants.
- `actions/` contiendra la logique de traitement des formulaires et des actions métiers.
- `uploads/documents/` stocke les pièces justificatives envoyées par les étudiants.
- `pdf/` contiendra les scripts de génération de PDF via DomPDF.
