-- Données de démonstration pour l'application Gestion des Inscriptions
USE gestion_inscriptions;

INSERT INTO utilisateurs (role_id, email, mot_de_passe, nom, prenom, telephone, adresse, statut) VALUES
(1, 'superadmin@universite.local', '$2y$10$51rJjyEJixdjW7fYD78Hz.oalztuWr/WbZI8Ib9P9uwVLY/8WuKm2', 'Super', 'Admin', '0600000001', 'Siège administratif', 'Actif'),
(2, 'admin@universite.local', '$2y$10$fBdEUi0wdKN43TfBmxpiL.9CALTp2uKUSEqIYAr6Fqktpf.buolvC', 'Admin', 'Site', '0600000002', 'Service gestion', 'Actif'),
(3, 'etudiant@universite.local', '$2y$10$vvFuu.T/KdSZrWMvyOsL8eYXpyqnzrHFmPtSwCpGOd18H0etGoOue', 'Etudiant', 'Demo', '0600000003', 'Résidence Demo', 'Actif');

INSERT INTO etudiants (utilisateur_id, matricule, cin, nationalite, telephone, adresse, niveau, statut_inscription) VALUES
((SELECT id FROM utilisateurs WHERE email = 'etudiant@universite.local'), 'ETU2026001', 'CIN123456', 'Marocaine', '0600000003', 'Résidence Demo', 'Licence 1 Informatique', 'En cours');

INSERT INTO inscriptions (etudiant_id, faculte_id, departement_id, promotion_id, annee_academique_id, statut, commentaire_admin) VALUES
((SELECT id FROM etudiants WHERE matricule = 'ETU2026001'), 1, 1, 1, 1, 'En cours', 'Dossier en attente de validation.');

INSERT INTO documents (inscription_id, etudiant_id, type_document, nom_fichier_original, chemin_fichier, format_fichier, taille_octets, statut) VALUES
((SELECT id FROM inscriptions WHERE etudiant_id = (SELECT id FROM etudiants WHERE matricule = 'ETU2026001')), (SELECT id FROM etudiants WHERE matricule = 'ETU2026001'), 'Carte d\'identité', 'cin_demo.pdf', 'cin_demo.pdf', 'pdf', 245678, 'Téléversé');
