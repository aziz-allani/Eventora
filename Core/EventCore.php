<?php
include '../DB/Config.php';
class EventCore {

    function getEvents()
    {
        $sql="SELECT * FROM event";
        $db = config::getConnexion();
        try{
            $liste=$db->query($sql);
            return $liste->fetchAll(PDO::FETCH_OBJ);
            
           
        }
        catch (Exception $e){
            echo 'Erreur: '.$e->getMessage();
        }

    }


    function addEvent($titre,$description,$date,$lieu,$image)
    {
        $sql="INSERT INTO event values (null,:titre,:description,:date,:lieu,:image)";
		$db = config::getConnexion();
		try{
		
        $req=$db->prepare($sql);
		$req->bindValue(':titre',$titre);
        $req->bindValue(':description',$description);
        $req->bindValue(':date',$date);
        $req->bindValue(':lieu',$lieu);
        $req->bindValue(':image',$image);

		$req->execute();
           
        }
        catch (Exception $e){
            echo 'Erreur: '.$e->getMessage();
        }
    }

    function afficherevent(){
			
        $sql="SELECT * FROM event,typeevent where event.id=typeevent.id";
        $db = config::getConnexion();
        try{
            $liste = $db->query($sql);
            return $liste;
        }
        catch (Exception $e){
            die('Erreur: '.$e->getMessage());
        }	
    }

function supprimerevent($id){
    $sql="DELETE FROM event WHERE id=:id";
    $db = config::getConnexion();
    $req=$db->prepare($sql);
    $req->bindValue(':id', $id);
    try{
        $req->execute();
    }
    catch(Exception $e){
        die('Erreur:'. $e->getMeesage());
    }
}

function recuperer($id){
    $sql="SELECT * from event where id=$id";
    $db = config::getConnexion();
    try{
        $query=$db->prepare($sql);
        $query->execute();

        $event=$query->fetch();
        return $event;
    }
    catch (Exception $e){
        die('Erreur: '. $e->getMessage());
    }
}

function modifierevent($event, $id){
    try {
        $db=config::getConnexion();
        $query=$db->prepare(
            "UPDATE event SET titre=:titre,description=:description,date=:date,lieu=:lieu where id=:id;"
        );
        $query->execute([
        
            'id'=>$event->getId(),
            'titre'=>$event->getTitre(),
            'description'=>$event->getDescription(),
            'date'=>$event->getDate(),
            'lieu'=>$event->getLieu()
        ]);
        echo $query->rowCount();
    } catch (PDOException $e) {
        $e->getMessage();
    }
}

}


?>