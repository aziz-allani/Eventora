<?php
include '../controller/adherentC.php';
//include '../model/adherent.php';
$adC = new AdherentC();
 $ad=$adC->unban($_POST["userID"]); 
 header('Location:afficherListeAdherents.php');?>