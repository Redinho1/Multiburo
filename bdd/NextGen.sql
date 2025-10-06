-- Droit d'utilisateur sur les tables
GRANT ALL 
ON /* {BDD}.{table} (* = tout)*/
TO /* '{user}'@'{IP}' */
-- je sais pas a quoi sa sert (WITH GRANT OPTION;)

-- Création de l'utilisateur administrateur
CREATE USER 'admin'@'localhost'
IDENTIFIED BY 'Soleil@';
-- Droit administrateur sur toute les bases de données
GRANT ALL ON *.* TO 'admin'@'localhost';

-- Création de l'utilisateur back (accès dévloppeur)
CREATE USER 'back'@'localhost'
IDENTIFIED BY 'Soleil@';
-- Droit back sur certaine bases de données
GRANT ALL ON nextgen.* TO 'back'@'localhost';

-- Création de l'utilisateur front (interface utilisateur)
CREATE USER 'front'@'localhost'
IDENTIFIED BY 'Soleil@';
-- Droit back sur certaine bases de données
GRANT ALL ON nextgen.* TO 'front'@'localhost';

-- Création d'une base de données
CREATE DATABASE NextGen;

-- Changer de base de données
USE NextGen;

-- Création de table
CREATE TABLE PERSONNE
(
    id_pers INT AUTO_INCREMENT,
    nom VARCHAR(40) NOT NULL,
    prenom VARCHAR(30) NOT NULL,    
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    tel VARCHAR(14) NOT NULL,
    CONSTRAINT pk_pers PRIMARY KEY(id_pers)
);

CREATE TABLE BUREAU
(
    id_bur VARCHAR(5),
    type_bur VARCHAR(40),
    places INT,
    CONSTRAINT pk_bur PRIMARY KEY(id_bur)
);

CREATE TABLE RESERVATION
(
    id_pers INT AUTO_INCREMENT,
    id_bur VARCHAR(5),
    date_debut DATE,
    date_fin DATE,
    reserver BOOLEAN,
    CONSTRAINT pk_pers PRIMARY KEY(id_pers, id_bur),
    CONSTRAINT fk_pers FOREIGN KEY(id_pers) REFERENCES PERSONNE(id_pers),
    CONSTRAINT fk_bur FOREIGN KEY(id_bur) REFERENCES BUREAU(id_bur)
);

-- Procedure qui reset la reservation si la date est dépasser
DELIMITER $$
CREATE PROCEDURE update_reser()
	BEGIN
	UPDATE reservation
	SET reserver = 0
	WHERE date_fin >= NOW() - date_fin;
END $$

-- Ajout des bureau disponible dans la table Bureau
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BI-01', 'Bureau Individuel', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BI-02', 'Bureau Individuel', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BI-03', 'Bureau Individuel', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BI-04', 'Bureau Individuel', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BI-05', 'Bureau Individuel', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BI-06', 'Bureau Individuel', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BI-07', 'Bureau Individuel', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BI-08', 'Bureau Individuel', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BO-01', 'Bureau OpenSpace', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BO-02', 'Bureau OpenSpace', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BO-03', 'Bureau OpenSpace', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BO-04', 'Bureau OpenSpace', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('BO-05', 'Bureau OpenSpace', 1);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('SR-01', 'Salle de reunion', 4);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('SR-02', 'Salle de reunion', 8);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('SR-03', 'Salle de reunion', 12);
INSERT INTO BUREAU(id_bur,type_bur,places )
VALUES ('SR-04', 'Salle de reunion', 16);
