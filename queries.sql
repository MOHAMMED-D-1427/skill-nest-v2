use skillnest;

-- ========================= Day 4

select titre, formateur, prix from categories;

update courses set etat = "publié", date_publication = CURDATE() where id = 27;


select * from courses where titre like "%Javascript%" and prix >= 100 and prix <= 300 and langue in ("en", "ar");


select * from courses where note is not null order by date_publication desc, note desc  limit 5;

select distinct formateur from courses;

select * from courses where note is null;


-- =============================== Day 5

-- ----> 1
select count(etat="publié") as nb_courses_publie, avg(prix) 
    as prix_avr from courses where prix > 0;

select max(prix) as plus_haut, min(prix) as plus_bas from courses;

select sum(nb_inscrits) as total_inscrits, 
    sum(nb_inscrits)*sum(prix) as chiffre_d_affaires from courses;

-- ------> 2

select niveau, count(*) as num_cours from courses group by niveau;

select formateur, sum(nb_inscrits) as num_inscrits 
from courses group by formateur order by sum(nb_inscrits) desc;

select formateur, count(*) as num_cours from courses 
group by formateur having count(*) >= 3; 


-- ========================================= V2

-- 1. users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('apprenant', 'admin') NOT NULL DEFAULT 'apprenant',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 2. lessons
CREATE TABLE lessons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cours_id INT NOT NULL,
  titre VARCHAR(150) NOT NULL,
  position INT NOT NULL,
  duree_minutes INT NOT NULL,
  CONSTRAINT chk_lessons_position CHECK (position > 0),
  CONSTRAINT chk_lessons_duree CHECK (duree_minutes > 0),
  CONSTRAINT uq_lessons_cours_position UNIQUE (cours_id, position),
  CONSTRAINT fk_lessons_cours FOREIGN KEY (cours_id)
    REFERENCES cours(id)
    ON DELETE CASCADE
);

-- 3. enrollments
CREATE TABLE enrollments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  cours_id INT NOT NULL,
  date_inscription DATE NOT NULL DEFAULT (CURRENT_DATE),
  progression INT NOT NULL DEFAULT 0,
  CONSTRAINT chk_enrollments_progression CHECK (progression BETWEEN 0 AND 100),
  CONSTRAINT uq_enrollments_user_cours UNIQUE (user_id, cours_id),
  CONSTRAINT fk_enrollments_user FOREIGN KEY (user_id)
    REFERENCES users(id),
  CONSTRAINT fk_enrollments_cours FOREIGN KEY (cours_id)
    REFERENCES cours(id)
    ON DELETE RESTRICT
);


