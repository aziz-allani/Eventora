<?php 



include "TypeCore.php";


$TypeCore = new TypeCore();

$TypeCore->addType($_POST['type'],$_POST['contenu']);

echo "<script>window.location.href='../back/addtype.php'; alert('Ajout avec succes !');</script>";

?>