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



-- ################################################ V2

-- 1- En tant qu'apprenant, je veux voir les cours publiés avec 
-- le nom de leur catégorie, les leçons d'un cours dans l'ordre 
-- et la liste de mes cours avec ma progression, afin de suivre 
-- ma formation (INNER JOIN sur 2 puis 3 tables, ORDER BY).


select c.id,c.titre,c.niveau,c.formateur,c.etat, cat.nom as nom_categorie
from courses c join categories cat on c.categorie_id=cat.id  where c.etat = "publié";


select c.id, c.titre as titre_cours, l.titre as titre_lessons 
from courses c join lessons l on c.id=l.cours_id order by c.titre;


select c.id, u.nom as nom_apprenant, c.titre, c.niveau, c.formateur, c.etat, e.progression from courses c 
join enrollments e on c.id = e.cours_id join users u on u.id = e.user_id;


-- 2- En tant que membre de l'équipe, je veux le nombre d'inscrits par cours
--  (0 compris), la durée totale des leçons de chaque cours et les apprenants 
--  inscrits à au moins 2 cours, afin de mesurer 
--  l'activité (LEFT JOIN, COUNT, SUM, GROUP BY, HAVING).

select c.id, c.titre, count(*) as num_inscrits, 
sum(l.duree_minutes) as duree_total from 
courses c join enrollments e on c.id=e.cours_id join users u 
on u.id=e.user_id join lessons l on c.id=l.cours_id group by c.id;

select u.id, u.nom, count(c.id) as il_courses from users u join enrollments e on
u.id = e.user_id join courses c on c.id = e.cours_id group by u.id having count(c.id) >= 2;


-- 3- En tant que concepteur, je vais comparer la colonne students_count 
-- de la V1 au nombre réel d'inscriptions, afin de comprendre pourquoi
--  une même information ne doit être stockée qu'à un seul endroit 
--  (normalisation, explication dans le README).







