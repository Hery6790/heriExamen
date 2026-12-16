<?php

// Crée la base SQLite et quelques données : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON;');

$pdo->exec('DROP TABLE IF EXISTS interventions');
$pdo->exec('DROP TABLE IF EXISTS salaire');
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('DROP TABLE IF EXISTS tracteur');

$pdo->exec('CREATE TABLE tracteur (
    idTracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    numero TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE chauffeur (
    idChauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE interventions (
    idIntervention INTEGER PRIMARY KEY AUTOINCREMENT,
    idTracteur INTEGER NOT NULL,
    idChauffeur INTEGER NOT NULL,
    nomToerana TEXT,
    hectaresTravailles REAL,
    dateDebut TEXT,
    dateFin TEXT,
    recette INTEGER,
    gasoil INTEGER,
    FOREIGN KEY (idTracteur) REFERENCES tracteur(idTracteur),
    FOREIGN KEY (idChauffeur) REFERENCES chauffeur(idChauffeur)
)');

$pdo->exec('CREATE TABLE salaire (
    idSalaire INTEGER PRIMARY KEY AUTOINCREMENT,
    idChauffeur INTEGER NOT NULL,
    salaire INTEGER NOT NULL,
    FOREIGN KEY (idChauffeur) REFERENCES chauffeur(idChauffeur)
)');

$st = $pdo->prepare('INSERT INTO tracteur (numero) VALUES (?)');
foreach ([
    ['NB-01'],
    ['NB-02'],
    ['NB-03'],
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('INSERT INTO chauffeur (nom) VALUES (?)');
foreach ([
    ['Rakoto'],
    ['Rabe'],
    ['Randria'],
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('
    INSERT INTO interventions (
        idTracteur, idChauffeur, nomToerana, hectaresTravailles, dateDebut, dateFin, recette, gasoil
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
');
foreach ([
    [1, 1, 'Antsirabe', 4, '2026-12-01', '2026-12-02', 450000, 80000],
    [2, 2, 'Miarinarivo', 3, '2026-12-03', '2026-12-03', 300000, 55000],
    [1, 3, 'Tamatavy', 6, '2026-12-05', '2026-12-06', 620000, 110000],
] as $row) {
    $st->execute($row);
}

$st = $pdo->prepare('INSERT INTO salaire (idChauffeur, salaire) VALUES (?, ?)');
foreach ([
    [1, 350000],
    [2, 320000],
    [3, 340000],
] as $row) {
    $st->execute($row);
}

echo "Base créée : database/app.sqlite\n";