<?php
session_start();

require_once '../../orm/PDOConnexion.class.php'; 
require_once '../../orm/Film.class.php';

$page_active = 'shop';
$chemin_racine = '../../';

if (!isset($_SESSION['store_id'])) {
    header('Location: choix_boutique.php');
    exit;
}
$store_id = $_SESSION['store_id'];
$store_city = $_SESSION['store_city'] ?? 'Boutique';

$pdo = PDOConnexion::getInstance();

$categoriesList = Film::getAllCategories($pdo);
$languagesList = Film::getAllLanguages($pdo);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$limit = 12; 
$offset = ($page - 1) * $limit;

$filters = [
    'search'   => $_GET['search'] ?? null,
    'actor'    => $_GET['actor'] ?? null,
    'category' => $_GET['category'] ?? null,
    'year'     => $_GET['year'] ?? null,
    'language' => $_GET['language'] ?? null,
    'sort'     => $_GET['sort'] ?? null,
    'store_id' => $store_id
];

$films = Film::getAll($pdo, $filters, $limit, $offset);

$total_films = Film::countAll($pdo, $filters);
$total_pages = ceil($total_films / $limit);

$queryParams = http_build_query($filters);

include '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Boutique - TheRewindShop</title>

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

    <style>
        .film-card { border: 1px solid #eee; background: #fff; padding: 25px; margin-bottom: 30px; border-radius: 5px; transition: all 0.3s ease; position: relative; height: 100%; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 5px 15px rgba(0,0,0,0.05); cursor: pointer; }
        .film-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(242, 129, 35, 0.2); border-color: #F28123; }
        .film-link { text-decoration: none; color: inherit; display: contents; }
        .film-category-badge { display: inline-block; background-color: #F28123; color: #fff; padding: 5px 10px; font-size: 12px; border-radius: 20px; font-weight: 700; text-transform: uppercase; margin-bottom: 15px; }
        .film-meta-info { font-size: 12px; color: #999; margin-bottom: 10px; font-weight: 600; }
        .film-meta-info i { margin-right: 4px; color: #F28123; }
        .film-title { font-size: 18px; font-weight: 700; color: #051922; margin-bottom: 5px; text-transform: uppercase; line-height: 1.3; }
        .film-actors { font-size: 13px; color: #888; margin-bottom: 15px; font-style: italic; }
        .film-actors i { margin-right: 5px; color: #F28123; }
        .film-desc { font-size: 13px; color: #666; margin-bottom: 20px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .film-price-section { border-top: 1px dashed #ddd; padding-top: 15px; margin-top: auto; display: flex; justify-content: space-between; align-items: center; }
        .film-price { font-size: 24px; font-weight: 700; color: #051922; }
        .film-price span { font-size: 12px; color: #888; font-weight: 400; display: block; }

        .filter-box { background: #f5f5f5; padding: 20px; border-radius: 5px; margin-bottom: 50px; }
        
        .filter-row { 
            display: flex; 
            align-items: flex-end; 
            gap: 15px; 
            flex-wrap: wrap; 
        }
        
        .filter-item { 
            flex: 1; 
            min-width: 140px; 
        }
        
        .filter-item-btn { 
            flex: 0 0 auto; 
            min-width: auto;
        }
        
        .filter-item label { 
            font-size: 13px; margin-bottom: 5px; font-weight: 700; display: block; 
            line-height: 1.5; white-space: nowrap; 
        }
        
        .filter-box input[type="text"], 
        .filter-box input[type="number"], 
        .filter-box select, 
        .filter-box .boxed-btn {
            height: 45px !important;
            line-height: 45px;
            padding: 0 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 100% !important; 
            background-color: #fff;
            box-sizing: border-box; 
            font-size: 14px;
            margin-bottom: 0 !important; 
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
        
        .filter-box .boxed-btn {
            padding: 0 20px;
            border: none;
            cursor: pointer;
            background-color: #F28123; 
            color: #fff;
            display: flex; justify-content: center; align-items: center;
        }
        .filter-box .boxed-btn:hover { background-color: #051922; color: #fff; }

        .pagination-wrap ul { display: flex; justify-content: center; gap: 8px; list-style: none; padding: 0; margin: 0; flex-wrap: wrap; }
        .pagination-wrap ul li a, .pagination-wrap ul li span { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background-color: #fff; border: 1px solid #eee; color: #051922; font-weight: 600; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.05); font-size: 14px; }
        .pagination-wrap ul li a:hover { background-color: #F28123; color: #fff; border-color: #F28123; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(242, 129, 35, 0.3); }
        .pagination-wrap ul li a.active { background-color: #051922; color: #fff; border-color: #051922; pointer-events: none; }
        .pagination-dots { border: none !important; background: transparent !important; box-shadow: none !important; color: #999 !important; }
    </style>
</head>
<body>

    <main>
        <div class="breadcrumb-section breadcrumb-bg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2 text-center">
                        <div class="breadcrumb-text">
                            <p>Catalogue : <?php echo htmlspecialchars($store_city); ?></p>
                            <h1>Catalogue Vidéo</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-section mt-150 mb-150">
            <div class="container">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="filter-box">
                            <h4 class="mb-3">Recherche rapide (<?php echo $total_films; ?> films)</h4>
                            <form action="boutique.php" method="GET">
                                <div class="filter-row">
                                    <div class="filter-item">
                                        <label>Titre</label>
                                        <input type="text" name="search" class="form-control" placeholder="Batman..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                    </div>
                                    <div class="filter-item">
                                        <label>Acteur</label>
                                        <input type="text" name="actor" class="form-control" placeholder="J. Depp..." value="<?php echo isset($_GET['actor']) ? htmlspecialchars($_GET['actor']) : ''; ?>">
                                    </div>
                                    <div class="filter-item">
                                        <label>Genre</label>
                                        <select name="category" class="form-control">
                                            <option value="">Tous</option>
                                            <?php foreach($categoriesList as $catName): ?>
                                                <option value="<?php echo htmlspecialchars($catName); ?>" <?php if(isset($_GET['category']) && $_GET['category'] == $catName) echo 'selected'; ?>>
                                                    <?php echo htmlspecialchars($catName); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="filter-item">
                                        <label>Année</label>
                                        <input type="number" name="year" class="form-control" placeholder="2000" min="1900" max="2100" value="<?php echo isset($_GET['year']) ? htmlspecialchars($_GET['year']) : ''; ?>">
                                    </div>

                                    <div class="filter-item">
                                        <label>Langue</label>
                                        <select name="language" class="form-control">
                                            <option value="">Toutes</option>
                                            <?php foreach($languagesList as $langName): ?>
                                                <option value="<?php echo htmlspecialchars($langName); ?>" <?php if(isset($_GET['language']) && $_GET['language'] == $langName) echo 'selected'; ?>>
                                                    <?php echo htmlspecialchars($langName); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="filter-item">
                                        <label>Trier par</label>
                                        <select name="sort" class="form-control">
                                            <option value="title_asc" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'title_asc') echo 'selected'; ?>>A-Z</option>
                                            <option value="price_asc" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'price_asc') echo 'selected'; ?>>Prix -</option>
                                            <option value="price_desc" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'price_desc') echo 'selected'; ?>>Prix +</option>
                                            <option value="year_desc" <?php if(isset($_GET['sort']) && $_GET['sort'] == 'year_desc') echo 'selected'; ?>>Récents</option>
                                        </select>
                                    </div>

                                    <div class="filter-item filter-item-btn">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="boxed-btn"><i class="fas fa-search"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <?php if (count($films) > 0): ?>
                        <?php foreach ($films as $film): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <a href="single-product.php?id=<?php echo $film->film_id; ?>" class="film-link">
                                    <div class="film-card">
                                        <div class="film-header">
                                            <span class="film-category-badge">
                                                <?php echo !empty($film->category_name) ? htmlspecialchars($film->category_name) : 'Général'; ?>
                                            </span>
                                        </div>
                                        <div class="film-content">
                                            <h3 class="film-title"><?php echo htmlspecialchars($film->title); ?></h3>
                                            
                                            <div class="film-meta-info">
                                                <i class="fas fa-calendar-alt"></i> <?php echo $film->release_year; ?> 
                                                &nbsp;|&nbsp; 
                                                <i class="fas fa-language"></i> 
                                                <?php echo !empty($film->language_name) ? trim($film->language_name) : 'VO'; ?>
                                            </div>

                                            <p class="film-actors">
                                                <i class="fas fa-user-tag"></i> 
                                                <?php echo htmlspecialchars($film->actors_list); ?>
                                            </p>
                                            
                                            <span class="film-desc">
                                                <?php echo ucfirst(strtolower(htmlspecialchars($film->description))); ?>
                                            </span>
                                        </div>
                                        
                                        <div class="film-price-section">
                                            <div class="film-price">
                                                <?php echo htmlspecialchars($film->rental_rate); ?> €
                                                <span>Location <?php echo $film->rental_duration; ?> jours</span>
                                            </div>
                                            <div class="cart-btn"><i class="fas fa-eye"></i> Voir</div>
                                        </div>
                                        
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <h3 style="color: #888;">Aucun film ne correspond à votre recherche.</h3>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="pagination-wrap">
                            <ul>
                                <?php if($page > 1): ?>
                                    <li><a href="?page=<?php echo $page - 1; ?>&<?php echo $queryParams; ?>"><i class="fas fa-angle-left"></i></a></li>
                                <?php endif; ?>

                                <?php
                                $range = 2; 
                                if($page == 1) { echo '<li><a href="#" class="active">1</a></li>'; } 
                                else { echo '<li><a href="?page=1&'.$queryParams.'">1</a></li>'; }

                                if ($page - $range > 2) { echo '<li><span class="pagination-dots">...</span></li>'; }

                                for ($i = max(2, $page - $range); $i <= min($total_pages - 1, $page + $range); $i++) {
                                    if ($i == $page) { echo '<li><a href="#" class="active">' . $i . '</a></li>'; } 
                                    else { echo '<li><a href="?page=' . $i . '&' . $queryParams . '">' . $i . '</a></li>'; }
                                }

                                if ($page + $range < $total_pages - 1) { echo '<li><span class="pagination-dots">...</span></li>'; }

                                if ($total_pages > 1) {
                                    if($page == $total_pages) { echo '<li><a href="#" class="active">' . $total_pages . '</a></li>'; } 
                                    else { echo '<li><a href="?page=' . $total_pages . '&' . $queryParams . '">' . $total_pages . '</a></li>'; }
                                }
                                ?>

                                <?php if($page < $total_pages): ?>
                                    <li><a href="?page=<?php echo $page + 1; ?>&<?php echo $queryParams; ?>"><i class="fas fa-angle-right"></i></a></li>
                                <?php endif; ?>
                            </ul>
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