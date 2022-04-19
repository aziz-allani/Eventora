<?PHP
	include "../controller/reclamationC.php";

	$recC=new reclamationC();
	
	if (isset($_POST["id"])){
		$recC->supprimerreclamation($_POST["id"]);
		header('Location:afficherreclamation.php');
	}

?>