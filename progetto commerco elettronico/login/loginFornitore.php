<?php
    session_start();
    if (isset($_SESSION["utente"])) {
        $_SESSION = array();
        session_destroy();
    }
    session_start();

    $user = $_GET['username'];
    $pass = $_GET['password'];
    if (!isset($_SESSION["utente"])) {
        $host = "127.0.0.1";
        $passdb = "uvicorn";
        $userdb = "uvicorn";
        $db = "dbBiscotti";

        echo $user . " - " . $pass . "<hr>";
        $connessione = mysqli_connect($host, $userdb, $passdb, $db) or die("errore connessione");
        $query = "SELECT * FROM fornitori WHERE username = '" . $user . "' AND password = '" . $pass . "'";
        echo $query . "<hr>";
        $risultato = mysqli_query($connessione, $query) or die("errore nella query");
        
        $riga = mysqli_num_rows($risultato);
        
        mysqli_close($connessione);
        if($riga == 1) {
            $_SESSION["utente"] = $user . "#" . $pass;
            header("Location: ../index.php");
        } else {
            echo "CREDENZIALI SBAGLIATE";
            session_destroy();
            //header("Location: ./login.html");
        }
    } else {
        $_SESSION = array();
        session_destroy();
    }
?>