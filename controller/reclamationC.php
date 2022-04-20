<?PHP
	include "../config.php";
	require_once '../model/reclamation.php';

	class ReclamationC {
		
		function ajouterReclamation($Utilisateur){
			$sql="INSERT INTO reclamation (date, name, lastname, email, sujet,message) 
			VALUES (:date, :name, :lastname, :email, :sujet, :message)";
			$db = config::getConnexion();
			try{
				$query = $db->prepare($sql);
			
				$query->execute([
					'date' => $Utilisateur->getDate(),
					'name' => $Utilisateur->getName(),
					'lastname' => $Utilisateur->getLastname(),
					'email' => $Utilisateur->getEmail(),
					'sujet' => $Utilisateur->getSujet(),
					'message' => $Utilisateur->getMessage()
				]);			
			}
			catch (Exception $e){
				echo 'Erreur: '.$e->getMessage();
			}			
		}
		
		function afficherReclamations(){
			
			$sql="SELECT * FROM reclamation";
			$db = config::getConnexion();
			try{
				$liste = $db->query($sql);
				return $liste;
			}
			catch (Exception $e){
				die('Erreur: '.$e->getMessage());
			}	
		}

		function afficherReclamations2(){
			
			$sql="SELECT * FROM reclamation ORDER BY id DESC LIMIT 1";
			$db = config::getConnexion();
			try{
				$liste = $db->query($sql);
				return $liste;
			}
			catch (Exception $e){
				die('Erreur: '.$e->getMessage());
			}	
		}

		function supprimerreclamation($id){
			$sql="DELETE FROM reclamation WHERE id= :id";
			$db = config::getConnexion();
			$req=$db->prepare($sql);
			$req->bindValue(':id',$id);
			try{
				$req->execute();
			}
			catch (Exception $e){
				die('Erreur: '.$e->getMessage());
			}
		}
		function modifierreclamation($Utilisateur, $id){
			try {
				$db = config::getConnexion();
				$query = $db->prepare(
					'UPDATE reclamation SET 
						date = :date, 
						name = :name,
						lastname = :lastname,
						email = :email,
						sujet = :sujet,
						message=:message
					WHERE id = :id'
				);
				$query->execute([
					'date' => $Utilisateur->getDate(),
					'name' => $Utilisateur->getName(),
					'lastname' => $Utilisateur->getLastname(),
					'email' => $Utilisateur->getEmail(),
					'sujet' => $Utilisateur->getSujet(),
					'message' => $Utilisateur->getMessage(),
					'id' => $id
				]);
				echo $query->rowCount() . " records UPDATED successfully <br>";
			} catch (PDOException $e) {
				$e->getMessage();
			}
		}
		function recupererReclamation($id){
			$sql="SELECT * from reclamation where id=$id";
			$db = config::getConnexion();
			try{
				$query=$db->prepare($sql);
				$query->execute();

				$user=$query->fetch();
				return $user;
			}
			catch (Exception $e){
				die('Erreur: '.$e->getMessage());
			}
		}

		function recupererReclamation1($id){
			$sql="SELECT * from reclamation where id=$id";
			$db = config::getConnexion();
			try{
				$query=$db->prepare($sql);
				$query->execute();
				
				$user = $query->fetch(PDO::FETCH_OBJ);
				return $user;
			}
			catch (Exception $e){
				die('Erreur: '.$e->getMessage());
			}
		}
		
	}

?>