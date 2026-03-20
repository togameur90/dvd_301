<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>À Propos - TheRewindShop</title>

    <link rel="shortcut icon" type="image/png" href="../../assets/img/logo-cd-mini.png">
    
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700|Poppins:400,700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/owl.carousel.css">
    <link rel="stylesheet" href="../../assets/css/magnific-popup.css">
    <link rel="stylesheet" href="../../assets/css/animate.css">
    <link rel="stylesheet" href="../../assets/css/meanmenu.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="../../assets/css/responsive.css">
</head>
<body>
    
    <?php
		$page_active = 'propos';
		$chemin_racine = '../../';
		include '../includes/header.php';
	?> 

<main>
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Redécouvrez le cinéma</p>
                        <h1>Notre Histoire</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="feature-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="featured-text">
                        <h2 class="pb-3">Pourquoi <span class="orange-text">The Rewind Shop</span> ?</h2>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 mb-4 mb-md-5">
                                <div class="list-box d-flex">
                                    <div class="list-icon"><i class="fas fa-film"></i></div>
                                    <div class="content">
                                        <h3>Catalogue Riche</h3>
                                        <p>Une collection immense de DVDs, des grands classiques aux pépites introuvables, classés par catégories et acteurs.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-5 mb-md-5">
                                <div class="list-box d-flex">
                                    <div class="list-icon"><i class="fas fa-certificate"></i></div>
                                    <div class="content">
                                        <h3>Expérience Authentique</h3>
                                        <p>Nous croyons à la valeur du support physique. Retrouvez le plaisir de tenir un film entre vos mains.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-5 mb-md-5">
                                <div class="list-box d-flex">
                                    <div class="list-icon"><i class="fas fa-search"></i></div>
                                    <div class="content">
                                        <h3>Recherche Intuitive</h3>
                                        <p>Trouvez votre prochain film préféré en filtrant par année, langue ou vos acteurs favoris.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="list-box d-flex">
                                    <div class="list-icon"><i class="fas fa-user-friends"></i></div>
                                    <div class="content">
                                        <h3>Communauté</h3>
                                        <p>Gérez vos locations facilement et partagez votre passion avec une équipe d'experts.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
        </div>
    </div>

    <section class="shop-banner">
        <div class="container">
            <h3>Le cinéma à la maison <br> avec nos <span class="orange-text">Offres Découverte...</span></h3>
            <div class="sale-percent"><span>Dès</span>0.99€ <span>/loc</span></div>
            <a href="boutique.php" class="cart-btn btn-lg">Voir le catalogue</a>
        </div>
    </section>

    <div class="mt-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3>Notre <span class="orange-text">Équipe</span></h3>
                    <p>Des passionnés du 7ème art dédiés à vous fournir la meilleure expérience de location.</p>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center"> 
            
            <div class="col-lg-4 col-md-6">
                <div class="single-team-item">
                    <div class="team-bg team-bg-1"></div>
                    <h4>Jean Dupont <span>Fondateur & Cinéphile</span></h4>
                    <ul class="social-link-team">
                        <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="single-team-item">
                    <div class="team-bg team-bg-2"></div>
                    <h4>Marie Curie <span>Responsable Catalogue</span></h4>
                    <ul class="social-link-team">
                        <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="single-team-item">
                    <div class="team-bg team-bg-3"></div>
                    <h4>Simon Astier <span>Expert Technique</span></h4>
                    <ul class="social-link-team">
                        <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="single-team-item">
                    <div class="team-bg team-bg-4"></div>
                    <h4>Théo Dort<span>Employé et vendeur</span></h4>
                    <ul class="social-link-team">
                        <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="single-team-item">
                    <div class="team-bg team-bg-5"></div>
                    <h4>Patrick Chataigner<span>Vendeur et Rockeur</span></h4>
                    <ul class="social-link-team">
                        <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>
            
        </div>
        </div>
</div>

    <div class="testimonail-section mt-80 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1 text-center">
                    <div class="testimonial-sliders">
                        <div class="single-testimonial-slider">
                            <div class="client-avater">
                                <img src="../../assets/img/avaters/avatar1.png" alt="">
                            </div>
                            <div class="client-meta">
                                <h3>Sophie L. <span>Cliente fidèle</span></h3>
                                <p class="testimonial-body">
                                    " Enfin un site qui permet de retrouver des vieux films introuvables sur Netflix ! La recherche par acteur est super pratique. "
                                </p>
                                <div class="last-icon"><i class="fas fa-quote-right"></i></div>
                            </div>
                        </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
		$page_active = 'propos';
		$chemin_racine = '../../';
		include '../includes/footer.php';
	?> 
    
    <script src="../../assets/js/jquery-1.11.3.min.js"></script>
    <script src="../../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../../assets/js/jquery.countdown.js"></script>
    <script src="../../assets/js/jquery.isotope-3.0.6.min.js"></script>
    <script src="../../assets/js/waypoints.js"></script>
    <script src="../../assets/js/owl.carousel.min.js"></script>
    <script src="../../assets/js/magnific-popup.min.js"></script>
    <script src="../../assets/js/meanmenu.min.js"></script>
    <script src="../../assets/js/sticker.js"></script>
    <script src="../../assets/js/main.js"></script>

</body>
</html>