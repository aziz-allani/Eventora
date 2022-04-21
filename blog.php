<?php require "header.php"; ?>
<?php 
    include "DB/Config.php";
    include "Core/BlogCore.php";

    $blogC = new BlogCore();

    $liste = $blogC->getblogs();
?>

    <section id="portfolio" class="wow fadeInUp">
      <div class="container">
        <div class="section-header">
          <h2>Our Blogs</h2>
          <p>Blogs  for the clients</p>
        </div>
      </div>


      <center><a href="addblog.php"><button class="btn btn-success">Ajouter un blog</button></a></center><br>

      <div class="container-fluid">
        <div class="row no-gutters">

          <?php foreach($liste as $blog) { ?>
                <div class="col-lg-3 col-md-4">
                <div class="portfolio-item wow fadeInUp">
                <a href="<?="images/".$event->image?>" class="portfolio-popup">
                    <img src="<?="images/".$blog->image?>" alt="">
                    <div class="portfolio-overlay">
                    <div class="portfolio-info"><h2 class="wow fadeInUp"><?=$blog->titre?><br> <?=$blog->description?><br> <?=$blog->date?><br> <?=$blog->lieu?></h2></div>
                    </div>
                </a>
                </div>
            </div>
        <?php } ?>
          

        </div>

      </div>
    </section><?php require "footer.php"; ?>
