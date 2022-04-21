<?php
require("inc/db.php");

if ($_POST) {
    $barcode = trim($_POST['barcode']);
    $name    = trim($_POST['name']);
    $price   = (float) $_POST['price'];
    $qty     = (int) $_POST['qty'];
    $img   = trim($_POST['img']);
    $description = trim($_POST['description']);

    try {
        $sql = 'INSERT INTO products(barcode, name, price, qty, img, description)
                VALUES(:barcode, :name, :price, :qty, :img, :description)';

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":barcode", $barcode);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":qty", $qty);
        $stmt->bindParam(":img", $img);
        $stmt->bindParam(":description", $description);
        $stmt->execute();
        if ($stmt->rowCount()) {
            header("Location: create.php?status=created");
            exit();
        }
        header("Location: create.php?status=fail_create");
        exit();
    } catch (Exception $e) {
        echo "Error " . $e->getMessage();
        exit();
    }
} else {
    header("Location: create.php?status=fail_create");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Basic PHP and MySQL application using PHP Data Object and Bootstarp 4">
    <meta name="author" content="Sok Kimsoeurn">
    <link rel="icon" href="images/favicon.ico">

    <title>modification produit tous equipement</title>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/6f636db11c.js"></script>
    <link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
  </head>

  <body>
    <!-- Start Navabar-->
    <nav class="navbar navbar-expand-md navbar-dark bg-danger fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">Innovateur</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
  
            <div class="collapse navbar-collapse" id="navbarsExampleDefault">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
                    </li>
                </ul>
                <form class="form-inline my-2 my-lg-0">
                    <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search">
                </form>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <!-- Start Hero Image -->
    <div <img src="../images/wallpapper.jpg" alt="" class="img-fluid img-thumbnail">>
        <div class="hero-text">
            <h1>modification produit</h1>
            <p>tous produit</p>
            <button class="btn btn-success btn-lg">main page</button>
        </div>
    </div>
    <!-- End Hero Image -->
    <div class="container">
        <!-- Modal Confirm Delete -->
        <div class="modal fade" id="modal-delete">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-trash"></i> Delete</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Do you want to delete product <strong>Product name</strong> ?</p>
                    </div>
                    <div class="modal-footer">
                        <a href="#" class="btn btn-outline-success">Save changes</a>
                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Modal -->
        <!-- Create Form -->
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <strong><i class="fa fa-plus"></i> Add New Product</strong>
            </div>
            <div class="card-body">
                <form action="#" method="post">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="barcode" class="col-form-label">Barcode</label>
                            <input type="text" class="form-control" id="barcode" name="barcode" placeholder="Barcode" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name" class="col-form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Name" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="price" class="col-form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" placeholder="Price" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="qty" class="col-form-label">Qty</label>
                            <input type="number" class="form-control" name="qty" id="qty" placeholder="Qty" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="image" class="col-form-label">Image</label>
                            <input type="text" class="form-control" name="image" id="image" placeholder="Image URL">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="note" class="col-form-label">Description</label>
                        <textarea name="description" id="" rows="5" class="form-control" placeholder="Description"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="fa fa-check-circle"></i> Save</button>
                </form>
            </div>
        </div>
        <!-- End create form -->
        <br>
        <!-- Table Product -->
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
            <strong><i class="fa fa-database"></i> Products</strong>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h5 class="card-title float-left">Table Products</h5>
                    <a href="#" class="btn btn-success float-right mb-3"><i class="fa fa-plus"></i> Add New</a>
                </div>
            </div>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th style="width: 20%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>001</td>
                        <td>Speaker JBL Charge 3</td>
                        <td>$240</td>
                        <td>12</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-light"><i class="fa fa-th-list"></i></a>
                            <a href="#" class="btn btn-sm btn-info"><i class="fa fa-edit"></i></a>
                            <a href="#" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
      </div>
      <!-- End Table Product -->
      <br>

      <?php include("inc/header.php") ?>
      <div class="container">
          <a href="index.php" class="btn btn-light mb-3"><< Go Back</a>
          <!-- Show  a Product -->
          <div class="card border-danger">
              <div class="card-header bg-danger text-white">
                  <strong><i class="fa fa-database"></i> Show Product</strong>
              </div>
              <div class="card-body">
                  <div class="row">
                      <div class="col-9">
                          <table class="table table-bordered table-striped">
                              <tr>
                                  <th>Barcode</th>
                                  <td><?= $product['barcode'] ?></td>
                                  <th>Name</th>
                                  <td><?= $product['name'] ?></td>
                              </tr>
                              <tr>
                                  <th>Price</th>
                                  <td>$<?= number_format($product['price'], 2) ?></td>
                                  <th>qty</th>
                                  <td><?= $product['qty'] ?></td>
                              </tr>
                              <tr>
                                  <th>Descriptoin</th>
                                  <td colspan="3"><?= $product['description'] ?></td>
                              </tr>
                          </table>
                      </div>
                      <div class="col-3">
                          <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="img-fluid img-thumbnail">
                      </div>
                  </div>
              </div>
          </div>
          ?>
          <!-- End Show a product -->
        <br>
    </div><!-- /.container -->

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
          <span class="text-muted">&copy; by Innovateur 2017</span>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
  </body>
</html>