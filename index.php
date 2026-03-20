<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Accueil - TheRewindShop</title>

	<link rel="shortcut icon" type="image/png" href="assets/img/logo-cd-mini.png">
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/all.min.css">
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/owl.carousel.css">
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<link rel="stylesheet" href="assets/css/animate.css">
	<link rel="stylesheet" href="assets/css/meanmenu.min.css">
	<link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/responsive.css">

</head>
<body>

    <?php 
        $page_active = 'accueil';
        $chemin_racine = './';
        include 'views/includes/header.php';
    ?>


	<div class="hero-area hero-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-9 offset-lg-2 text-center">
					<div class="hero-text">
						<div class="hero-text-tablecell">
							<h1>The Rewind Store</h1>
							<div class="hero-btns">
								<a href="views/client/boutique.php" class="boxed-btn">Boutique</a>
								<a href="views/client/consultation.php" class="bordered-btn">Consultation</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<main>
	<div class="list-section pt-80 pb-80">
		<div class="container">

			<div class="row">
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center">
						<div class="list-icon">
							<i class="fas fa-shipping-fast"></i>
						</div>
						<div class="content">
							<h3>Envoi gratuit</h3>
							<p>En France Métropolitaine</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center">
						<div class="list-icon">
							<i class="fas fa-phone-volume"></i>
						</div>
						<div class="content">
							<h3>Nous Contacter</h3>
							<p>9h-19h tous les jours</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="list-box d-flex justify-content-start align-items-center">
						<div class="list-icon">
							<i class="fas fa-sync"></i>
						</div>
						<div class="content">
							<h3>Retour</h3>
							<p>3 jours pour retourner les articles</p>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>

	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text">Nos</span> DVD</h3>
					</div>
				</div>
			</div>

			<div class="row">
				<?php 
                require_once 'orm/PDOConnexion.class.php';
                require_once 'orm/Film.class.php';
                
                $pdo = PDOConnexion::getInstance();
                $topFilms = Film::getTopRentedWithRevenue($pdo, 3);
                
                foreach($topFilms as $film): 
                ?>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="views/client/boutique.php"><img src="assets/img/cd.png" alt=""></a>
						</div>
						<h3><?php echo htmlspecialchars($film['title']); ?></h3>
						<p class="product-price"><span>Location</span> <?php echo $film['rental_rate']; ?>€ </p>
						<a href="views/client/boutique.php" class="cart-btn">Voir plus</a>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</main>

    <?php 
        $page_active = 'accueil';
        $chemin_racine = './';
        include 'views/includes/footer.php';
    ?>

	<script src="assets/js/jquery-1.11.3.min.js"></script>
	<script src="assets/bootstrap/js/bootstrap.min.js"></script>
	<script src="assets/js/jquery.countdown.js"></script>
	<script src="assets/js/jquery.isotope-3.0.6.min.js"></script>
	<script src="assets/js/waypoints.js"></script>
	<script src="assets/js/owl.carousel.min.js"></script>
	<script src="assets/js/jquery.magnific-popup.min.js"></script>
	<script src="assets/js/jquery.meanmenu.min.js"></script>
	<script src="assets/js/sticker.js"></script>
	<script src="assets/js/main.js"></script>
</body>
</html>