<?php
	$host = "127.0.0.1";$pass = "uvicorn";$user = "uvicorn";$db = "dbBiscotti";
	$connessione = mysqli_connect($host, $user, $pass, $db) or die("errore connessione");
	session_start();
    
    if(isset($_SESSION['utente'])) {
        $credenziali = explode("#", $_SESSION['utente']);
        $query = "SELECT * FROM clienti WHERE username = '" . $credenziali[0] . "' AND password = '" . $credenziali[1] . "'";
        $risultato = mysqli_query($connessione, $query) or die("errore nella query");
        $idCliente = mysqli_fetch_array($risultato);
        $idCliente = $idCliente['idCliente'];
        echo $idCliente . " - " . $credenziali[0] . " - " . $credenziali[1] . "<hr>";
        
        $query = "DELETE FROM carrello WHERE cliente = '" . $idCliente . "'";
        echo $query . "<hr>";
        $risultato = mysqli_query($connessione, $query) or die("errore nella query");
    } else {
        header("Location: ./carrello.php");
    }
    
	mysqli_close($connessione);
	header("Location: ../index.php");
?> 
