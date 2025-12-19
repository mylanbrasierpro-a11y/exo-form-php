
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta nom="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title?></title>
</head>
<body>
    <h2>exo1</h2>
    <form action="index.php" method='POST'>
    <label for="ville">Votre ville:</label>
    <input type="text" name='nom' id="nom">
    <label for="transport">Votre transport:</label>
    <input type="text" name='prenom' id="prenom">
    <button>Valider</button>
    </form> 

    <?php 
      
    echo " La ville choisie est ". $_POST['ville'].'et le voyage se fera en  '.$_POST['transport'];
    ?> 
    <h2>exo2</h2>
    <form action="index.php" method='POST'>
    <label for="animal">entrez votre animal favorie:</label>
    <input type="text" name='animal' id="nom">
    <button>Valider</button>
    </form>
    <?php 
    echo " Votre animal choisi est: ".$_POST['animal'];
    ?> 
    <h2>exo3</h2>
    <form method="POST">
    <input type="text" name="pseudo" placeholder="Pseudo">
    <select name="couleur">
        <option value="pink">pink</option>
        <option value="blue">Blue</option>
        <option value="black">Black</option>
        <option value="white">Blanc</option>
    </select>
    <button type="submit">Envoyer</button>
</form>

<?php
$pseudo = $_POST['pseudo'] ;
$couleur = $_POST['couleur'] ;

echo "<style>body { background-color: " . htmlspecialchars($couleur) . "; }</style>";
echo "<p>Bienvenue " . htmlspecialchars($pseudo) . "</p>";
if($couleur = "black"){
    echo"<style>body {color:black; }</style>";
}
?>
<h2>exo4</h2>
    <form action="index.php" method="POST">
        <input type="number" id="dice" name="dice">
        <input type="submit">
    </form>
    <h2>exo5</h2>
    <form action="index.php" method="POST" >
        <label for="connect">Utilisateur:</label>
        <input type="text" name="admin" id="admin">
        <label for="password">Mots De Passe:</label>
        <input type="text" name="password" id="password">
        <input type="submit" value="validez">
    </form>
    <?php 
    var_dump($_POST);
    if ($_POST['admin'] == 'admin' && $_POST['password'] == '1234'){
        var_dump("dans la boucle");
        header('location: connection.php');
        exit();
    }
    ?>
</body>
</html>