<!DOCTYPE html>
<html>
    <head>
        <title>Carrello per Fornitori</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../style.css" type="text/css">
    </head>
    <body>
        <section class="layout">
            <div class="header">
                <a class="linkHeader" href ="../index.php"><b>PAGINA PRINCIPALE</b></a>
                <a class="linkHeader" href ="../login/registra.html"><b>REGISTRATI</b></a>
                <?php
                    session_start();
                    if(isset($_SESSION['utente'])) {
                        echo "<a class='linkHeader' href ='../login/EsciAccount.php'><b>ESCI</b></a>";
                    }
                ?>
                <a class="linkHeader" href ="../login/login.html"><b>LOGIN</b></a>
            </div>
            <div class="main">
                <h1>Magazzino inserimenti</h1>
                <table align="center" class="carrello">
                    <?php
                        session_start();
                        $host = "127.0.0.1";$pass = "uvicorn";$user = "uvicorn";$db = "dbBiscotti";
                        $connessione = mysqli_connect($host, $user, $pass, $db) or die("errore connessione");
                        $credenziali = explode("#", $_SESSION['utente']);
                        
                        //echo $_SESSION['utente'] . "<hr>";
                        $query = "SELECT * FROM fornitori WHERE username = '" . $credenziali[0] . "' AND password = '" . $credenziali[1] . "'";
                        $risultato = mysqli_query($connessione, $query) or die("errore nella query");
                        $idFornitore = mysqli_fetch_array($risultato);
                        $idFornitore = $idFornitore ['idFornitore'];

                        //echo $idFornitore;
                        $query = "SELECT * FROM biscotti";
                        $risultato = mysqli_query($connessione, $query) or die("errore nella query");
                        //echo $query . "<hr>";
                        while ($riga = mysqli_fetch_array($risultato)) {
                            echo "<form method = 'POST' action = './entrate.php'>";
                            echo "<tr>";
                            echo "<td class='immagine'><img class='immagine' src='." . $riga['src'] . "' alt='immagine biscotti'></td>";
                            echo "<td>" . $riga['nome'] . "</td>";
                            echo "<td class='descrizione'>" . $riga['descrizione'] . "</td>";
                            echo "<td>" . $riga['prezzoUnitario'] . " €</td>";
                            echo "<td>
                                        <input type='hidden' name='idFornitore' value='" . $idFornitore . "'>
                                        <input type='hidden' name='idBiscotto' value='" . $riga['idBiscotto'] . "'>
                                        Quantita da inserire: <br><input type='number' name='quantita' value='0' min='1' required/><br>
                                        <input id='inserimentoCarrello' type='submit' value='Effettua inserimento in magazzino'/>
                                </td>";
                            echo "</tr></form>";
                        }
                        mysqli_close($connessione);
                    ?>
                </table>
            </div>
            <div class="footer">
                <a class="linkHeader" href ="../index.php"><b>PAGINA PRINCIPALE</b></a>
                <a class="linkHeader" href ="../login/registra.html"><b>REGISTRATI</b></a>
                <?php
                session_start();
                if(isset($_SESSION['utente'])) {
                    echo "<a class='linkHeader' href ='../login/EsciAccount.php'><b>ESCI</b></a>";
                }
                ?>
                <a class="linkHeader" href ="../login/login.html"><b>LOGIN</b></a>
            </div>
        </section>
    </body>
</html>