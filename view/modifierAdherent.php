<?php
	include "../controller/adherentC.php";
	include_once '../model/adherent.php';

	$adC = new AdherentC();
	$error = "";
	
	if (
		isset($_POST["firstName"])&& 
        isset($_POST["lastName"])&&
        isset($_POST["email"])&& 
        isset($_POST["password"])
	){
		if (
            !empty($_POST["firstName"])&& 
            !empty($_POST["lastName"])&& 
            !empty($_POST["email"])&& 
            !empty($_POST["password"])
        ) {
            $ad = new Adherent(
                $_POST['firstName'],
                $_POST['lastName'], 
                $_POST['email'],
                $_POST['password']
			);
			
            $adC->modifierUtilisateur($ad, $_GET['userID']);
            //header('refresh:5;url=modifierAdherent.php');
            //header('Location:modifierAdherent.php');
        }
        else
            $error = "Missing information";
	}
    
?>
<html>
	<head>
		<title>Modifier Utilisateur</title>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
	<body>
		<button><a href="afficherListeAdherents.php">Retour à la liste</a></button>
        <hr>
        
        <div id="error">
            <?php echo $error; ?>
        </div>
		
		<?php
			if (isset($_GET['userID'])){
				$ad = $adC->recupererclient($_GET['userID']);
				
		?>
		<form action=" " method="POST">
            <table align="center">
                <tr>
                    <td rowspan='4' colspan='1'>
						Fiche Personnelle
					</td>
                    <td>
                        <label for="userID">Id:
                        </label>
                    </td>
                    <td>
						<input type="text" name="userID" id="userID"  value = "<?php echo $ad['userID']; ?>" disabled>
					</td>
				</tr>
				<tr>
					<td>
						<label for="firstName">Nom:
						</label>
					</td>
					<td>
						<input type="text" name="firstName" id="firstName" maxlength="20" value = "<?php echo $ad['firstName']; ?>">
					</td>
				</tr>
                <tr>
                    <td>
                        <label for="lastName">Prénom:
                        </label>
                    </td>
                    <td><input type="text" name="lastName" id="lastName" maxlength="20" value = "<?php echo $ad['lastName']; ?>"></td>
                </tr>
                
                <tr>
                    <td>
                        <label for="email">Adresse mail:
                        </label>
                    </td>
                    <td>
                        <input type="email" name="email" id="email" pattern=".+@gmail.com|.+@esprit.tn" value = "<?php echo $ad['email']; ?>">
                    </td>
                </tr>
                <tr>
                    <td rowspan='2' colspan='1'>Information de Connexion</td>
                    
                     
                <tr>
                    <td>
                        <label for="password">Mot de passe:
                        </label>
                    </td>
                    <td>
                        <input type="password" name="password" id="password" value = "<?php echo $ad['password']; ?>">
                    </td>
                </tr>
                
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" value="modifier" name = "modiferAdherent"> 
                    </td>
                    <td>
                        <input type="reset" value="Annuler" >
                    </td>
                </tr>
            </table>
        </form>
		<?php
		}
		?>
	</body>
</html>
