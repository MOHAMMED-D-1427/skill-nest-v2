# Skill Nest V2

## About

It's the version two of Skill Nest with GUI and PHP integration to use MySQL database.  

## Features

- Create the database
- Create tables
- Define constraints for columns
- Seed the database
- DDL, DQL and DML
- GUI
- Show courses
- Feltering by category
- Sign in/up page
- Apprentice/Admin space

### Diagrams
- ERD
- UML(Use Case Diagram)

### Files role
1. **schema.sq**l to create the tables structures and columns constraints
2. **seed.sq**l to fill the tables
3. **queries.sq**l multi-tables queries 

### Database table
- `courses` table
- `categories` table
- `users` table
- `lessons` table
- `enrollments` table

### Requirements

- Docker

### Installation

```bash
docker compose up -d --build
```

### Project Structure

```
skillnest-v2/
├── docker-compose.yml      # fourni par le guide 
├── Dockerfile              # fourni par le guide 
├── sql/
│ ├── schema.sql            # les 5 tables 
│ ├── seed.sql              # les données 
│ ├── errors.sql            # les erreurs provoquées et expliquées
│ └── queries.sql           # es requêtes multi-tables 
├── src/                    # les pages PHP 
│ ├── config/database.php
│ ├── includes/             # en-tête et pied de page communs
│ └── admin/
├── docs/                   # cas d'utilisation, ERD, captures
└── README.md
```

### Tech Stack

![MySQL](https://img.shields.io/badge/mysql-110ced?style=for-the-badge&logo=mysql&logoColor=white)
![PHP](https://img.shields.io/badge/php-6520df?style=for-the-badge&logo=php&logoColor=white)
![Docker](https://img.shields.io/badge/docker-2039df?style=for-the-badge&logo=docker&logoColor=white)
![HTML](https://img.shields.io/badge/html-df5702?style=for-the-badge&logo=html&logoColor=white)
![CSS](https://img.shields.io/badge/css-1a87d2?style=for-the-badge&logo=css&logoColor=white)


## Author

**Mohammed Darkaoui**
GitHub: [@MOHAMMED-D-1427](https://github.com/MOHAMMED-D-1427)






