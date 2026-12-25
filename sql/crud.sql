
use skillnest;

-- ====> Insert to an existed category
insert into courses(titre, description, formateur, 
    niveau, langue, duree_heures, prix, categorie_id)
    values('Introduction à MySQL','Apprendre les bases des bases de données relationnelles',
    'Ahmed Benali','débutant', 'fr', 12.5, 299.00, 1); 
    -- => id : 27


-- ====> Update
update courses set etat = "publié",
date_publication = CURDATE() where id = 27;

update courses set nb_inscrits = nb_inscrits + 1 where id = 27;

update courses set prix = prix * 0.8 where categorie_id = 1;

-- ---> Delete a courses which donesn't have category
delete from courses where categorie_id = null;

-- ==> 🔴 Trying to delete a category that has courses:
--  ERROR 1451 (23000) at line 1: Cannot delete or update a parent row: 
-- a foreign key constraint fails (`skillnest`.`courses`, CONSTRAINT `courses_ibfk_1` 
-- FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`))

-- ==> 🔴 Trying to insert a course with 0 in "duree_heures"
-- ERROR 3819 (HY000) at line 1: Check constraint 'chk_duree' is violated.:

-- ==> 🔴 Trying to insert an existing category name
-- ERROR 1062 (23000) at line 1: Duplicate entry 'Développement Web' for key 'categories.nom'
