<?php
	$host = "127.0.0.1";
	$pass = "uvicorn";
	$user = "uvicorn";
	$db = "dbBiscotti";
	$connessione = mysqli_connect($host, $user, $pass, $db) or die("errore connessione");
	
    $quantita = $_POST['quantita'];
	$idBiscotto = $_POST['id'];
    
    $credenziali = explode("#", $_POST['cliente']);
    //echo $_POST['cliente'] . "<hr>";
    $query = "SELECT * FROM clienti WHERE username = '" . $credenziali[0] . "' AND password = '" . $credenziali[1] . "'";
    $risultato = mysqli_query($connessione, $query) or die("errore nella query");
    $idCliente = mysqli_fetch_array($risultato);
    $idCliente = $idCliente['idCliente'];
	//echo $query . "<hr>";
	
	$query = "SELECT * FROM carrello WHERE biscotto = '" . $idBiscotto . "' AND cliente = '" . $idCliente . "'";
	$risultato = mysqli_query($connessione, $query) or die("errore nella query");
	
	$riga = mysqli_num_rows($risultato);
	
	if($riga == 1) {
		$query = "UPDATE carrello SET quantita = quantita + $quantita WHERE cliente = '" . $idCliente . "' AND biscotto = '" . $idBiscotto . "'";
		$risultato = mysqli_query($connessione, $query) or die("errore nella query");
	} else {
		$query = "INSERT INTO carrello(biscotto, cliente, quantita) VALUES ('" . $idBiscotto . "', '" . $idCliente . "', '" . $quantita . "')";
		$risultato = mysqli_query($connessione, $query) or die("errore nella query");
	}
	
	mysqli_close($connessione);
	header("Location: ../index.php");
?> 
