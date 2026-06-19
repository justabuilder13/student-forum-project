-- ============================================================
-- Donnees de test (optionnel)
-- ------------------------------------------------------------
-- A executer APRES forum_maisonneuve.sql.
-- Permet de tester rapidement le forum et de prendre les
-- captures d'ecran sans avoir a tout creer a la main.
--
-- Comptes de test : etudiant1 / etudiant2
-- Mot de passe (les deux) : Test1234
-- ============================================================

USE forum_maisonneuve;

-- Utilisateurs de test (mots de passe haches avec password_hash)
INSERT INTO utilisateur (nom, nom_utilisateur, mot_de_passe, date_naissance) VALUES
('Alex Tremblay',  'etudiant1', '$2y$10$OoWq1wBvj1eZwzabLbrmLu.3Y7v.yZ254ljErAXYtRnxz8dFSybe2', '2003-05-12'),
('Camille Roy',    'etudiant2', '$2y$10$OoWq1wBvj1eZwzabLbrmLu.3Y7v.yZ254ljErAXYtRnxz8dFSybe2', '2002-11-30');

-- Articles de test
INSERT INTO forum (titre, article, id_utilisateur) VALUES
('Bienvenue sur le forum', 'Salut tout le monde ! Premier article sur le forum etudiant de Maisonneuve. N hesitez pas a publier vos questions sur le cours de Web dynamique.', 1),
('Question sur les requetes preparees', 'Est-ce que quelqu un peut expliquer la difference entre bind_param avec s et i ? Je veux bien comprendre avant l examen.', 2),
('Astuce CSS', 'Petit rappel : pensez a utiliser box-sizing border-box pour eviter les surprises avec le padding sur la largeur des elements.', 1);
