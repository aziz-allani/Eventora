<?php
	include "../controller/reclamationC.php";
	include_once '../model/reclamation.php';

	$utilisateurC = new reclamationC();
	$error = "";
	var_dump($_POST);
	if (
		isset($_POST["date"]) && 
        isset($_POST["name"]) &&
        isset($_POST["lastname"]) && 
        isset($_POST["email"]) && 
        isset($_POST["sujet"]) && 
        isset($_POST["message"])
	){
		if (
            !empty($_POST["date"]) && 
            !empty($_POST["name"]) && 
            !empty($_POST["lastname"]) && 
            !empty($_POST["email"]) && 
            !empty($_POST["sujet"]) &&
            !empty($_POST["message"])
        ) {
            $user = new reclamation(
				$_POST['date'],
                $_POST['name'], 
                $_POST['lastname'],
                $_POST['email'],
                $_POST['sujet'],
                $_POST['message']
			);
			
            $utilisateurC->modifierreclamation($user, $_GET['id']);
            //header('refresh:5;url=afficherreclamation.php');
        }
        else
            $error = "Missing information";
	}

?>
<html>
	<head>
		<title>Modifier Reclamation</title>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
	<body>
		<button><a href="afficherreclamation.php">Retour à la liste</a></button>
        <hr>
        
        <div id="error">
            <?php echo $error; ?>
        </div>
		
		<?php
			if (isset($_GET['id'])){
				$user = $utilisateurC->recupererReclamation($_GET['id']);
				
		?>
		<form action="" method="POST">
            <table align="center">
                <tr>
                    <td rowspan='4' colspan='1'>
						Fiche Personnelle
					</td>
                    <td>
                        <label for="id">Id:
                        </label>
                    </td>
                    <td>
						<input type="text" name="id" id="id"  value = "<?php echo $user['id']; ?>" disabled>
					</td>
				</tr>
				<tr>
					<td>
						<label for="date">Date:
						</label>
					</td>
					<td>
						<input type="text" name="date" id="nom" maxlength="20" value = "<?php echo $user['date']; ?>">
					</td>
				</tr>
                <tr>
                    <td>
                        <label for="prenom">Firstname:
                        </label>
                    </td>
                    <td><input type="text" name="name" id="prenom" maxlength="20" value = "<?php echo $user['name']; ?>"></td>
                </tr>

				<tr>
                    <td>
                        <label for="prenom">Lastname:
                        </label>
                    </td>
                    <td><input type="text" name="lastname" id="prenom" maxlength="20" value = "<?php echo $user['lastname']; ?>"></td>
                </tr>
                
                <tr>
                    <td>
                        <label for="email">Adresse mail:
                        </label>
                    </td>
                    <td>
                        <input type="email" name="email" id="email" pattern=".+@gmail.com|.+@esprit.tn" value = "<?php echo $user['email']; ?>">
                    </td>
                </tr>
                <tr>
                    <td rowspan='2' colspan='1'>Information de Connexion</td>
                    <td>
                        <label for="login">Sujet:
                        </label>
                    </td>
                    <td>
                        <input type="text" name="sujet" id="login" value = "<?php echo $user['sujet']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="pass">Message:
                        </label>
                    </td>
                    <td>
                        <input type="password" name="message" id="pass" value = "<?php echo $user['message']; ?>">
                    </td>
                </tr>
                
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" value="Modifier" name = "modifer"> 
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