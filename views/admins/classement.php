<?php
session_start();
require_once("../../orm/PDOConnexion.class.php");
require_once("../../orm/Category.class.php");
require_once("../../orm/Film.class.php");

if ((!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) && !isset($_SESSION['staff_id'])) {
    header("Location: ../client/connexion.php");
    exit();
}

$staff_store_id = $_SESSION['staff_store_id'] ?? 1;

$pdo = PDOConnexion::getInstance();

$topRentedCategories = Category::getTopRented($pdo, 5, $staff_store_id);
$topRevenueCategories = Category::getTopRevenue($pdo, 5, $staff_store_id);

if (method_exists('Film', 'getTopRentedWithRevenue')) {
    $topFilms = Film::getTopRentedWithRevenue($pdo, 10, $staff_store_id);
} else {
    $topFilms = []; 
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Classements - TheRewindShop</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="../../assets/css/responsive.css">
    <style>
        .ranking-card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-top: 4px solid #F28123;
        }
        .ranking-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #051922;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .table thead th {
            background-color: #051922;
            color: #fff;
            border: none;
        }
        .badge-rank {
            background-color: #F28123;
            color: #fff;
            width: 25px;
            height: 25px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 0.8rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php
    $page_active = 'admin_classement'; 
    $chemin_racine = '../../';
    include '../includes/header.php';
?> 

<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Administrateur (Store <?php echo $staff_store_id; ?>)</p>
                    <h1>Classements - Store <?php echo $staff_store_id; ?></h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-150 mb-150">
    <div class="container">
        
        <div class="row">
            <!-- Section: Catégories les plus louées -->
            <div class="col-lg-6">
                <div class="ranking-card">
                    <div class="ranking-title"><i class="fas fa-chart-pie"></i> Top 5 Catégories (Volume)</div>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Catégorie</th>
                                <th class="text-center">Locations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($topRentedCategories as $index => $cat): ?>
                            <tr>
                                <td><span class="badge-rank"><?php echo $index + 1; ?></span></td>
                                <td><?php echo htmlspecialchars($cat['name']); ?></td>
                                <td class="text-center font-weight-bold"><?php echo $cat['rental_count']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Section: Catégories les plus rentables -->
            <div class="col-lg-6">
                <div class="ranking-card">
                    <div class="ranking-title"><i class="fas fa-coins"></i> Top 5 Catégories (Revenus)</div>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Catégorie</th>
                                <th class="text-right">Revenu Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($topRevenueCategories as $index => $cat): ?>
                            <tr>
                                <td><span class="badge-rank"><?php echo $index + 1; ?></span></td>
                                <td><?php echo htmlspecialchars($cat['name']); ?></td>
                                <td class="text-right font-weight-bold" style="color: green;">
                                    <?php echo number_format($cat['total_revenue'], 2, ',', ' '); ?> €
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Section: Films les plus loués -->
            <div class="col-lg-12">
                <div class="ranking-card">
                    <div class="ranking-title"><i class="fas fa-film"></i> Top 10 Films (Popularité & Rentabilité)</div>
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Titre du Film</th>
                                <th class="text-center">Nb Locations</th>
                                <th class="text-right">Revenu Généré</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($topFilms as $index => $film): ?>
                            <tr>
                                <td><span class="badge-rank"><?php echo $index + 1; ?></span></td>
                                <td><span style="font-weight: 600;"><?php echo htmlspecialchars($film['title']); ?></span></td>
                                <td class="text-center big-text"><?php echo $film['rental_count']; ?></td>
                                <td class="text-right" style="color: green; font-weight: bold;">
                                    <?php echo number_format($film['total_revenue'], 2, ',', ' '); ?> €
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script src="../../assets/js/jquery-1.11.3.min.js"></script>
<script src="../../assets/bootstrap/js/bootstrap.min.js"></script>
<script src="../../assets/js/main.js"></script>

</body>
</html>
