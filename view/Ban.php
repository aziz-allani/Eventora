<?php
include '../controller/adherentC.php';
//include '../model/adherent.php';
$adC = new AdherentC();
 $ad=$adC->Ban($_POST["userID"]); 
 header('Location:afficherListeAdherents.php');?>


