<?php
session_start();
require_once '../../orm/Customer.class.php'; 

$customerObj = null;
$addressInfo = null;
$historique = [];
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['email'])) {
    $email = htmlspecialchars($_POST['email']);
    $customerObj = Customer::search($email);

    if ($customerObj) {
        $addressInfo = $customerObj->getFullAddress();
        $historique = Customer::historique($email);
    } else {
        $error_msg = "Aucun client trouvé avec l'email : " . $email;
    }
} else {
    header("Location: consultation.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Mon Suivi - TheRewindShop</title>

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
        .client-card { background: #f9f9f9; padding: 20px; border-radius: 8px; border-left: 5px solid #F28123; }
        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <?php
        $page_active = 'suivi'; 
        $chemin_racine = '../../';
        include '../includes/header.php';
    ?>

    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Espace Membre</p>
                        <h1>Dossier Client</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-150 mb-150">
        <div class="container">
            
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger text-center">
                    <?php echo $error_msg; ?>
                    <br><br>
                    <a href="consultation.php" class="boxed-btn">Réessayer</a>
                </div>
            <?php elseif ($customerObj): ?>
                
                <div class="row">
                    <div class="col-lg-4 mb-4">
                        <div class="client-card">
                            <h3><i class="fas fa-user-circle"></i> Mes Infos</h3>
                            <hr>
                            <p><strong>Nom :</strong> <?php echo $customerObj->first_name . " " . $customerObj->last_name; ?></p>
                            <p><strong>Email :</strong> <?php echo $customerObj->email; ?></p>
                            <p><strong>Statut :</strong> 
                                <?php echo ($customerObj->active == 1) ? '<span class="status-active">Actif</span>' : '<span class="status-inactive">Inactif</span>'; ?>
                            </p>
                            
                            
                            
                            <div class="mt-4">
                                <a href="consultation.php" class="boxed-btn">Nouvelle recherche</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <h3 class="mb-3">Historique des locations</h3>
                        <?php if (count($historique) > 0): ?>
                            <table class="table table-striped table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Film</th>
                                        <th>Date Location</th>
                                        <th>Date Retour</th>
                                        <th>Etat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($historique as $row): ?>
                                        <?php 
                                            $d_loc = new DateTime($row['rental_date']);
                                            $d_ret = $row['return_date'] ? new DateTime($row['return_date']) : null;
                                        ?>
                                        <tr>
                                            <td style="font-weight:600;"><?php echo $row['title']; ?></td>
                                            <td><?php echo $d_loc->format('d/m/Y'); ?></td>
                                            <td><?php echo $d_ret ? $d_ret->format('d/m/Y') : '-'; ?></td>
                                            <td>
                                                <?php if($d_ret): ?>
                                                    <span class="badge badge-success">Rendu</span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning">En cours</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-info">Aucune location trouvée pour ce client.</div>
                        <?php endif; ?>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>

    <?php
        $page_active = 'suivi';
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