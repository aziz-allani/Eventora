<?php
    require '../DB/Config.php';
    $id = 0;
     
    if ( !empty($_GET['id'])) {
        $id = $_REQUEST['id'];
    }
     
    if ( !empty($_POST)) {
        // keep track post values
        $id = $_POST['id'];
         
        // delete data
        $pdo = config::getConnexion();
        //$pdo = Database::connect();
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "DELETE FROM event  WHERE id = ?";
        $q = $pdo->prepare($sql);
        $q->execute(array($id));
        //Database::disconnect();
        header("Location: addevent.php");
         
    }
?>
 