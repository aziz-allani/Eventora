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
                <br>
                <div class="container">
		<div class="rating-wrap">
			<div class="center">
				<fieldset class="rating">
					<input type="radio" id="star5" name="rating" value="5"/><label for="star5" class="full" title="Awesome"></label>
					<input type="radio" id="star4.5" name="rating" value="4.5"/><label for="star4.5" class="half"></label>
					<input type="radio" id="star4" name="rating" value="4"/><label for="star4" class="full"></label>
					<input type="radio" id="star3.5" name="rating" value="3.5"/><label for="star3.5" class="half"></label>
					<input type="radio" id="star3" name="rating" value="3"/><label for="star3" class="full"></label>
					<input type="radio" id="star2.5" name="rating" value="2.5"/><label for="star2.5" class="half"></label>
					<input type="radio" id="star2" name="rating" value="2"/><label for="star2" class="full"></label>
					<input type="radio" id="star1.5" name="rating" value="1.5"/><label for="star1.5" class="half"></label>
					<input type="radio" id="star1" name="rating" value="1"/><label for="star1" class="full"></label>
					<input type="radio" id="star0.5" name="rating" value="0.5"/><label for="star0.5" class="half"></label>
				</fieldset>
			</div>
		</div>
	</div>
	<script src="star-ratings.js"></script>
  <link rel="stylesheet" href="style.css">
                </div>
            </div>
        <?php } ?>
          

        </div>

      </div>
    </section><?php require "footer.php"; ?>
