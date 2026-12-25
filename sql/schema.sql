SET NAMES utf8mb4;

drop database if exists skillnest;
create database skillnest;
use skillnest;


create table categories(
    id int primary key auto_increment,
    nom varchar(30) unique not null,
    description text,
    date_creation DATE not null default (current_date)
);


create table courses(
    id int primary key auto_increment,
    titre varchar(150) not null,
    description text,
    formateur varchar(100) not null,
    niveau varchar(20) not null,
    langue varchar(2) not null default "fr",
    duree_heures decimal(5,2) not null,
    prix decimal(8,2) not null default 0,
    -- note decimal(2,1) null,
    -- nb_inscrits int not null default 0,
    -- etat varchar(10) not null default 'brouillon',
    -- date_publication date null,
    categorie_id int null,
    -- foreign key (categorie_id) references categories(id),
    constraint chk_lang check (langue in ("fr", "ar", "en")),
    constraint chk_duree check (duree_heures > 0)
);

alter table courses 
    add column note decimal(2,1) null,
    add column nb_inscrits int not null default 0,
    add column etat varchar(10) not null default 'brouillon',
    add column date_publication date null;

alter table courses 
    add constraint chk_prix check (prix >= 0),
    add constraint chk_note check (note between 0 and 5),
    add constraint chk_nb_insc check (nb_inscrits >= 0),
    add constraint chk_etat check (etat in ("publié", "brouillon"));


alter table courses 
    add constraint fk_course_categorie 
    foreign key (categorie_id)
    references categories(id)
   on delete restrict
    on update cascade;



-- ========================================= V2

-- 1. users
create table users (
  id int AUTO_INCREMENT primary key,
  nom varchar(100) not null,
  email varchar(150) not null unique,
  mot_de_passe varchar(255) not null,
  role enum('apprenant', 'admin') not null default 'apprenant',
  date_creation datetime not null default CURRENT_TIMESTAMP 
);

-- 2. lessons
create table lessons (
  id int AUTO_INCREMENT primary key,
  cours_id int not null,
  titre varchar(150) not null,
  position int not null,
  duree_minutes int not null,
  constraint chk_lessons_position check (position > 0),
  constraint chk_lessons_duree check (duree_minutes > 0),
  constraint uq_lessons_cours_position unique (cours_id, position),
  constraint fk_lessons_cours foreign key (cours_id)
    references courses(id)
   on delete cascade
);

-- 3. enrollments
create table enrollments (
  id int AUTO_INCREMENT primary key,
  user_id int not null,
  cours_id int not null,
  date_inscription DATE not null default (CURRENT_DATE),
  progression int not null default 0,
  constraint chk_enrollments_progression check (progression between 0 and 100),
  constraint uq_enrollments_user_cours unique (user_id, cours_id),
  constraint fk_enrollments_user foreign key (user_id)
    references users(id),
  constraint fk_enrollments_cours foreign key (cours_id)
    references courses(id)
   on delete RESTRICT
);




show tables;
describe courses;









