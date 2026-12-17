CREATE DATABASE cooperative;
USE cooperative;


CREATE TABLE chauffeurs (
    idChauffeur INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(10)
);

CREATE TABLE tracteur (
    idTracteur INT PRIMARY KEY AUTO_INCREMENT,
    numero VARCHAR(10)
);

CREATE TABLE interventions (
    idTracteur INT,
    idChauffeur INT,
    nomToerana VARCHAR(20),
    hectaresTravailles INT,
    date_debut DATE,
    date_fin DATE,
    recette INT,
    gasoil INT
);

CREATE TABLE salaire (
    idChauffeur INT,
    salaire INT
);