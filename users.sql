DROP DATABASE IF EXISTS utilisateurs;
CREATE DATABASE utilisateurs;
USE utilisateurs;

CREATE TABLE Utilisateurs (
    idusers int(5) not null auto_increment,
    nom varchar(50),
    prenom varchar(50),
    email varchar(50),
    adresse varchar(100),
    tel varchar(10),
    mdp varchar(255),
    PRIMARY KEY (idusers),
    UNIQUE KEY (email)
);