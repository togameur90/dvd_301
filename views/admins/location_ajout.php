<?php
session_start();
if ((!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) && !isset($_SESSION['staff_id'])) {
    header("Location: ../client/connexion.php");
    exit();
}

$staff_store_id = $_SESSION['staff_store_id'] ?? 1;
$staff_id = $_SESSION['staff_id'] ?? 1;

require_once("../../orm/PDOConnexion.class.php");
require_once("../../orm/Rental.class.php");
require_once("../../orm/Film.class.php");
require_once("../../orm/Customer.class.php");
require_once("../../orm/Inventory.class.php");

$pdo = PDOConnexion::getInstance();
$msg = "";
$error = "";

$selected_customer = null;
$customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : (isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : null);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'rent') {
    $film_id = (int)$_POST['film_id'];
    
    if ($customer_id && $film_id) {
        $sqlInv = "SELECT i.inventory_id FROM inventory i 
                   LEFT JOIN rental r ON i.inventory_id = r.inventory_id AND r.return_date IS NULL
                   WHERE i.film_id = :fid AND i.store_id = :sid AND r.rental_id IS NULL
                   LIMIT 1";
        $stmtInv = $pdo->prepare($sqlInv);
        $stmtInv->bindValue(':fid', $film_id);
        $stmtInv->bindValue(':sid', $staff_store_id);
        $stmtInv->execute();
        $invRow = $stmtInv->fetch(PDO::FETCH_ASSOC);

        if ($invRow) {
            $inventory_id = $invRow['inventory_id'];
            $rental_id = Rental::create($pdo, $inventory_id, $customer_id, $staff_id);
            if ($rental_id > 0) {
                $msg = "Location validée ! (Film loué : Copie #$inventory_id)";
            } else {
                $error = "Erreur technique lors de la location.";
            }
        } else {
            $error = "Stock épuisé pour ce film dans votre magasin.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'return_film') {
    $rental_id = (int)$_POST['rental_id'];
    if(Rental::returnRental($pdo, $rental_id)){
        $msg = "Film retourné avec succès !";
    } else {
        $error = "Erreur lors du retour.";
    }
}

$clients_results = [];
$search_client = $_POST['search_client_term'] ?? '';

if (isset($_POST['action']) && $_POST['action'] === 'search_client' && !empty($search_client)) {
    $sqlC = "SELECT customer_id, first_name, last_name, email FROM customer 
             WHERE last_name LIKE :s OR first_name LIKE :s OR email LIKE :s LIMIT 10";
    $stmtC = $pdo->prepare($sqlC);
    $stmtC->bindValue(':s', "%$search_client%");
    $stmtC->execute();
    $clients_results = $stmtC->fetchAll(PDO::FETCH_ASSOC);
}

$active_rentals = [];
$rental_history = [];

if ($customer_id) {
    $stmtInfo = $pdo->prepare("SELECT first_name, last_name, email FROM customer WHERE customer_id = :id");
    $stmtInfo->bindValue(':id', $customer_id);
    $stmtInfo->execute();
    $selected_customer = $stmtInfo->fetch(PDO::FETCH_ASSOC);
    
    if($selected_customer) {
        $active_rentals = Rental::getActiveRentalsByCustomer($pdo, $customer_id);
        $rental_history = Rental::getHistoryByCustomer($pdo, $customer_id, 5);
    }
}

$films = Film::getAll($pdo, ['sort' => 'title_asc'], 600); 

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle Location - TheRewindShop</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <style>
        .page-container { margin-top: 100px; margin-bottom: 100px; }
        .rental-box { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .rental-header { background: #051922; color: #fff; padding: 20px; text-align: center; }
        .rental-header h2 { margin: 0; font-size: 24px; color: #fff; }
        .rental-body { padding: 30px; }
        .client-card { background: #f8f9fa; border-left: 5px solid #F28123; padding: 15px; margin-bottom: 25px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; }
        .client-info h5 { margin: 0 0 5px 0; font-weight: 700; color: #333; }
        .client-info p { margin: 0; color: #777; font-size: 14px; }
        .btn-change { font-size: 13px; text-decoration: underline; color: #F28123; border: none; background: none; padding: 0; cursor: pointer; }
        .search-results ul { list-style: none; padding: 0; margin: 10px 0 0 0; border: 1px solid #eee; border-radius: 4px; }
        .search-results li { padding: 10px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.2s; }
        .search-results li:last-child { border-bottom: none; }
        .search-results li:hover { background: #f9f9f9; }
        .search-results li a { display: block; color: #333; text-decoration: none; }
        .form-control-lg { height: 50px; font-size: 16px; }
    </style>
</head>
<body>

<?php
    $page_active = 'admin_location'; 
    $chemin_racine = '../../';
    include '../includes/header.php';
?> 

<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Administration (Store <?php echo $staff_store_id; ?>)</p>
                    <h1>Louer un film</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container page-container" style="margin-top: 80px;">
    
    <?php if($msg): ?>
        <div class="alert alert-success text-center" style="max-width: 600px; margin: 0 auto 20px auto;">
            <i class="fas fa-check-circle"></i> <?php echo $msg; ?>
        </div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger text-center" style="max-width: 600px; margin: 0 auto 20px auto;">
             <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="rental-box">
        <div class="rental-header">
            <h2><i class="fas fa-compact-disc"></i> Nouvelle Location</h2>
            <p style="margin:5px 0 0 0; opacity: 0.8;">Store ID: <?php echo $staff_store_id; ?></p>
        </div>
        
        <div class="rental-body">

            <?php if ($selected_customer): ?>
                
                <div class="client-card">
                    <div class="client-info">
                        <h5><?php echo htmlspecialchars($selected_customer['first_name'] . ' ' . $selected_customer['last_name']); ?></h5>
                        <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($selected_customer['email']); ?></p>
                    </div>
                    <form action="" method="GET">
                        <button type="submit" class="btn-change">Changer de client</button>
                    </form>
                </div>

                <form action="" method="POST">
                    <input type="hidden" name="action" value="rent">
                    <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
                    
                    <div class="form-group">
                        <label style="font-weight: 600;">Choix du Film</label>
                        <select name="film_id" class="form-control form-control-lg" required>
                            <option value="">Sélectionnez un film...</option>
                            <?php foreach($films as $f): ?>
                                <option value="<?php echo $f->film_id; ?>"><?php echo htmlspecialchars($f->title . " (" . $f->release_year . ")"); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="boxed-btn btn-block" style="width: 100%; padding: 15px; font-size: 16px;">
                        Confirmer la location
                    </button>
                </form>

                <hr style="margin: 30px 0;">

                <!-- LOCATIONS EN COURS -->
                <h5 class="mb-3">Locations en cours (<?php echo count($active_rentals); ?>)</h5>
                <?php if(!empty($active_rentals)): ?>
                    <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="thead-light"><tr><th>Film</th><th>Date Location</th><th style="width:100px;">Action</th></tr></thead>
                        <tbody>
                        <?php foreach($active_rentals as $rent): ?>
                            <tr>
                                <td style="vertical-align: middle;"><?php echo htmlspecialchars($rent['title']); ?></td>
                                <td style="vertical-align: middle;"><?php echo date('d/m/Y', strtotime($rent['rental_date'])); ?></td>
                                <td>
                                    <form action="" method="POST" style="margin:0;" onsubmit="return confirm('Confirmer le retour de ce film ?');">
                                        <input type="hidden" name="action" value="return_film">
                                        <input type="hidden" name="rental_id" value="<?php echo $rent['rental_id']; ?>">
                                        <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>"> 
                                        <button type="submit" class="btn btn-sm btn-success btn-block">Rendre</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted"><small>Aucune location en cours pour ce client.</small></p>
                <?php endif; ?>

                <!-- HISTORIQUE RAPIDE -->
                <?php if(!empty($rental_history)): ?>
                    <div class="mt-4">
                        <h6 class="text-muted mb-2" style="font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Historique (5 derniers)</h6>
                        <ul class="list-group list-group-flush">
                            <?php foreach($rental_history as $hist): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <span><?php echo htmlspecialchars($hist['title']); ?></span>
                                    <span class="badge badge-light"><?php echo date('d/m/Y', strtotime($hist['return_date'])); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

            <!-- ÉTAPE 1 : RECHERCHE CLIENT -->
            <?php else: ?>
                
                <form action="" method="POST">
                    <input type="hidden" name="action" value="search_client">
                    <div class="form-group">
                        <label style="font-weight: 600;">Rechercher un client</label>
                        <div class="input-group">
                            <input type="text" name="search_client_term" class="form-control form-control-lg" placeholder="Nom ou Email..." value="<?php echo htmlspecialchars($search_client); ?>" required autofocus>
                            <div class="input-group-append">
                                <button class="btn btn-dark" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- RÉSULTATS RECHERCHE -->
                <?php if (!empty($clients_results)): ?>
                    <div class="search-results">
                        <p class="text-muted mb-2">Sélectionnez un client :</p>
                        <ul>
                            <?php foreach($clients_results as $c): ?>
                                <li>
                                    <form action="" method="POST" style="margin:0;">
                                        <input type="hidden" name="customer_id" value="<?php echo $c['customer_id']; ?>">
                                        
                                        <button type="submit" class="btn-link text-left" style="width:100%; border:none; background:none; padding:0; color: #333; text-decoration: none;">
                                            <strong><?php echo htmlspecialchars($c['first_name'] . ' ' . $c['last_name']); ?></strong><br>
                                            <span style="font-size: 0.9em; color: #666;"><?php echo htmlspecialchars($c['email']); ?></span>
                                        </button>
                                    </form>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php elseif (isset($_POST['action']) && $_POST['action'] === 'search_client'): ?>
                    <p class="text-danger mt-3 text-center">Aucun client trouvé.</p>
                <?php endif; ?>

            <?php endif; ?>

        </div>
    </div>
    
    <div class="text-center mt-4">
        <a href="gestion_inventaire.php" class="text-muted"><i class="fas fa-arrow-left"></i> Retour à l'inventaire</a>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
<script src="../../assets/js/jquery-1.11.3.min.js"></script>
<script src="../../assets/bootstrap/js/bootstrap.min.js"></script>
<script src="../../assets/js/main.js"></script>

</body>
</html>
