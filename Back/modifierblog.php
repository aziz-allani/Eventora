
<?php
 	include "../Core/BlogCore.php";
    include_once 'model/blog.php';
    $error = "";

    $blog= null;

    $BlogCore = new BlogCore();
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
            $blog= new blog(
                $_POST['id'],
				        $_POST['titre'],
                $_POST['description'],
                $_POST['date'],
                $_POST['lieu']

            );
            $BlogCore->modifierblog($blog, $_POST["id"]);
            header('Location:addblog.php');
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
				$blog = $BlogCore->recuperer($_POST['id']);
				
		?>
      <div class="container mt-3">
<form action="" method="POST">
    <input type="hidden" name="id" value="<?php echo $blog['id']; ?>">
    <h2 style="text-align:center"  > Modifier blog</h2>
    <th>
    <div class="form-group">
      <label>Nom blog</label>
      <input type="text" name="titre" placeholder="Enter your blog name"required minlength="4" class="form-control" value="<?php echo $blog['titre']; ?>">
    </div>
    </th>  

    </th>
    <th>
    <div class="form-group">
      <label>Review</label>
      <textarea type="text" name="description" placeholder="Enter your blog description"required minlength="4" class="form-control" value="<?php echo $blog['description']; ?>"></textarea>
    </div>
    </th>
    <div class="form-group">
      <label>Date</label>
      <input type="date" name="date" placeholder="Enter your blog date" class="form-control"required minlength="4" value="<?php echo $blog['date']; ?>">
    </div>
    </th>
    <div class="form-group">
      <label>lieu</label>
      <input type="text" name="lieu" placeholder="Enter your blog location" class="form-control"required minlength="4" value="<?php echo $blog['lieu']; ?>">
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

        <form action="afficherblog.php">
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







