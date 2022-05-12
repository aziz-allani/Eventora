<?PHP

  include_once "model/equipement.php";
  include_once "controller/equipementC.php";
  include_once "model/reservation.php";
  include_once "controller/reservationC.php";

  $idcal = null;
	$equipementC=new equipementC();
	$listeUsers=$equipementC->afficherequipements();

  $reservationC=new reservationC();
	$listeUsers1=$reservationC->afficherreservations();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Innovators</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicons -->
  <link href="img/favicon.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800|Montserrat:300,400,700" rel="stylesheet">

  <!-- Bootstrap CSS File -->
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="lib/animate/animate.min.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="lib/magnific-popup/magnific-popup.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="css/style.css" rel="stylesheet">
    <!-- datepicker -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
	<!-- Bootstrap Styles-->
  <link href="back2/assets/css/bootstrap.css" rel="stylesheet" />
     <!-- FontAwesome Styles-->
    <link href="back2/assets/css/font-awesome.css" rel="stylesheet" />
        <!-- Custom Styles-->
    <link href="back2/assets/css/custom-styles.css" rel="stylesheet" />
     <!-- Google Fonts-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
  <!-- =======================================================
    Theme Name: Reveal
    Theme URL: https://bootstrapmade.com/reveal-bootstrap-corporate-template/
    Author: BootstrapMade.com
    License: https://bootstrapmade.com/license/
  ======================================================= -->
</head>
<style> 
.ligne_horizontal { 
display: flex; 
flex-direction: row; 
} 

.ligne_horizontal:before, 
.ligne_horizontal:after { 
content: ""; 
flex: 1 1; 
border-bottom: 1px solid #adacac; 
margin: auto; 
} 

table {
  border-collapse: collapse;
  width: 70%;
}

th, td {
  text-align: left;
  padding: 30px;
}
</style> 
<body id="body">

  <!--==========================
    Top Bar
  ============================-->
  <section id="topbar" class="d-none d-lg-block">
    <div class="container clearfix">
      <div class="contact-info float-left">
        <i class="fa fa-envelope-o"></i> <a href="mailto:contact@example.com">Innovators@Esprit.com</a>
        <i class="fa fa-phone"></i> +216 26354521
      </div>
      <div class="social-links float-right">
        <a href="#" class="twitter"><i class="fa fa-twitter"></i></a>
        <a href="#" class="facebook"><i class="fa fa-facebook"></i></a>
        <a href="#" class="instagram"><i class="fa fa-instagram"></i></a>
        <a href="login/login.php" class="Login">Login</a>
        <a href="login/register.php" class="Create_Account">Create An Account</a>
      </div>
    </div>
  </section>

  <!--==========================
    Header
  ============================-->
  <header id="header">
    <div class="container">

      <div id="logo" class="pull-left">
        <h1><a href="#body"><img src="img/sad.png" alt="" title="" /></a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="menu-active"><a href="#body">Home</a></li>
          <li><a href="#about">About Us</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Events</a></li>
          <li><a href="#team">Team</a></li>
          <li class="menu-has-children"><a href="">Drop Down</a>
            <ul>
              <li><a href="#">Drop Down 1</a></li>
              <li><a href="#">Drop Down 3</a></li>
              <li><a href="#">Drop Down 4</a></li>
              <li><a href="#">Drop Down 5</a></li>
            </ul>
          </li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="#Report">Report</a></li>
          <li><a href="#">Basket</a>
            <img
              src="img/shopping-trolley--v2.png"
            />
            
          </li>
          <li><a href="haithem/index.php">Blog</a>
            <img
              src="img/blog.png"
            />
            
          </li>
        </ul>
      </nav><!-- #nav-menu-container -->
    </div>
  </header><!-- #header -->

     <!--==========================
      Our Portfolio Section
    ============================-->
    <section id="portfolio" class="wow fadeInUp">
      <div class="container">
        <div class="section-header">
          <br><br>
          <h2>equipement disponible</h2>
          <p>press on item to shop <a href="affichierlocation.php">
	<img src="img/hi.png" /></a></p>
        </div>
      </div>



        <center>
      <table >
            <thead>
                <tr>
                    <td>produit</td>
                    <td>Price</td>
                    <td>Price</td>
                    <td>type</td>
                    <td>reserver</td>
                </tr>
            </thead>
            <tbody>
             <?php 
                 /* isset($_GET['idcalendrier']);
                    $test = $_GET['idcalendrier'];*/
            ?> 
                    <?php foreach ($listeUsers as $user): ?>
                <tr>
                    <td class="img">
                    <div class="col-lg-10 col-md-4">
                                  <div class="portfolio-item wow fadeInUp">
                                  <a href="<?PHP echo $user['imgproduit']; ?>" class="portfolio-popup">
                                    <img src="<?PHP echo $user['imgproduit']; ?>"width="10%">
                                    <div class="portfolio-overlay">
                                      <div class="portfolio-info"><h2 class="wow fadeInUp"><?PHP echo $user['nomproduit']; ?></h2></div>
                                    </div>
                                  
                                  </div>   </a>
                                </div>                    </td>
                    <td>
                    <?PHP echo $user['nomproduit']; ?>
                    </td>
                    <td class="price">&dollar;<?PHP echo $user['price']; ?></td>
                    <td class="quantity">
                    <?PHP echo $user['typeproduit']; ?>
                    </td>
                    <td class="price"><div class="form-check form-switch">
                    <a href="ajoutreser.php?$idcalendrier=<?php echo "14" ?> & idproduitres=<?php echo $user['idproduit']; ?> & nomproduitres=<?php echo $user['nomproduit']; ?>& imgproduitres=<?php echo $user['imgproduit']; ?> & iddate=<?php echo $user['price']; ?>"class="btn btn-sm btn-info"><i class="fa fa-edit"></i></a> 
            </div></td>
                </tr><tr><td colspan="5"><div class="ligne_horizontal"></div></td></tr> 
                <?php endforeach; ?>
                </tbody>
              
              </table>
              <table>
              
                </table>
                    </center>


    </section><!-- #portfolio -->


    <section id="portfolio" class="wow fadeInUp">
      <div class="container">
        <div class="section-header">
          <br><br>
          <h2>equipement disponible</h2>
          <p>press on item to shop <a href="affichierlocation.php">
	<img src="img/hi.png" /></a></p>
        </div>
      </div>



        <center>
      <table >
            <thead>
                <tr>
                    <td></td>
                    <td>nom produit</td>
                    <td>date</td>
                    <td>type</td>
                    <td>annuler reservation</td>
                </tr>
            </thead>
            <tbody>
             <?php 
                 /* isset($_GET['idcalendrier']);
                    $test = $_GET['idcalendrier'];*/
            ?> 
                    <?php foreach ($listeUsers1 as $user): ?>
                <tr>
                    <td>
                    <?PHP echo $user['numres']; ?>
                    </td>
                    <td class="price"><?PHP echo $user['idproduitres']; ?></td>
                    <td class="quantity">
                    <?PHP echo $user['nomproduitres']; ?>
                    </td>
                    <td class="quantity">
                    <?PHP echo $user['iddate']; ?>
                    </td>
                    <td class="price"><div class="form-check form-switch">
                    <a href="deletereserver.php?numres=<?php echo $user['numres']; ?> "class="btn btn-sm btn-info"><i class="fa fa-edit"></i></a> 
            </div></td>
                </tr><tr><td colspan="5"><div class="ligne_horizontal"></div></td></tr> 
                <?php endforeach; ?>
                </tbody>
              
              </table>
              <table>
              
                </table>
                    </center>


    </section><!-- #portfolio -->
    <!--==========================
      Clients Section
    ============================-->

  <!--==========================
    Footer
  ============================-->
  <footer id="footer">
    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong>Reveal</strong>. All Rights Reserved
      </div>
      <div class="credits">
        <!--
          All the links in the footer should remain intact.
          You can delete the links only if you purchased the pro version.
          Licensing information: https://bootstrapmade.com/license/
          Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/buy/?theme=Reveal
        -->
        <a href="https://bootstrapmade.com/">Free Bootstrap Templates</a> by BootstrapMade
      </div>
    </div>
  </footer><!-- #footer -->

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <!-- JavaScript Libraries -->
  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/superfish/hoverIntent.js"></script>
  <script src="lib/superfish/superfish.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="lib/magnific-popup/magnific-popup.min.js"></script>
  <script src="lib/sticky/sticky.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD8HeI8o-c1NppZA-92oYlXakhDPYR7XMY"></script>
  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>
  <script src="back2/assets/js/jquery-1.10.2.js"></script>
      <!-- Bootstrap Js -->
    <script src="back2/assets/js/bootstrap.min.js"></script>
    <!-- Metis Menu Js -->
    <script src="back2/assets/js/jquery.metisMenu.js"></script>
      <!-- Custom Js -->
    <script src="back2/assets/js/custom-scripts.js"></script>

</body>
</html>
