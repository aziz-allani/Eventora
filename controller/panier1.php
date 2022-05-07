<?php
include_once '../config.php';
require_once "../model/pan.php";
class panier1C{
	function ajouterpanier1($panier1){
		$sql="INSERT INTO pan(somme) VALUES (:somme)";
	$db = config::getConnexion();
            try{
                $query = $db->prepare($sql);

                $query->execute([
				
                    'somme'=>$panier1->getsomme(),
                    
                  
                   
                ]);
            }
            catch (Exception $e){
                echo 'Erreur: '.$e->getMessage();
            }
	}
	function afficherpanier1(){
		$sql="SELECT *FROM pan";
			$db = config::getConnexion();
			try{
				$liste = $db->query($sql);
				return $liste;
			}
			catch (Exception $e){
				die('Erreur: '.$e->getMessage());
			}	
	}
	function supprimerpanier1($idpan){
		$sql="DELETE  from pan where  id_pan=:id_pan";
		
		$db = config::getConnexion();
		try{
			
		$req=$db->prepare($sql);
			$req->bindValue(':id_panier1',$id_panier1);
 	    $req->execute();
		}
        catch (Exception $e){
            die('Erreur: '.$e->getMessage());
		}
	}
		function modifierpanier1($panier1,$id_panier1){
				try {
				$db = config::getConnexion();
				$query = $db->prepare(
					'UPDATE panier1 SET 
					    idpan=:idpan,
					    somme=:somme,
					    id_article=:id_article,
				
					WHERE id_panier1 = :id_panier1'
				);
				$query->execute([
					'id_panier1' => $id_panier1,
					 'idpan' => $panier1->getidpan(),
					 'somme' => $panier1->getsomme(),
					 'id_article' => $panier1->getid_article(),

					
				]);
				echo $query->rowCount() . " records UPDATED successfully <br>";
			} catch (PDOException $e) {
				$e->getMessage();
			}

		}
		function rechercherpanier1($id_panier1){
			$sql="SELECT * from panier1 where id_panier1=$id_panier1";
			$db = config::getConnexion();
			try{
				$query=$db->prepare($sql);
				$query->execute();

				$reserv=$query->fetch();
				return $reserv;
			}
			catch (Exception $e){
				die('Erreur: '.$e->getMessage());
			}
		}
	
}