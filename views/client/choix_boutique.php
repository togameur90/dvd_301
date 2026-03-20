<?php
session_start();
require_once '../../orm/PDOConnexion.class.php';
require_once '../../orm/Store.class.php';

if (isset($_POST['store_id'])) {
    $_SESSION['store_id'] = (int)$_POST['store_id'];
    
    $stores = Store::getAll();
    foreach($stores as $s) {
        if ($s['store_id'] == $_SESSION['store_id']) {
            $_SESSION['store_city'] = $s['city'];
            break;
        }
    }
    
    header('Location: boutique.php');
    exit;
}

$stores = Store::getAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Choix Boutique - TheRewindShop</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/img/logo-cd-mini.png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700|Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <style>
        body {
            background-color: #051922;
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .store-choice-box {
            background: #fff;
            color: #333;
            padding: 50px;
            border-radius: 10px;
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        .store-list {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }
        .store-list li {
            margin-bottom: 20px;
        }
        .store-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: #F28123;
            color: #fff;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 50px;
            text-decoration: none;
            transition: 0.3s;
        }
        .store-btn:hover {
            background-color: #051922;
            color: #F28123;
        }
    </style>
</head>
<body>

    <div class="store-choice-box">
        <img src="../../assets/img/logo-cd-mini.png" alt="Logo" style="max-width: 80px; margin-bottom: 20px;">
        <h2>Bienvenue sur The Rewind Shop</h2>
        <p>Veuillez sélectionner votre magasin de référence pour voir les stocks disponibles.</p>

        <ul class="store-list">
            <?php foreach($stores as $store): ?>
                <li>
                    <form method="POST">
                        <input type="hidden" name="store_id" value="<?php echo $store['store_id']; ?>">
                        <button type="submit" class="store-btn">
                            <i class="fas fa-store"></i> <?php echo htmlspecialchars($store['city']); ?> <br>
                            <small style="font-size: 0.8em; font-weight: 400;"><?php echo htmlspecialchars($store['address']); ?></small>
                        </button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

</body>
</html>
