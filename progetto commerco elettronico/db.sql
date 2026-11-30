DROP DATABASE dbBiscotti;
CREATE DATABASE dbBiscotti;
use dbBiscotti

/*
tabella:
    clienti
    fornitori
    uscite
    entrate
    biscotti(con dentro la quantità che verrà aggiornata ogni volta che si crea un'entrata)
    carrello (si aggiorna utilizzando il codice fiscale e il codice articolo, quantita desiderata)
*/

CREATE TABLE IF NOT EXISTS clienti (
    idCliente INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nominativo VARCHAR(64) NOT NULL,
    username VARCHAR(64) NOT NULL,
    password VARCHAR(64) NOT NULL,
    citta VARCHAR(20),
    eta INT
);

INSERT INTO clienti(nominativo, username, password, citta, eta) VALUES 
                    ("cristian", "cris", "cris77", "cavazzo carnico", 19);


CREATE TABLE IF NOT EXISTS fornitori (
    idFornitore INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nominativo VARCHAR(64) NOT NULL,
    username VARCHAR(64) NOT NULL,
    password VARCHAR(64) NOT NULL
);

INSERT INTO fornitori VALUES (1, "Mulino Bianco", "idropompa", "nero"),
                             (2, "Pavesi", "padova", "siena"),
                             (3, "CBWEED", "LSD", "quattrocentoventi");

CREATE TABLE IF NOT EXISTS biscotti (
    idBiscotto INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nome VARCHAR(20) NOT NULL,
    prezzoUnitario FLOAT NOT NULL,
    quantitaRimaste INT NOT NULL,
    descrizione VARCHAR(256),
    src VARCHAR(50) NOT NULL
);

INSERT INTO biscotti VALUES (1, "I Galletti", 2.54, 0, "I Galletti hanno un gusto così semplice perché, grazie alla nuova ricetta, combinano la leggerezza di una sottile pasta frolla con il latte fresco 100% italiano. Con il loro sapore delicato, si sciolgono dolcemente in bocca.", "./foto/galletti.jpg"),
                            (2, "Gocciole Cioccolato", 3.14, 0, "Frollini realizzati con una squisita pastafrolla ed arricchiti con deliziose gocce di cioccolato fondente che arricchiscono notevolmente il gusto.", "./foto/gocciole-chocolate.jpg"),
                            (3, "Gocciole Extra Dark", 3.25, 0, "Irresistibili biscotti al cacao con gocce di cioccolato extra fondente: un piacere mai provato prima! Provale in ogni momento della giornata: a colazione, a merenda o per una dolce coccola serale!", "./foto/gocciole-extra-dark.jpg"),
                            (4, "Nascondini", 2.99, 0, "I Nascondini ti sorprendono per la loro doppia consistenza: una frolla friabile nata per l'inzuppo, che nasconde un cioccolato tutto da mordere.", "./foto/nascondini.jpg"),
                            (5, "Cbweed Cioccolato", 4.20, 0, "I Quadrotti nascono dalla collaborazione di CBWEED con il Panificio di Camillo,produzione artigianale situata alla base degli appennino tosco-romagnolo.", "./foto/420.png");

CREATE TABLE IF NOT EXISTS entrate (
    idEntrata INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    biscotto INT NOT NULL,
    fornitore INT NOT NULL,
    quantita INT NOT NULL,
    data DATE NOT NULL,
    
    FOREIGN KEY(biscotto)
        REFERENCES biscotti(idBiscotto),
    FOREIGN KEY(fornitore)
        REFERENCES fornitori(idFornitore)
);

CREATE TABLE IF NOT EXISTS uscite (
    idUscita INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    biscotto INT NOT NULL,
    cliente INT NOT NULL,
    quantita INT NOT NULL,
    data DATE NOT NULL,
    
    FOREIGN KEY(biscotto)
        REFERENCES biscotti(idBiscotto),
    FOREIGN KEY(cliente)
        REFERENCES clienti(idCliente)
);

CREATE TABLE IF NOT EXISTS carrello (
    idCarrello INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
    biscotto INT NOT NULL,
    cliente INT NOT NULL,
    quantita INT NOT NULL,
    FOREIGN KEY(biscotto)
        REFERENCES biscotti(idBiscotto),
    FOREIGN KEY(cliente)
        REFERENCES clienti(idCliente)
);
