<?php
// Crée la base SQLite et quelques données : php database/init.php
$pdo1 = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo2 = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo3 = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo4 = new PDO('sqlite:' . __DIR__ . '/app.sqlite');


$pdo1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo3->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo4->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo1->exec('DROP TABLE IF EXISTS tracteur');
$pdo2->exec('DROP TABLE IF EXISTS chauffeur');
$pdo3->exec('DROP TABLE IF EXISTS interventions');
$pdo4->exec('DROP TABLE IF EXISTS salaire');

$pdo1->exec('CREATE TABLE tracteur (
    idTracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    numero TEXT
)');

$pdo2->exec('CREATE TABLE chauffeur (
    idChauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
)');

$pdo3->exec('CREATE TABLE interventions (
    idTracteur INETEGER NOT NULL,
    idChauffeur INTEGER NOT NULL,
    nomToerana TEXT,
    hectaresTravailles TEXT,
    dateDebut DATE,
    dateFin DATE,
    recette INTEGER,
    gasoil INTEGER
)');

$pdo4->exec('CREATE TABLE salaire (
    idChauffeur INTEGER ,
    salaire INTEGER,

)');

$st1 = $pdo1->prepare('INSERT INTO tracteur (numero) VALUES (?)');
foreach ([
    ['Rakoto', 'Andry', 'andry@example.mg', 'Promo 6'],
    ['Rabe', 'Mialy', 'mialy@example.mg', 'Promo 6'],
    ['Randria', 'Tiana', 'tiana@example.mg', 'Promo 5'],
    ['Razafy', 'Hery', 'hery@example.mg', 'Promo 6'],
] as $row) { $st1->execute($row); }


$st2 = $pdo2->prepare('INSERT INTO chauffeur (nom) VALUES (?)');
foreach ([
    ['Rakoto', 'Andry', 'andry@example.mg', 'Promo 6'],
    ['Rabe', 'Mialy', 'mialy@example.mg', 'Promo 6'],
    ['Randria', 'Tiana', 'tiana@example.mg', 'Promo 5'],
    ['Razafy', 'Hery', 'hery@example.mg', 'Promo 6'],
] as $row) { $st2->execute($row); }
$st3 = $pdo3->prepare('INSERT INTO interventions (idtracteur, idChauffeur, nomToerana, hectaresTravailles,dateDebut,dateFin,recette,gasoil) VALUES (?,?,?,?,?,?,?,?)');
foreach ([
    ['Rakoto', 'Andry', 'andry@example.mg', 'Promo 6'],
    ['Rabe', 'Mialy', 'mialy@example.mg', 'Promo 6'],
    ['Randria', 'Tiana', 'tiana@example.mg', 'Promo 5'],
    ['Razafy', 'Hery', 'hery@example.mg', 'Promo 6'],
] as $row) { $st1->execute($row); }
$st4 = $pdo4->prepare('INSERT INTO salaire (nom, prenom, email, promo) VALUES (?,?,?,?)');
foreach ([
    ['Rakoto', 'Andry', 'andry@example.mg', 'Promo 6'],
    ['Rabe', 'Mialy', 'mialy@example.mg', 'Promo 6'],
    ['Randria', 'Tiana', 'tiana@example.mg', 'Promo 5'],
    ['Razafy', 'Hery', 'hery@example.mg', 'Promo 6'],
] as $row) { $st1->execute($row); }

echo "Base créée : database/app.sqlite\n";
