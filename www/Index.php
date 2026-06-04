<?php
if (isset($_GET['q'])) {
    $shortcut = htmlspecialchars($_GET['q']);
    $bdd = new PDO('mysql:host=localhost;dbname=bitly;charset=utf8', 'root', '');
    $req = $bdd->prepare('SELECT COUNT(*) AS x FROM links WHERE shortcut = ?');
    $req->execute(array($shortcut));
    while($result = $req->fetch()) {
        if($result['x'] != 1) {
            header('location: ../?error=true&message=Ce raccourci n\'existe pas');
            exit();
        }
    }
    $req = $bdd->prepare('SELECT * FROM links WHERE shortcut = ?');
    $req->execute(array($shortcut));
    while($result = $req->fetch()) {
        header('location: ' . $result['url']);
        exit();
    }
    $shortcut = crypt($url, rand());

    $bdd = new PDO('mysql:host=localhost;dbname=bitly;charset=utf8', 'root', '');
    $req = $bdd->prepare('SELECT COUNT(*) AS x FROM links WHERE url = ?');
    $req->execute(array($url));

    while($result = $req->fetch()) {
        if($result['x'] != 0) {
            header('location: ../?error=true&message=Cette url a déjà été raccourcie');
            exit();
        }
    } 
    $req = $bdd->prepare('INSERT INTO links(url, shortcut) VALUES(?, ?)');  
    $req->execute(array($url, $shortcut));
    header('location: ../?shortcut=' . $shortcut);
    exit();
}




?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raccourcisseur d'url express</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="icon" type="image/png" href="favico.png" href="pictures/favico.png">
</head>

<body>
    <section id = "hello">
        <div class="container">
            <header>
                <img src="pictures/logo.png" alt="Logo" id = "logo"> 
                 <h1>Une url longue ? Raccourcissez-la !</h1>
                 <h2>Largement meilleur et plus court que les autres</h2>
                 <form method= "post" action="../">
                    <input type="text" name="url" placeholder="Entrez votre URL a raccourcir">
                    <input type="submit" value="Raccourcir">
                 </form>  
                 <?php if(isset($_GET['error']) && isset($_GET['message'])) { ?>
                      <div class= "center">
                        <div id="result">
                            <b><?php echo htmlspecialchars($_GET['message']); ?></b>
                        </div>
                      </div>
                 <?php } else if(isset($_GET['shortcut'])) { ?>
                      <div class= "center">
                        <div id="result">
                            <b>URL RACCOURCIE : </b>http://localhost/?q=<?php echo htmlspecialchars($_GET['shortcut']); ?>
                        </div>
                      </div>
                 <?php } ?> 
            </header>
        </div>
    </section>
    <section id = "brands">
        <div class="container">
            <h3>Ces marques nous font confiance</h3>
            <div class="picture">
                <img src="pictures/1.png" alt="Logo 1" class="picture"> 
                <img src="pictures/2.png" alt="Logo 2" class="picture">
                <img src="pictures/3.png" alt="Logo 3" class="picture">
                <img src="pictures/4.png" alt="Logo 4" class="picture">
            </div>
        </div>
    </section>
    <footer>
        <div class="pied">
            <img src="pictures/logo2.png" alt="Logo 2" class="logo2">
            <p>2026 &copy;Bitly. Tous droits réservés.</p>
            <a href="https://wa.me/237693707677">
    <i class="fa-brands fa-whatsapp"></i>
</a>
        </div>
    </footer>
</body>
</html>