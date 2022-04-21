
<?php
 	include "../Core/EventCore.php";
    include_once 'model/event.php';
    $error = "";

    $event= null;

    $EventCore = new EventCore();
    if (
        isset($_POST["id"]) &&
	     	isset($_POST["titre"]) &&		
        isset($_POST["description"]) && 
        isset($_POST["date"])&&
        isset($_POST["lieu"]) 
      
    ) {
        if (
            !empty($_POST["id"]) && 
            !empty($_POST["titre"]) && 
			      !empty($_POST["description"]) && 
            !empty($_POST["date"]) &&
            !empty($_POST["lieu"])
           
        
        ) {
            $event= new event(
                $_POST['id'],
				        $_POST['titre'],
                $_POST['description'],
                $_POST['date'],
                $_POST['lieu']

            );
            $EventCore->modifierevent($event, $_POST["id"]);
            header('Location:addevent.php');
        }
        else
            $error = "Missing information";
    }    
?>
<!DOCTYPE html>
<html lang="en">


<body>


			
		<?php
			if (isset($_POST['id'])){
				$event = $EventCore->recuperer($_POST['id']);
				
		?>
      <div class="container mt-3">
<form action="" method="POST">
    <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
    <h2 style="text-align:center"  > Modifier Event</h2>
    <th>
    <div class="form-group">
      <label>Nom evenement</label>
      <input type="text" name="titre" placeholder="Enter your event name"required minlength="4" class="form-control" value="<?php echo $event['titre']; ?>">
    </div>
    </th>  

    </th>
    <th>
    <div class="form-group">
      <label>description</label>
      <input type="text" name="description" placeholder="Enter your event description"required minlength="4" class="form-control" value="<?php echo $event['description']; ?>">
    </div>
    </th>
    <div class="form-group">
      <label>Date</label>
      <input type="date" name="date" placeholder="Enter your event date"required minlength="4" class="form-control" value="<?php echo $event['date']; ?>">
    </div>
    </th>
    <div class="form-group">
      <label>lieu</label>
      <input type="text" name="lieu" placeholder="Enter your event location"required minlength="4" class="form-control" value="<?php echo $event['lieu']; ?>">
    </div>
    </th>

                      
                <tr>
                    <td>
                        <input type="submit" value="Modifier" class="form-control btn btn-info"> 
                    </td>
                    <br>
                    <br>  
                    <td>
                    
                        
                  </td>
                </tr>
            </table>
        </form>

        <form action="afficherevent.php">
        <input type="submit" value="annuler" class="form-control btn btn-danger"> 
        </form>
    
    <?php
		}
		?>
         </tbody>
                        </table>
                    
                    </div>  
            </div>
         
        

    </body>
</html>







