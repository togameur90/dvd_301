<?php
session_start();
if ((!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) && !isset($_SESSION['staff_id'])) {
    header("Location: ../client/connexion.php");
    exit();
}

$staff_store_id = $_SESSION['staff_store_id'] ?? 1;

require_once("../../orm/PDOConnexion.class.php");
require_once("../../orm/Inventory.class.php");
require_once("../../orm/Film.class.php");

$pdo = PDOConnexion::getInstance();
$msg = "";
$view = $_GET['view'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_stock') {
        $film_id = (int)$_POST['film_id'];
        $qty = (int)($_POST['quantity'] ?? 1);
        $store_id = $staff_store_id;

        $count = 0;
        for ($i=0; $i<$qty; $i++) {
            $inv = new Inventory(['film_id' => $film_id, 'store_id' => $store_id]);
            if ($inv->create($pdo)) $count++;
        }
        $msg = "$count copie(s) ajoutée(s) pour votre magasin (ID $store_id) avec succès.";
        
        if (isset($_POST['redirect_view']) && $_POST['redirect_view'] === 'details') {
            header("Location: gestion_inventaire.php?view=details&film_id=$film_id&msg=".urlencode($msg));
            exit();
        }
    }
    
    elseif ($action === 'delete_copy') {
        $inv_id = $_POST['inventory_id'] ?? null;
        $film_id_redirect = 0;

        if ($inv_id) {
            $inv = Inventory::getById($pdo, $inv_id);
            if ($inv) {
                if ($inv->store_id != $staff_store_id) {
                    $msg = "Erreur: Vous ne pouvez pas supprimer le stock d'un autre magasin.";
                } else {
                    $film_id_redirect = isset($_POST['film_id']) ? (int)$_POST['film_id'] : $inv->film_id;

                    if ($inv->delete($pdo)) {
                        $msg = "Copie #$inv_id supprimée.";
                    } else {
                        $msg = "Erreur: Impossible de supprimer cette copie (probablement louée).";
                    }
                }
            } else {
                $msg = "Copie introuvable.";
                $film_id_redirect = isset($_POST['film_id']) ? (int)$_POST['film_id'] : 0;
            }
        }

        if ($film_id_redirect > 0) {
            header("Location: gestion_inventaire.php?view=details&film_id=$film_id_redirect&msg=".urlencode($msg));
        } else {
            header("Location: gestion_inventaire.php?msg=".urlencode($msg));
        }
        exit();
    }
}

if (isset($_GET['msg'])) $msg = urldecode($_GET['msg']);

if ($view === 'details' && isset($_GET['film_id'])) {
    $film_id = (int)$_GET['film_id'];
    $filmInfo = Film::getById($pdo, $film_id);
    if (!$filmInfo) {
        header("Location: gestion_inventaire.php");
        exit();
    }
    $copies = Inventory::getDetailedByFilm($pdo, $film_id);
} 
else {
    $search = $_GET['search'] ?? '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    
    $limit = 12;
    $offset = ($page - 1) * $limit;
    
    $stocks = Inventory::getStockOverview($pdo, $limit, $offset, $search);
    
    $total_items = Inventory::countStockOverview($pdo, $search);
    $total_pages = ceil($total_items / $limit);
    
    $allFilms = Film::getAll($pdo, ['sort' => 'title_asc'], 300);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Stock - TheRewindShop</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="../../assets/css/responsive.css">
    <style>
        .page-container { margin-top: 150px; margin-bottom: 150px; }
        .card-box { background: #fff; padding: 30px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .table th { background: #051922; color: #fff; border:none; }
        .badge-stock { font-size: 1rem; padding: 8px 12px; }
        
        .pagination-wrap ul { display: flex; justify-content: center; gap: 8px; list-style: none; padding: 0; margin: 0; flex-wrap: wrap; }
        .pagination-wrap ul li a, .pagination-wrap ul li span { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background-color: #fff; border: 1px solid #eee; color: #051922; font-weight: 600; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.05); font-size: 14px; }
        .pagination-wrap ul li a:hover { background-color: #F28123; color: #fff; border-color: #F28123; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(242, 129, 35, 0.3); }
        .pagination-wrap ul li a.active { background-color: #051922; color: #fff; border-color: #051922; pointer-events: none; }
        .pagination-dots { border: none !important; background: transparent !important; box-shadow: none !important; color: #999 !important; }
    </style>
</head>
<body>

<?php
    $page_active = 'admin_inventaire'; 
    $chemin_racine = '../../';
    include '../includes/header.php';
?> 

<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Administration (Store <?php echo $staff_store_id; ?>)</p>
                    <h1>Inventaire</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container page-container">
    
    <?php if($msg): ?>
        <div class="alert alert-info alert-dismissible">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            <strong>Info :</strong> <?php echo htmlspecialchars($msg); ?>
        </div>
    <?php endif; ?>

    <?php if ($view === 'list'): ?>
        
        <div class="card-box" style="border-left: 5px solid #F28123;">
            <h4><i class="fas fa-plus"></i> Ajouter du Stock (Store <?php echo $staff_store_id; ?>)</h4>
            <form action="" method="POST" class="form-inline mt-3">
                <input type="hidden" name="action" value="add_stock">
                <label class="mr-2">Film :</label>
                <select name="film_id" class="form-control mr-3" required style="width: 300px;">
                    <?php foreach($allFilms as $f): ?>
                        <option value="<?php echo $f->film_id; ?>"><?php echo htmlspecialchars($f->title); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" name="store_id" value="<?php echo $staff_store_id; ?>">
                
                <label class="mr-2">Quantité :</label>
                <input type="number" name="quantity" class="form-control mr-3" value="1" min="1" max="50" style="width: 80px;">
                <button type="submit" class="boxed-btn">Ajouter</button>
            </form>
        </div>

        <div class="card-box">

            <div class="row mb-3">
                <div class="col-md-6">
                    <h3>État du Stock (<?php echo $total_items; ?> films)</h3>
                </div>
                <div class="col-md-6 text-right">
                    <form action="" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Rechercher un film..." value="<?php echo htmlspecialchars($search); ?>">
                            <div class="input-group-append">
                                <button class="btn btn-dark" type="submit">Rechercher</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Titre du Film</th>
                        <th class="text-center">Total</th>
                        <th class="text-center text-warning">Loués</th>
                        <th class="text-center">Store 1</th>
                        <th class="text-center">Store 2</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($stocks)): ?>
                        <tr><td colspan="6" class="text-center">Aucun stock trouvé.</td></tr>
                    <?php else: ?>
                        <?php foreach($stocks as $s): ?>
                        <tr>
                            <td class="font-weight-bold"><?php echo htmlspecialchars($s['title']); ?></td>
                            <td class="text-center"><span class="badge badge-secondary badge-stock"><?php echo $s['total_copies']; ?></span></td>
                            <td class="text-center">
                                <?php if($s['rented_copies'] > 0): ?>
                                    <span class="badge badge-warning badge-stock text-white"><?php echo $s['rented_copies']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-light badge-stock" style="color: #ccc;">0</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($s['store1_available'] > 0): ?>
                                    <span class="badge badge-success badge-stock"><?php echo $s['store1_available']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-light badge-stock" style="color: #ccc;">0</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($s['store2_available'] > 0): ?>
                                    <span class="badge badge-info badge-stock"><?php echo $s['store2_available']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-light badge-stock" style="color: #ccc;">0</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right">
                                <a href="?view=details&film_id=<?php echo $s['film_id']; ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-cog"></i> Gérer / Détail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <?php if ($total_pages > 1): ?>
            <div class="row mt-5">
                <div class="col-lg-12 text-center">
                    <div class="pagination-wrap">
                        <ul>
                            <?php if($page > 1): ?>
                                <li><a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>"><i class="fas fa-angle-left"></i></a></li>
                            <?php endif; ?>

                            <?php
                            $range = 2; 
                            $queryParams = 'search='.urlencode($search);
                            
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
                                <li><a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>"><i class="fas fa-angle-right"></i></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>

    <?php elseif ($view === 'details' && $filmInfo): ?>
        
        <div class="mb-3">
            <a href="?view=list" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
        </div>

        <div class="card-box">
            <div class="row">
                <div class="col-md-6">
                    <h2><?php echo htmlspecialchars($filmInfo->title); ?></h2>
                    <p class="text-muted">Gestion des copies physiques pour ce film.</p>
                </div>
                <div class="col-md-6 text-right">
                    <form action="" method="POST" class="form-inline float-right">
                        <input type="hidden" name="action" value="add_stock">
                        <input type="hidden" name="redirect_view" value="details">
                        <input type="hidden" name="film_id" value="<?php echo $filmInfo->film_id; ?>">
                        <input type="hidden" name="store_id" value="<?php echo $staff_store_id; ?>">
                        
                        <span class="mr-2 text-muted">Store <?php echo $staff_store_id; ?></span>
                        
                        <input type="number" name="quantity" value="1" class="form-control mr-2 form-control-sm" style="width: 60px;">
                        <button type="submit" class="boxed-btn"><i class="fas fa-plus"></i> Ajouter</button>
                    </form>
                </div>
            </div>
            
            <hr>

            <table class="table table-hover mt-4">
                <thead>
                    <tr>
                        <th>ID Inventaire</th>
                        <th>Magasin (Lieu)</th>
                        <th>Statut</th>
                        <th>Infos Location</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($copies)): ?>
                        <tr><td colspan="5" class="text-center text-muted">Aucune copie physique pour ce film.</td></tr>
                    <?php else: ?>
                        <?php foreach($copies as $copy): ?>
                        <tr>
                            <td>#<?php echo $copy['inventory_id']; ?></td>
                            <td>
                                <strong>Store <?php echo $copy['store_id']; ?></strong><br>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($copy['store_address']); ?><br>
                                    <?php echo htmlspecialchars($copy['store_city']); ?>
                                </small>
                            </td>
                            <td>
                                <?php if($copy['is_rented']): ?>
                                    <span class="badge badge-danger">Loué</span>
                                <?php else: ?>
                                    <span class="badge badge-success">En Rayon</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($copy['is_rented']): ?>
                                    Client : <?php echo htmlspecialchars($copy['first_name'] . ' ' . $copy['last_name']); ?><br>
                                    <small><?php echo htmlspecialchars($copy['email']); ?></small>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="text-right">
                                <?php if($copy['store_id'] == $staff_store_id): ?>
                                    <?php if(!$copy['is_rented']): ?>
                                        <form action="" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer la copie #<?php echo $copy['inventory_id']; ?> ?');">
                                            <input type="hidden" name="action" value="delete_copy">
                                            <input type="hidden" name="inventory_id" value="<?php echo $copy['inventory_id']; ?>">
                                            <input type="hidden" name="film_id" value="<?php echo $filmInfo->film_id; ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i> Supprimer</button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-light btn-sm" disabled title="Impossible de supprimer : Loué"><i class="fas fa-ban"></i> Supprimer</button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted"><i class="fas fa-lock"></i> Autre Magasin</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>

<script src="../../assets/js/jquery-1.11.3.min.js"></script>
<script src="../../assets/bootstrap/js/bootstrap.min.js"></script>
<script src="../../assets/js/main.js"></script>

</body>
</html>
