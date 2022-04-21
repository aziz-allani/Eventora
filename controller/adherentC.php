<?php
include '../config.php';
require_once '../model/adherent.php';

class AdherentC{

    public function afficher() {
        $db=config::getConnexion();
        try {
            $query=$db->prepare("SELECT * FROM user");
            $query->execute();
            $result=$query->fetchAll();
            //$result=$db->query("SELECT * FROM adherent");hédhy résumé l 3 lignes li kbal
            return $result;
        }catch(PDOException $e){
            $e->getMessage();
        }
    }

    public function supprimer($num){
        $sql="DELETE FROM user WHERE userID=:num";
        $db=config::getConnexion();
        $query=$db->prepare($sql);
        $query->bindValue(':num',$num);
        try{
            $query->execute();//Pour remplacer ligne bindValue w ligne hédhy execute(['num'=>$num]);
        }catch(PDOException $e){
            $e->getMessage();
        }
    }

    public function detail($num){
        $sql = "SELECT * FROM user WHERE userID =$num";
        $db=config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute();

            $adherent=$query->fetch();
            return $adherent;
        }catch(PDOException $e){
            $e->getMessage();
        }
    }
    public function addUser ($adherent){

        $pdo =config::getConnexion ();
        try{    
            $query =$pdo->prepare(
         "INSERT INTO user (firstName, lastName, email, password) 
        VALUES(:firstName,:lastName,:email,:password)");
       
       $query ->execute([
        //'NumAbon'=>$adherent->getNumAbonnement(),  auto 
        'firstName'=>$adherent->getFirstName(),
        'lastName'=>$adherent->getLastName(),
        'email'=>$adherent->getEmail(),
        'password'=>$adherent->getPassword()
       // 'profileImage'=>$adherent->getProfileImage(),
    ]);
    
    } catch (PDOException $e)
    {
     $e ->getMessage();
    }
    }

    function modifierUtilisateur($Adherent, $id){
        try {
            $db = config::getConnexion();
            $query = $db->prepare(
                'UPDATE user SET 
                    firstName = :firstName, 
                    lastName = :lastName,
                    email = :email,
                    password = :password
                WHERE userID = :id'
            );
            $query->execute([
                'firstName' => $Adherent->getFirstName(),
                'lastName' => $Adherent->getLastName(),
                'email' => $Adherent->getEmail(),
                'password' => $Adherent->getPassword(),
                'id' => $id
            ]);
            echo $query->rowCount() . " records UPDATED successfully <br>";
        } catch (PDOException $e) {
            $e->getMessage();
        }
    }
    function recupererclient($id){
        $sql="SELECT * from user where userID=$id";
        $db = config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute();

            $ad=$query->fetch();
            return $ad;
        }
        catch (Exception $e){
            die('Erreur: '.$e->getMessage());
        }
    }

    function recupererclient1($id){
        $sql="SELECT * from user where userID=$id";
        $db = config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute();

            $ad=$query->fetch(PDO::FETCH_OBJ);
            return $ad;
        }
        catch (Exception $e){
            die('Erreur: '.$e->getMessage());
        }
    }

    function connexionUser($email,$password)
		{
			$db = config::getConnexion();
			$sql = "SELECT * FROM user WHERE email='" . $email . "'and password= '". $password." ' " ;
			try
			{
				$query=$db->prepare($sql);
				$query->execute();
				$count=$query->rowCount();
				$result = $query->fetch(PDO::FETCH_OBJ);
				if($count==0)
				{
					$message="pseudo ou le mot de passe est incorrect";
				}
				else
				{
					$x=$query->fetch();
					$message=$x['nom'];
					$_SESSION['nom'] = $result->firstName ;
					$_SESSION['id'] = $result->userID ;
					$_SESSION['prenom']=$result->lastName ;
					$_SESSION['email']=$result->email ;
					echo "$message";

				}
				

			}
			catch (Exception $e)
				{
					$message= " ".$e->getMessage();
				}

			return $message;
		}
} 


?>