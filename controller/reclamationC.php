<?PHP
	include "../config.php";
	require_once '../model/reclamation.php';
	require_once '../model/reponse.php';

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
			
			$sql="SELECT * FROM reclamation ";
			$db = config::getConnexion();
			try{
				$liste = $db->query($sql);
				return $liste;
			}
			catch (Exception $e){
				die('Erreur: '.$e->getMessage());
			}	
		}
       
	   public function afficherReponse3($id=null) {
            try {
                $pdo =config::getConnexion();
                $query = $pdo->prepare(
                    'SELECT * FROM reclamation where idr=:id '
                );
                $query->execute([
                    'id' => $id
                ]);
                return $query->fetchAll();
            } catch (PDOException $e) {
                $e->getMessage();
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


		public function recherchereclamation($t) {
            try {
                $db = config::getConnexion();
                $query = $db->prepare(
					//'SELECT * FROM Reclamation inner JOIN User ON User.email=Reclamation.mailuserc WHERE type =:type'
					$query ="SELECT * FROM reclamation where name like '%$t%' or lastname like '%$t%' order by name,lastname"
                );
                $query->execute([
					'name' => $t,
                    'lastname' => $t

                ]);				
				echo $query->rowCount() . " résultats trouvés <br>";
				return $query->fetchAll();

			} catch (PDOException $e) {
                $e->getMessage();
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

		public function sendmail($reclamation)
		{
			$headers = "From: allani.aziz01@gmail.com\r\n";
			$to = $reclamation->getEmail();
			$subject = "confirmation de reclamation";
			$message = "Bonjour Mr/Mme : " . $reclamation->getEmail() . "<br> je vous confirme qu'on a bien reçu votre reclamation pour le " . $reclamation->getDater() . " de titre " . $reclamation->getSujet() . " <br> . Merci pour votre coopération";
			if (mail($to, $subject, $message, $headers))
				echo 'Success!';
			else
				echo 'UNSUCCESSFUL...';
	
		}

       



	
		
	}


  



	
?>