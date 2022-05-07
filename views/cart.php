

<?php
include '../model/panier.php';
include '../controller/pan.php';
$panierC=new panierC();

$listepanier=$panierC->afficherPanier(); 
?>



<!DOCTYPE html>
<html lang="en">
<head>
<style>
.button {
  background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  padding: 7px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 13px;
  margin: 8px 2px;
  cursor: pointer;
}

.button1 {
  background-color: white; 
  color: blue; 
  border: 2px solid  #e7e7e7;
}

</style>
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

  <!-- =======================================================
    Theme Name: Reveal
    Theme URL: https://bootstrapmade.com/reveal-bootstrap-corporate-template/
    Author: BootstrapMade.com
    License: https://bootstrapmade.com/license/
  ======================================================= -->
</head>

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
          <li ><a href="index.html">Home</a></li>
          <li><a href="#about">About Us</a></li>
          <li><a href="#services">Services</a></li>
          <li>
            <img
              src="img/shopping-trolley--v2.png"
            />
          <li class="menu-active"><a href="cart.php">Panier</a></li>
          </li>
       
          <li ><a href="shop.php">SHOP</a></li>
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
         
        </ul>
      </nav><!-- #nav-menu-container -->
    </div>
  </header><!-- #header -->

  <!--==========================
    Intro Section
  ============================-->
  &nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;&nbsp;

 
 
  <form action="cart.php" method="POST" target="_blank" class="newsletter-inner">
     &nbsp;&nbsp;&nbsp;
                           <div class="row">
						   <div class="col-2">
						   </div>
						   <div class="col-10">
               <button type="trie"  name="trie"  class="button button1">Trie par prix</button>
             
               
</form>


<?php
    if (isset($_POST['trie']))
    {
      $n=$_POST['trie'];
     

    $bdd = new PDO ("mysql:host=localhost;dbname=projet","root","");
    $tree = $bdd->query("SELECT * FROM panier  order by prix");
    

    
      
          echo "<table class='table table-bordered table-striped'>";
              echo "<thead>";
                  echo "<tr>";
                      echo "<th>id</th>";
                      echo "<th>nom</th>";
                      echo "<th>prix</th>";
                      echo "<th>id_article</th>";
                     
                      
                  echo "</tr>";
              echo "</thead>";
              echo "<tbody>";
              while($result = $tree->fetch()){
                  echo "<tr>";
                      echo "<td>" . $result['id_panier'] . "</td>";
                      echo "<td>" . $result['nom'] . "</td>";
                      echo "<td>" . $result['prix'] . "</td>";
                      echo "<td>" . $result['id_article'] . "</td>";
                  
                      echo "<td>";
                      echo "<a href='' title='View Record' data-toggle='tooltip'><span class='glyphicon glyphicon-eye-open'></span></a>";
                      echo "<a href='update.php?id=". $result['id_panier'] ."' title='Update Record' data-toggle='tooltip'><span class='glyphicon glyphicon-pencil'></span></a>";
                      
                  echo "</td>";
                     
                  echo "</tr>";
              }
              echo "</tbody>";                            
          echo "</table>";
      
    while($result = $tree->fetch())
    {
      echo $result['id_panier'];
      echo $result['nom'];
      echo $result['prix'];
      echo $result['id_article'];

            
    }
  }?>



<form action="cart.php" method="POST" target="_blank" class="newsletter-inner">
						   &nbsp;&nbsp;&nbsp;&nbsp;
               <div class="form-group col-md-4">
								<input name="rechercher" class="form-control" placeholder="rechercher" required="" type="rechercher">

								<button type="submit"  name="submit"  class="btn">rechercher</button>
                </div>
								</div>
								</div>
							</form>
              &nbsp;&nbsp;&nbsp;
							<?php
    if (isset($_POST['submit']))
    {
      $id_panier=$_POST['rechercher'];
     

    $bdd = new PDO ("mysql:host=localhost;dbname=projet","root","");
    $tree = $bdd->query("SELECT * FROM panier WHERE id_panier='$id_panier'");
    

    
      
          echo "<table class='table table-bordered table-striped'>";
              echo "<thead>";
                  echo "<tr>";
                      echo "<th>id</th>";
                      echo "<th>nom</th>";
                      echo "<th>prix</th>";
                      echo "<th>id_article</th>";
                     
                      
                  echo "</tr>";
              echo "</thead>";
              echo "<tbody>";
              while($result = $tree->fetch()){
                  echo "<tr>";
                      echo "<td>" . $result['id_panier'] . "</td>";
                      echo "<td>" . $result['nom'] . "</td>";
                      echo "<td>" . $result['prix'] . "</td>";
                      echo "<td>" . $result['id_article'] . "</td>";
                  
                      echo "<td>";
                      echo "<a href='' title='View Record' data-toggle='tooltip'><span class='glyphicon glyphicon-eye-open'></span></a>";
                      echo "<a href='update.php?id=". $result['id_panier'] ."' title='Update Record' data-toggle='tooltip'><span class='glyphicon glyphicon-pencil'></span></a>";
                      
                  echo "</td>";
                     
                  echo "</tr>";
              }
              echo "</tbody>";                            
          echo "</table>";
      
    while($result = $tree->fetch())
    {
      echo $result['id_panier'];
      echo $result['nom'];
      echo $result['prix'];
      echo $result['id_article'];

            
    }
  } else {
    ?>

<div class="shopping-cart section">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<!-- Shopping Summery -->
					<table class="table shopping-summery">
						<thead>
							<tr class="main-hading">
								<th>ID</th>
								<th>NOM</th>
								<th class="text-center"> PRIX</th>
								
								<th class="text-center">ID_ARTICLE</th> 
								<th class="text-center">retirer de panier</th>
               
							</tr>
						</thead>
						<tbody>

						<?php
						$s=0;
						$ss=0;
						$sss=1;
						$a=1;
            $k=1;
						 foreach($listepanier as $row) { ?>
							<tr>
								<td >  <?php echo $row['id_panier'] ?> </td>
								<td >  <?php echo $row['nom'] ?> </td>
								<td >  <?php echo $row['prix']  ?> DT</td>
								<?php  
                 $s=$s+ $row['prix']; ?>
								
								<td >  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row['id_article'] ?> </td>
								<td class="action" data-title="Remove">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <a href="supprimerpanier.php?id=<?php echo $row['id_panier'];?>">supprimer</a></td>
                 
                
							</tr>
              
						
							
					
			
							
							<?php } ?>
					

         









	</tbody>
					</table>
					<!--/ End Shopping Summery -->
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<!-- Total Amount -->
					<div class="total-amount">
						<div class="row">
							
							<div class="col-lg-4 col-md-7 col-12">
								<div class="right">
									<ul>
										
										<li class="last">You Pay :  <span><?php echo $s; ?> DT</span></li>
									</ul>
                  <?php } ?>
									<div class="button5">
                    
										
                    <a href="ajouterpanier1.php?somme=<?php ECHO $s;?>">checkout</a>
        
										<a href="shop.php" class="btn">Continue shopping</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!--/ End Total Amount -->
				</div>
			</div>
		</div>
	</div>























    <!--==========================
      Contact Section
    ============================-->
    <section id="contact" class="wow fadeInUp">
      <div class="container">
        <div class="section-header">
          <h2>Contact Us!</h2>
          <p></p>
        </div>

        <div class="row contact-info">

          <div class="col-md-4">
            <div class="contact-address">
              <i class="ion-ios-location-outline"></i>
              <h3>Address</h3>
              <address>ESPRIT,Avenue Fethi Zouhir</address>
            </div>
          </div>

          <div class="col-md-4">
            <div class="contact-phone">
              <i class="ion-ios-telephone-outline"></i>
              <h3>Phone Number</h3>
              <p><a href="tel:26354521">+216 26354521</a></p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="contact-email">
              <i class="ion-ios-email-outline"></i>
              <h3>Email</h3>
              <p><a href="Innovators@Esprit.com">Innovators@Esprit.com</a></p>
            </div>
          </div>

        </div>
      </div>

      <div id="google-map" data-latitude="40.713732" data-longitude="-74.0092704"></div>

           <!-- #Report -->
     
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

</body>
</html>
