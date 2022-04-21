
<?php
 	include "../Core/TypeCore.php";
    include_once 'model/type.php';
    $error = "";

    $type= null;

    $typeCore = new typeCore();
    if (
        isset($_POST["id"]) &&
		isset($_POST["type"]) &&		
        isset($_POST["contenu"]) 

    ) {
        if (
            !empty($_POST["id"]) && 
            !empty($_POST["type"]) && 
			      !empty($_POST["contenu"]) 

        
        ) {
            $type= new type(
                $_POST['id'],
				$_POST['type'],
                $_POST['contenu']

            );
            $typeCore->modifiertype($type, $_POST["id"]);
            header('Location:addtype.php');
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
				$type = $typeCore->recuperer($_POST['id']);
				
		?>
      <div class="container mt-3">
<form action="" method="POST">
    <input type="hidden" name="id" value="<?php echo $type['id']; ?>">
    <h2 style="text-align:center"  > Modifier type</h2>
    <th>
    <div class="form-group">
      <label>Type</label>
      <input type="text" name="type" placeholder="Enter your type name" required minlength="4" class="form-control" value="<?php echo $type['type']; ?>">
    </div>
    </th>  

    </th>
    <th>
    <div class="form-group">
      <label>contenu</label>
      <input type="text" name="contenu" placeholder="Enter your type contenu"required minlength="4" class="form-control" value="<?php echo $type['contenu']; ?>">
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

        <form action="affichertype.php">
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







