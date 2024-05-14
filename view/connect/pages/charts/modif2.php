<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>modify evenement</title>
    
</head>

<body>
    
    <form action="" method="POST">
        <input type="text" name="firstname" placeholder="First Name"><br>
        <input type="text" name="pays" placeholder="pays"><br>
        <input type="text" name="nbr_perso" placeholder="nbr_perso"><br>
        <input type="text" name="description" placeholder="description"><br>
        <input type="submit" value="modify employe">
    </form>

    <?php
   include_once "C:/xampp/htdocs/PROJET/config.php";
   include_once "C:/xampp/htdocs/PROJET/model/evenement.php";
   include_once "C:/xampp/htdocs/PROJET/controlle/evenementC(crud).php";
    

    $error = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $firstname = $_POST['firstname'];
        $pays = $_POST['pays'];
        $nbr = $_POST['nbr_perso'];
        $des = $_POST['description'];
        $evenementC = new evenementC(); 
        try {
            $evenementC->modifierevenement($_GET["id"],$firstname,$pays,$nbr,$des); 
            echo "reponse modified successfully";
            header('Location: chartjs.php'); 
            exit();
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
            echo $error;
        }
    }
    ?>
</body>

</html>
