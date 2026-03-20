<?php
session_start();
require_once("../../orm/Staff.class.php");

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['staff_id'] = 1;
}

$msg = "";
$staff = null;
$addressInfo = [];

$staff_store_id = $_SESSION['staff_store_id'] ?? 1;

if (isset($_SESSION['staff_id'])) {
    $staff = Staff::getById($_SESSION['staff_id']);
    
    if ($staff) {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
            
            $nom = htmlspecialchars($_POST['nom']);
            $prenom = htmlspecialchars($_POST['prenom']);
            $email = htmlspecialchars($_POST['email']);
            $username = htmlspecialchars($_POST['username']);
            $phone = htmlspecialchars($_POST['phone']);
            $adresse = htmlspecialchars($_POST['adresse']);
            $zip = htmlspecialchars($_POST['code_postal']);
            
            if ($staff->update($nom, $prenom, $email, $username, $phone, $adresse, $zip)) {
                $msg = "<div class='alert alert-success alert-dismissible fade show'>
                            <button type='button' class='close' data-dismiss='alert'>&times;</button>
                            Profil mis à jour avec succès !
                        </div>";
                $staff = Staff::getById($_SESSION['staff_id']); 
            } else {
                $msg = "<div class='alert alert-danger'>Erreur technique lors de la mise à jour.</div>";
            }
        }

        $addressInfo = $staff->getFullAddress();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - TheRewindShop</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="../../assets/css/responsive.css">
    

</head>
<body>

<?php
    $page_active = 'admin_infos'; 
    $chemin_racine = '../../';
    include '../includes/header.php';
?> 
    
<main>
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Administration (Store <?php echo $staff_store_id; ?>)</p>
                        <h1>Mon compte</h1> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="checkout-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    
                    <?php echo $msg; ?>
                    
                    <?php if ($staff): ?>
                    <form action="" method="POST">
                        <div class="checkout-accordion-wrap">
                            <div class="accordion" id="accordionProfile">
                                <div class="card single-accordion">
                                    <div class="card-header" id="headingProfile">
                                    <h5 class="mb-0" style="background-color: #051922; padding: 20px; color: #fff; font-weight: 600;">
                                        <i class="fas fa-id-badge" style="color: #F28123; margin-right: 10px;"></i> 
                                        Modifier mes informations
                                    </h5>
                                    </div>
                                    <div id="collapseProfile" class="collapse show">
                                        <div class="card-body">
                                            
                                            <div class="info-section">
                                                <h3 class="mb-3">Identité & Connexion</h3>
                                                
                                                <div class="info-group d-flex justify-content-between border-bottom py-3 align-items-center">
                                                    <div class="info-label font-weight-bold col-3">Nom d'utilisateur :</div>
                                                    <div class="info-value col-9">
                                                        <input type="text" name="username" value="<?php echo htmlspecialchars($staff->username); ?>" required>
                                                    </div>
                                                </div>

                                                <div class="info-group d-flex justify-content-between border-bottom py-3 align-items-center">
                                                    <div class="info-label font-weight-bold col-3">Prénom :</div>
                                                    <div class="info-value col-9">
                                                        <input type="text" name="prenom" value="<?php echo htmlspecialchars($staff->first_name); ?>" required>
                                                    </div>
                                                </div>

                                                <div class="info-group d-flex justify-content-between border-bottom py-3 align-items-center">
                                                    <div class="info-label font-weight-bold col-3">Nom :</div>
                                                    <div class="info-value col-9">
                                                        <input type="text" name="nom" value="<?php echo htmlspecialchars($staff->last_name); ?>" required>
                                                    </div>
                                                </div>

                                                <div class="info-group d-flex justify-content-between py-3 align-items-center">
                                                    <div class="info-label font-weight-bold col-3">Email :</div>
                                                    <div class="info-value col-9">
                                                        <input type="email" name="email" value="<?php echo htmlspecialchars($staff->email); ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="info-section mt-5">
                                                <h3 class="mb-3">Coordonnées</h3>
                                                
                                                <div class="info-group d-flex justify-content-between border-bottom py-3 align-items-center">
                                                    <div class="info-label font-weight-bold col-3">Téléphone :</div>
                                                    <div class="info-value col-9">
                                                        <input type="text" name="phone" value="<?php echo htmlspecialchars($addressInfo['phone']); ?>" required>
                                                    </div>
                                                </div>

                                                <div class="info-group d-flex justify-content-between border-bottom py-3 align-items-center">
                                                    <div class="info-label font-weight-bold col-3">Adresse :</div>
                                                    <div class="info-value col-9">
                                                        <input type="text" name="adresse" value="<?php echo htmlspecialchars($addressInfo['address']); ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="info-group d-flex justify-content-between py-3 align-items-center">
                                                    <div class="info-label font-weight-bold col-3">Code Postal :</div>
                                                    <div class="info-value col-9">
                                                        <input type="text" name="code_postal" value="<?php echo htmlspecialchars($addressInfo['postal_code']); ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="text-right text-muted mt-2">
                                                    <small>Ville : <?php echo htmlspecialchars($addressInfo['city']); ?> (Non modifiable ici)</small>
                                                </div>
                                            </div>

                                            <div class="profile-actions pt-4 mt-5 border-top text-right">
                                                <button type="submit" name="update_profile" class="btn-update mr-3">
                                                    <i class="fas fa-save"></i> Enregistrer les modifications
                                                </button>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <?php else: ?>
                        <div class="alert alert-warning">Erreur : Impossible de charger le profil staff.</div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</main>

    <?php include '../includes/footer.php'; ?>

    <script src="../../assets/js/jquery-1.11.3.min.js"></script>
    <script src="../../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../../assets/js/main.js"></script>

</body>
</html>