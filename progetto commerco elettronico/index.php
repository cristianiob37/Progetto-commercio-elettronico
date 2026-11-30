<head>
    <title>Sito e-commerce biscotti</title>
    <meta charset="utf-8">    
    <link rel="stylesheet" href="./style.css" type="text/css">
</head>
<body>
    <section class="layout">
        <div class="header">
            <a class="linkHeader" href ="./login/registra.html"><b>REGISTRATI</b></a>
            <a class="linkHeader" href ="./login/login.html"><b>LOGIN</b></a>
            <?php
                session_start();
                if(isset($_SESSION['utente'])) {
                    echo "<a class='linkHeader' href ='./login/EsciAccount.php'><b>ESCI</b></a>";$host = "127.0.0.1";$pass = "uvicorn";$user = "uvicorn"; $db = "dbBiscotti";
                    $connessione = mysqli_connect($host, $user, $pass, $db) or die("errore connessione");
                    $credenziali = explode("#", $_SESSION['utente']);
                    $query = "SELECT * FROM fornitori WHERE username = '" . $credenziali[0] . "' AND password = '" . $credenziali[1] . "'";
                    $risultato = mysqli_query($connessione, $query) or die("errore nella query");
                    if(!mysqli_num_rows($risultato) == 0){
                        //echo $credenziali[0] . "<br>" . $credenziali[1] . "<hr>";
                        echo '<a class="linkHeader" href ="./carrello/carrelloFornitori.php"><b>Aumenta Quantità Prodotti</b></a>';
                    }else{
                        echo '<a class="linkHeader" href ="./carrello/carrello.php"><b>CARRELLO</b></a>';
                    }
                    mysqli_close($connessione);
                }
            ?>
        </div>
        <div class="main">
            <table align="center">
                <?php
                    $host="127.0.0.1";
                    $username = "uvicorn";
                    $password = "uvicorn";
                    $db = "dbBiscotti";
                    $connessione = mysqli_connect($host, $username, $password, $db);
                
                    $query = "SELECT * from biscotti order by nome";
                
                    $risultato = mysqli_query($connessione, $query);
                    session_start();
                    $credenziali = explode("#", $_SESSION['utente']);
                    $query = "SELECT * FROM fornitori WHERE username = '" . $credenziali[0] . "' AND password = '" . $credenziali[1] . "'";
                    $risultato1 = mysqli_query($connessione, $query) or die("errore nella query");
                    
                    if((isset($_SESSION['utente'])) && (mysqli_num_rows($risultato1) == 0)) {
                        ?>
                        <?php
                        while ($riga = mysqli_fetch_array($risultato)) {
                            echo "<form method = 'POST' action = './carrello/inserisciNelCarrello.php'>";
                            echo "<tr>";
                            echo "<td class='immagine'><img class='immagine' src='" . $riga['src'] . "' alt='immagine biscotti'></td>";
                            echo "<td>" . $riga['nome'] . "</td>";
                            echo "<td class='descrizione'>" . $riga['descrizione'] . "</td>";
                            echo "<td>" . $riga['prezzoUnitario'] . " €</td>";
                            echo "<td>
                                        <input type='hidden' name='cliente' value='" . $_SESSION['utente'] . "'>
                                        <input type='hidden' name='id' value='" . $riga['idBiscotto'] . "'>
                                        Quantita da ordinare: <br><input type='number' name='quantita' value='0' min='1' required/><br>
                                        <input id='inserimentoCarrello' type='submit' value='INSERISCI NEL CARRELLO'/>
                                </td>";
                            echo "</tr></form>";
                        }
                    } else {
                        if(!(isset($_SESSION['utente'])) && mysqli_num_rows($risultato1) == 0){
                            //echo $credenziali[0] . "<br>" . $credenziali[1] . "<hr>";
                            echo "<h1 align = center id = 'titoloPreLogin'>Per poter effettuare un acquisto devi effetturare il login</h1>";
                        }
                        while ($riga = mysqli_fetch_array($risultato)) {
                            echo "<tr>";
                            echo "<td><img class='immagine' src='" . $riga['src'] . "' alt='immagine biscotti'></td>";
                            echo "<td>" . $riga['nome'] . "</td>";
                            echo "<td class='descrizione'>" . $riga['descrizione'] . "</td>";
                            echo "<td>" . $riga['prezzoUnitario'] . " €</td>";
                            echo "</tr>";
                        }
                    }
                ?>
            </table>
        </div>
        <div class="footer">
            <a class="linkHeader" href ="./login/registra.html"><b>REGISTRATI</b></a>
            <a class="linkHeader" href ="./login/login.html"><b>LOGIN</b></a>
            <?php
            session_start();
            if(isset($_SESSION['utente'])) {
                echo "<a class='linkHeader' href ='./login/EsciAccount.php'><b>ESCI</b></a>
                <a class='linkHeader' href ='./carrello/carrello.php'><b>CARRELLO</b></a>";
            }
            ?>
        </div>
    </section>
</body>