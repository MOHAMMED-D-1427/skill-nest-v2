
SET NAMES utf8mb4;

use skillnest;

-- ================================== v2



INSERT INTO categories (nom, description, date_creation) values
('Web', 'Développement frontend, backend et architecture web', '2026-01-10'),
('Bases de données', 'Modélisation relationnelle, SQL et optimisation', '2026-01-12'),
('DevOps', 'Conteneurisation, CI/CD et administration système', '2026-01-15');


-- ----------------------------
-- 'Admin@2026!'
-- 'Apprenant@2026!'

INSERT INTO users (nom, email, mot_de_passe, role, date_creation) values
('Admin Principal', 'admin@plateforme.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-02-01 09:00:00'),
('Youssef Benali', 'youssef.benali@example.local', '$2y$10$eImG7h1v6k9z8x2c4v6b8u0n2m4q6w8e0r2t4y6u8i0o2p4a6s8d', 'apprenant', '2026-02-02 10:15:00'),
('Salma El Idrissi', 'salma.elidrissi@example.local', '$2y$10$eImG7h1v6k9z8x2c4v6b8u0n2m4q6w8e0r2t4y6u8i0o2p4a6s8d', 'apprenant', '2026-02-02 11:00:00'),
('Mehdi Alaoui', 'mehdi.alaoui@example.local', '$2y$10$eImG7h1v6k9z8x2c4v6b8u0n2m4q6w8e0r2t4y6u8i0o2p4a6s8d', 'apprenant', '2026-02-03 08:30:00'),
('Imane Tazi', 'imane.tazi@example.local', '$2y$10$eImG7h1v6k9z8x2c4v6b8u0n2m4q6w8e0r2t4y6u8i0o2p4a6s8d', 'apprenant', '2026-02-03 14:20:00'),
('Othmane Mansouri', 'othmane.mansouri@example.local', '$2y$10$eImG7h1v6k9z8x2c4v6b8u0n2m4q6w8e0r2t4y6u8i0o2p4a6s8d', 'apprenant', '2026-02-04 16:45:00'),
('Kenza Berrada', 'kenza.berrada@example.local', '$2y$10$eImG7h1v6k9z8x2c4v6b8u0n2m4q6w8e0r2t4y6u8i0o2p4a6s8d', 'apprenant', '2026-02-05 09:10:00'),
('Anas Chraibi', 'anas.chraibi@example.local', '$2y$10$eImG7h1v6k9z8x2c4v6b8u0n2m4q6w8e0r2t4y6u8i0o2p4a6s8d', 'apprenant', '2026-02-05 12:05:00'),
('Hajar Fassi', 'hajar.fassi@example.local', '$2y$10$eImG7h1v6k9z8x2c4v6b8u0n2m4q6w8e0r2t4y6u8i0o2p4a6s8d', 'apprenant', '2026-02-06 15:50:00');


-- ----------------------------

INSERT INTO courses (
    titre, description, formateur, niveau, langue,
    duree_heures, prix, note, nb_inscrits, etat, date_publication, categorie_id) values
('PHP 8 & PDO Fondamentaux', 'Bases du backend PHP et requêtes préparées.', 'Karim Naciri', 'debutant', 'fr', 12.50, 199.00, 4.7, 4, 'publié', '2026-02-10', 1),
('MySQL Avancé & Indexation', 'Index, plans d exécution, transactions et contraintes.', 'Nadia Rami', 'intermediaire', 'fr', 10.00, 249.00, 4.8, 4, 'publié', '2026-02-12', 2),
('API REST avec Symfony', 'Architecture propre, sécurité JWT et tests.', 'Karim Naciri', 'avance', 'fr', 18.00, 399.00, 4.6, 3, 'publié', '2026-02-15', 1),
('Docker pour Développeurs', 'Images, réseaux, volumes et Docker Compose.', 'Tariq Zahra', 'intermediaire', 'fr', 8.50, 179.00, 4.5, 4, 'publié', '2026-02-18', 3),
('Modélisation MERISE & UML', 'Concevoir un MCD/MLD fiable avant le code.', 'Nadia Rami', 'debutant', 'fr', 6.00, 129.00, 4.4, 3, 'publié', '2026-02-20', 2),
('CI/CD avec GitHub Actions', 'Automatiser lint, tests et déploiements.', 'Tariq Zahra', 'avance', 'fr', 7.50, 219.00, 4.9, 2, 'brouillon', '2026-02-22', 3);


-- ----------------------------

insert into lessons (cours_id, titre, position, duree_minutes) value
-- Cours 1
(1, 'Installation et environnement PHP', 1, 25),
(1, 'Variables, tableaux et fonctions', 2, 40),
(1, 'Connexion sécurisée avec PDO', 3, 50),
-- Cours 2
(2, 'Types de données et clés', 1, 30),
(2, 'Index B-Tree et EXPLAIN', 2, 45),
(2, 'Transactions et niveaux d isolation', 3, 40),
-- Cours 3
(3, 'Routing et contrôleurs JSON', 1, 35),
(3, 'Validation et gestion d erreurs', 2, 45),
(3, 'Authentification et rôles', 3, 55),
-- Cours 4
(4, 'Premier Dockerfile', 1, 25),
(4, 'Volumes et persistance MySQL', 2, 35),
(4, 'Orchestration avec Compose', 3, 40),
-- Cours 5
(5, 'Entités, associations et cardinalités', 1, 30),
(5, 'Passage du MCD au MLD', 2, 35),
(5, 'Normalisation jusqu à la 3FN', 3, 30),
-- Cours 6
(6, 'Structure d un workflow YAML', 1, 20),
(6, 'Exécution des tests automatisés', 2, 35),
(6, 'Déploiement sécurisé par secrets', 3, 40);


-- ----------------------------

insert into enrollments (user_id, cours_id, date_inscription, progression) value
(2, 1, '2026-03-01', 100),(2, 2, '2026-03-02', 60),(2, 4, '2026-03-03', 20),
(3, 1, '2026-03-01', 80),(3, 2, '2026-03-04', 45),(3, 5, '2026-03-05', 10),(4, 1, '2026-03-02', 50),
(4, 3, '2026-03-06', 30),(4, 4, '2026-03-07', 75),(5, 2, '2026-03-03', 90),(5, 3, '2026-03-08', 15),
(5, 6, '2026-03-09', 0),(6, 1, '2026-03-04', 100),(6, 4, '2026-03-10', 40),(6, 5, '2026-03-11', 25),
(7, 2, '2026-03-05', 70),(7, 3, '2026-03-12', 55),(8, 4, '2026-03-06', 85),
(8, 5, '2026-03-13', 35),(9, 6, '2026-03-14', 5);




-- ---------------------------

-- =========================== Duplicataed Error
-- insert into enrollments (user_id, cours_id, date_inscription, progression)
-- values (2, 1, '2026-03-15', 0);

-- MySQL Error (1062): Duplicate entry '2-1' 
-- for key 'enrollments.uq_enrollments_user_cours'

-- -- =========================== Progress constraint Error
-- insert into enrollments (user_id, cours_id, date_inscription, progression)
-- values (9, 1, '2026-03-15', 120);

-- MySQL Error (3819): Check constraint 'chk_enrollments_progression' is violated.









