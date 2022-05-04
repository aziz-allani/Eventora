<?php require "header.php"; ?>
<?php 
    include "DB/Config.php";
    include "Core/EventCore.php";

    $eventC = new EventCore();

    $liste = $eventC->getEvents();
?>

    <section id="portfolio" class="wow fadeInUp">
      <div class="container">
        <div class="section-header">
          <h2>Our Event Services</h2>
          <p>Events services we provide for the clients</p>
        </div>
      </div>


   

      <div class="container-fluid">
        <div class="row no-gutters">

          <?php foreach($liste as $event) { ?>
                <div class="col-lg-3 col-md-4">
                <div class="portfolio-item wow fadeInUp">
                <a href="<?="images/".$event->image?>" class="portfolio-popup">
                    <img src="<?="images/".$event->image?>" alt="">
                    <div class="portfolio-overlay">
                    <div class="portfolio-info"><h2 class="wow fadeInUp"><?=$event->titre?> <br> <?=$event->description?> <br> <?=$event->date?> </h2></div>
                    </div>
                </a>
                </div>
            </div>
        <?php } ?>
          

        </div>

      </div>
    </section><?php require "footer.php"; ?>
