<?php require "header.php"; ?>

<form action="Core/addblog.php" method="post" enctype="multipart/form-data">
    <table border="1">
        <tr>
            <td>Titre : </td>
            <td><input type="text" name="titre" >
        </tr>

        <tr>
            <td>Description : </td>
            <td><input type="text" name="description" ></td>
        </tr>

        <tr>
            <td>Date : </td>
            <td><input type="date" name="date" ></td>
        </tr>

        <tr>
            <td>Lieu : </td>
            <td><input type="text" name="lieu" ></td>
        </tr>

        <tr>
            <td>Image : </td>
            <td><input type="file" name="image" ></td>
        </tr>

        <tr>
            <td><input type="submit" name="submit" value="Confirmer" ></td>
        </tr>

    </table>
</form>

<?php require "footer.php"; ?>
