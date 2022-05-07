<?php
include '../model/panier.php';
include '../controller/pan.php';

$panier=NULL;
if (isset($_post["id"]))
{

    $panierC=new panierC();
    $panier = new $panier(
        $_POST['id_panier'],
        $_POST['nom'],
        $_POST['prix'], 
        $_POST['id_article'],
        

      
    );
   
    $panierC->modifierPanier($panier,$_POST["id_panier"]);
 

    header('Location: cart.php');
}

?>