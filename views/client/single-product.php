<?php
session_start();

require_once '../../orm/PDOConnexion.class.php'; 
require_once '../../orm/Film.class.php';

$page_active = 'shop';
$chemin_racine = '../../'; 

$film_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$pdo = PDOConnexion::getInstance();
$film = Film::getById($pdo, $film_id);

if (!$film) {
    header("Location: boutique.php");
    exit();
}

include '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?php echo htmlspecialchars($film->title); ?> - TheRewindShop</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/img/logo-cd-mini.png">
    
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700|Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="../../assets/css/responsive.css">

    <style>
        .single-product-content h3 { font-size: 30px; font-weight: 700; margin-bottom: 15px; color: #051922; text-transform: uppercase; }
        .product-meta-data { margin-bottom: 20px; color: #888; }
        .product-meta-data span { margin-right: 15px; font-weight: 600; color: #F28123; }
        .single-product-pricing { font-size: 30px; font-weight: 700; color: #051922; margin-bottom: 20px; }
        .single-product-pricing small { font-size: 14px; color: #666; font-weight: 400; }
        
        .tech-sheet { background: #f9f9f9; padding: 20px; border-radius: 5px; margin-top: 30px; }
        .tech-sheet h5 { font-weight: 700; margin-bottom: 15px; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        .tech-sheet ul { list-style: none; padding: 0; margin: 0; }
        .tech-sheet li { border-bottom: 1px solid #eee; padding: 12px 0; display: flex; justify-content: space-between; align-items: center; }
        .tech-sheet li:last-child { border-bottom: none; }
        .tech-sheet li strong { color: #051922; }
        .tech-sheet li span { color: #555; text-align: right; max-width: 60%; }

        .breadcrumb-custom .breadcrumb-item a { color: #888; text-decoration: none; transition: 0.3s; }
        .breadcrumb-custom .breadcrumb-item a:hover { color: #F28123; }
        .breadcrumb-custom .breadcrumb-item.active { color: #F28123; font-weight: 600; }
        .breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before { content: ">"; }
    </style>
</head>
<body>
    
    <main>
        <div class="breadcrumb-section breadcrumb-bg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2 text-center">
                        <div class="breadcrumb-text">
                            <p>Fiche technique</p>
                            <h1>Détails du Film</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="single-product mt-150 mb-150">
            <div class="container">
                
                <div class="row mb-4">
                    <div class="col-lg-12">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-custom" style="background-color: transparent; padding-left: 0;">
                                <li class="breadcrumb-item"><a href="<?php echo $chemin_racine; ?>index.php">Accueil</a></li>
                                <li class="breadcrumb-item"><a href="boutique.php">Boutique</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($film->title); ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="row">
                    
                    <div class="col-md-5">
                        <div style="text-align: center; background: #f5f5f5; padding: 80px 20px; border-radius: 5px; height: 100%; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                            <i class="fas fa-film" style="font-size: 120px; color: #ddd; margin-bottom: 20px;"></i>
                            <div style="font-weight: bold; color: #aaa; text-transform: uppercase;">Boitier DVD / Blu-Ray</div>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="single-product-content">
                            
                            <h3><?php echo htmlspecialchars($film->title); ?></h3>
                            
                            <p class="product-meta-data">
                                <span><i class="fas fa-calendar"></i> <?php echo $film->release_year; ?></span>
                                
                                <span><i class="fas fa-tag"></i> 
                                    <?php echo !empty($film->category_name) ? htmlspecialchars($film->category_name) : 'Non classé'; ?>
                                </span>
                                
                                <span><i class="fas fa-language"></i> 
                                    <?php echo !empty($film->language_name) ? htmlspecialchars($film->language_name) : 'Inconnue'; ?>
                                </span>
                            </p>

                            <p class="single-product-pricing">
                                <?php echo htmlspecialchars($film->rental_rate); ?> € 
                                <small>/ <?php echo $film->rental_duration; ?> jours</small>
                            </p>

                            <p><?php echo ucfirst(strtolower(htmlspecialchars($film->description))); ?></p>

                            <div class="tech-sheet">
                                <h5>Informations Techniques</h5>
                                <ul>
                                    <li>
                                        <strong>Acteurs :</strong> 
                                        <span><?php echo !empty($film->actors_list) ? htmlspecialchars($film->actors_list) : 'Non renseignés'; ?></span>
                                    </li>
                                    <li>
                                        <strong>Durée du film :</strong> 
                                        <span><?php echo $film->length; ?> min</span>
                                    </li>
                                    <li>
                                        <strong>Année de sortie :</strong> 
                                        <span><?php echo $film->release_year; ?></span>
                                    </li>
                                    <li>
                                        <strong>Langue :</strong> 
                                        <span><?php echo !empty($film->language_name) ? htmlspecialchars($film->language_name) : 'Non renseigné'; ?></span>
                                    </li>
                                    <li>
                                        <strong>Caractéristiques spécifiques :</strong> 
                                        <span>
                                            <?php 
                                                echo !empty($film->special_features) ? htmlspecialchars(str_replace(',', ', ', $film->special_features)) : 'Aucun'; 
                                            ?>
                                        </span>
                                    </li>
                                    <li>
                                        <strong>Classification :</strong> 
                                        <span><?php echo htmlspecialchars($film->rating); ?></span>
                                    </li>
                                    <li>
                                        <strong>Coût de remplacement :</strong> 
                                        <span><?php echo $film->replacement_cost; ?> €</span>
                                    </li>
                                </ul>
                            </div>

                            <a href="boutique.php" class="btn btn-outline-secondary mt-4">
                                <i class="fas fa-arrow-left"></i> Retour au catalogue
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php
        $page_active = 'shop';
        $chemin_racine = '../../';
        include '../includes/footer.php';
    ?>

    <script src="../../assets/js/jquery-1.11.3.min.js"></script>
    <script src="../../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../../assets/js/main.js"></script>

</body>
</html>