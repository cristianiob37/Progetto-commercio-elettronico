<?php
	$host = "127.0.0.1";$pass = "uvicorn";$user = "uvicorn";$db = "dbBiscotti";
	$connessione = mysqli_connect($host, $user, $pass, $db) or die("errore connessione");
	session_start();
    
    $quantita = $_POST['quantita'];
	$idBiscotto = $_POST['idBiscotto'];
    $idFornitore = $_POST['idFornitore'];
    
    $query = "UPDATE biscotti SET quantitaRimaste = quantitaRimaste + $quantita WHERE idBiscotto = '" . $idBiscotto . "'";
    echo $query . "<hr>";
    mysqli_query($connessione, $query) or die("errore nella query");
    
    $t=time();
    $timenow = date("Y/m/d",$t);
    echo $timenow . "<hr>";
    /* 
        biscotto INT NOT NULL,
        fornitore INT NOT NULL,
        quantita INT NOT NULL,
        data DATE NOT NULL,
    */
    $query = "INSERT INTO entrate(biscotto, fornitore, quantita, data) VALUES('" . $idBiscotto . "', '" . $idFornitore . "', '" . $quantita . "', '" . $timenow . "')";
    echo $query . "<hr>";
    mysqli_query($connessione, $query) or die("errore nella query");
    
	mysqli_close($connessione);
	header("Location: ../index.php");
?> 
