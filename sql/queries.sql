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

