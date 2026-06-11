-- Active: 1775486230516@@127.0.0.1@3306@Importation
create table niveaux(
    id      INT PRIMARY KEY AUTO_INCREMENT,
    niveau VARCHAR(20) UNIQUE
);
create table filieres(
    id          INT PRIMARY KEY AUTO_INCREMENT,
    filiere     VARCHAR(50) UNIQUE,
    idNiveau    INT,

    Foreign Key (idNiveau) REFERENCES niveaux(id)
);
create table etudiants(
    id          int PRIMARY KEY AUTO_INCREMENT,
    matricule   VARCHAR(10) UNIQUE,
    nom         VARCHAR(100),
    prenom      VARCHAR(100),
    email       VARCHAR(100),
    idFiliere   INT,

    Foreign Key (idFiliere) REFERENCES filieres(id)
);