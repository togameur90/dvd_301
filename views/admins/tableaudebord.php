<?php
    session_start();
    require_once("../../orm/Film.class.php");
    require_once("../../orm/Customer.class.php");
    require_once("../../orm/Address.class.php");
    require_once("../../orm/Language.class.php");
    require_once("../../orm/Actor.class.php");

    // AJAX Search Logic
    if (isset($_GET['ajax_search'])) {
        header('Content-Type: application/json');
        $type = $_GET['type'] ?? '';
        $query = $_GET['query'] ?? '';
        $results = [];

        if (strlen($query) >= 2) {
            if ($type === 'client') {
                $data = Customer::searchLike($query);
                foreach ($data as $d) {
                    $results[] = [
                        'id' => $d->customer_id,
                        'label' => $d->first_name . ' ' . $d->last_name . ' (' . $d->email . ')'
                    ];
                }
            } elseif ($type === 'film') {
                $data = Film::searchLike($query);
                foreach ($data as $d) {
                    $results[] = [
                        'id' => $d->film_id,
                        'label' => $d->title . ' (' . $d->release_year . ')'
                    ];
                }
            } elseif ($type === 'actor') {
                $data = Actor::searchLike($query);
                foreach ($data as $d) {
                    $results[] = [
                        'id' => $d->actor_id,
                        'label' => $d->first_name . ' ' . $d->last_name
                    ];
                }
            }
        }
        echo json_encode($results);
        exit;
    }

    $error_contact= " "; 
    $infosFilm = null;
    $infosClient = null;
    $pdo = PDOConnexion::getInstance();
    $languages = Language::getAll($pdo);
    $allActors = Actor::getAll($pdo);
    
    $staff_store_id = $_SESSION['staff_store_id'] ?? 1;

    if (isset($_POST['search_client'])) {
        $namec = $_POST['search_client'];
        $infosClient = Customer::getByName($namec);
        
        if ($infosClient == false) {
            $error_contact = "Ce client n'existe pas";
        } 
    }

    if (isset($_POST['name'])) {
        $name = $_POST['name'];
        $infosFilm = Film::getByName($name);
        
        if ($infosFilm == false) {
             // Fallback to partial search
             $partials = Film::searchLike($name);
             if (!empty($partials)) {
                 // Use the first result's ID to get full info
                 $infosFilm = Film::getById($pdo, $partials[0]->film_id);
             } else {
                 $error_contact = "Ce film n'existe pas";
             }
        }
    }

    // Actor Actions moved to infosactor.php, but we handle tab switching here
    if (isset($_POST['action']) && $_POST['action'] === 'add_client') {
        $nom = $_POST['nom_new'];
        $prenom = $_POST['prenom_new'];
        $email = $_POST['email_new'];
        $adresse = $_POST['adresse_new'];
        $cp = $_POST['cp_new'] ?? '00000';
        $city_id = (int)($_POST['city_id_new'] ?? 1);
        $tel = $_POST['tel_new'];

        $pdo = PDOConnexion::getInstance();
        $addr_id = Address::create($pdo, $adresse, $tel, $cp, $city_id);
        
        if (Customer::create($pdo, $prenom, $nom, $email, $addr_id, $staff_store_id)) {
            $error_contact = "Client ajouté avec succès !";
        } else {
            $error_contact = "Erreur lors de l'ajout du client.";
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete_client') {
        $id = $_POST['client_id_delete'];
        $pdo = PDOConnexion::getInstance();
        $cust = new Customer(['customer_id' => $id]); 
        if ($cust->delete($pdo)) {
             $infosClient = null;
             $error_contact = "Client supprimé.";
        } else {
             $error_contact = "Impossible de supprimer (liens existants ?).";
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'add_film') {
        $titre = $_POST['titre_new'];
        $desc = $_POST['desc_new'];
        $annee = $_POST['annee_new'];
        $lang = $_POST['lang_new']; // ID
        $duree_loc = $_POST['duree_loc_new'];
        $prix_loc = $_POST['prix_loc_new'];
        $duree = $_POST['duree_new'];
        $cout_rem = $_POST['cout_rem_new'];
        $rating = $_POST['rating_new'];
        $features = $_POST['features_new'];
        
        $authors = $_POST['authors'] ?? []; // Array of names

        $film = new Film([
            'title' => $titre,
            'description' => $desc,
            'release_year' => $annee,
            'language_id' => $lang,
            'rental_duration' => $duree_loc,
            'rental_rate' => $prix_loc,
            'length' => $duree,
            'replacement_cost' => $cout_rem,
            'rating' => $rating,
            'special_features' => $features
        ]);
        
        $pdo = PDOConnexion::getInstance();
        if ($film->create($pdo)) {
            $error_contact = "Film ajouté avec succès !";
            
            // Process Authors
            foreach ($authors as $authorName) {
                $authorName = trim($authorName);
                if (empty($authorName)) continue;
                
                // Split First/Last name (Simple naive split)
                $parts = explode(' ', $authorName, 2);
                $fname = $parts[0];
                $lname = $parts[1] ?? ''; // If no last name, treat as empty or maybe specific logic? Sakila usually demands both.
                if (empty($lname)) $lname = 'Unknown'; // Fallback

                // Check if exists
                $actor = Actor::getByName($pdo, $fname, $lname);
                if (!$actor) {
                    $actor = new Actor();
                    $actor->first_name = $fname;
                    $actor->last_name = $lname;
                    $actor->create($pdo);
                }
                
                if ($actor->actor_id) {
                    $film->addActor($pdo, $actor->actor_id);
                }
            }
            
        } else {
            $error_contact = "Erreur lors de l'ajout du film.";
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete_film') {
        $id = $_POST['film_id_delete'];
        $pdo = PDOConnexion::getInstance();
        $film = new Film(['film_id' => $id]);
        if ($film->delete($pdo)) {
            $infosFilm = null;
            $error_contact = "Film supprimé.";
        } else {
            $error_contact = "Impossible de supprimer (liens existants ?).";
        }
    }
    if (isset($_POST['search_actor'])) {
        $namea = $_POST['search_actor'];
        $parts = explode(' ', $namea, 2);
        $fname = $parts[0] ?? '';
        $lname = $parts[1] ?? '';
        
        $infosActor = Actor::getByName($pdo, $fname, $lname);
        if ($infosActor == false) {
             // Fallback to partial search
             $partials = Actor::searchLike($namea);
             if (!empty($partials)) {
                 // searchLike returns basic objects, we need full object? 
                 // Actually Actor::searchLike returns 'Actor' class instances (with ID, fname, lname).
                 // But getByName expects a populated object.
                 // Let's assume searchLike returns enough, or fetch full via ID.
                 // Actor::getById is cleaner.
                 $firstHit = $partials[0];
                 $infosActor = Actor::getById($pdo, $firstHit->actor_id);
             } else {
                 $error_contact = "Cet acteur n'existe pas";
             }
        }
    }
    
    $activeTab = 'clients';
    
    if (isset($_POST['name']) || (isset($_POST['action']) && strpos($_POST['action'], 'film') !== false)) {
        $activeTab = 'films';
    }
    if (isset($_POST['search_actor']) || (isset($_POST['action']) && strpos($_POST['action'], 'actor') !== false)) {
        $activeTab = 'actors';
        if (isset($_POST['action']) && $_POST['action'] === 'add_actor') $activeTab = 'add-actor';
    }
    
    if (isset($_POST['action']) && ($_POST['action'] === 'add_film')) {
        $activeTab = 'add-film';
    }
    if (isset($_POST['action']) && ($_POST['action'] === 'add_client')) {
        $activeTab = 'add-client';
    }
    
    if ($infosFilm) $activeTab = 'films';
    if ($infosClient) $activeTab = 'clients';
    if (isset($infosActor) && $infosActor) $activeTab = 'actors';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Administration Dashboard">

    <title>Tableau de Bord - TheRewindShop</title>

    <link rel="shortcut icon" type="image/png" href="assets/img/favicon.png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/owl.carousel.css">
    <link rel="stylesheet" href="../../assets/css/magnific-popup.css">
    <link rel="stylesheet" href="../../assets/css/animate.css">
    <link rel="stylesheet" href="../../assets/css/meanmenu.min.css">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="../../assets/css/responsive.css">

    <style>
        .nav-tabs .nav-link {
            color: #051922;
            font-weight: 600;
        }
        .nav-tabs .nav-link.active {
            color: #F28123;
            border-color: #dee2e6 #dee2e6 #fff;
            border-top: 3px solid #F28123;
        }
        .admin-section-title {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .search-wrapper {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
    </style>

</head>
<body>

    <?php
        $page_active = 'admin_tdb';
        $chemin_racine = '../../';
        include '../includes/header.php';
    ?> 
    
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Administration (Store <?php echo $staff_store_id; ?>)</p>
                        <h1>Tableau de Bord</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="checkout-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    
                    <!-- Barre de navigation des onglets -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($activeTab=='clients')?'active':''; ?>" id="clients-tab" data-toggle="tab" href="#clients" role="tab" aria-controls="clients" aria-selected="<?php echo ($activeTab=='clients')?'true':'false'; ?>">
                                <i class="fas fa-users"></i> Gestion Clients
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($activeTab=='add-client')?'active':''; ?>" id="add-client-tab" data-toggle="tab" href="#add-client" role="tab" aria-controls="add-client" aria-selected="<?php echo ($activeTab=='add-client')?'true':'false'; ?>">
                                <i class="fas fa-user-plus"></i> Ajouter Client
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($activeTab=='films')?'active':''; ?>" id="films-tab" data-toggle="tab" href="#films" role="tab" aria-controls="films" aria-selected="<?php echo ($activeTab=='films')?'true':'false'; ?>">
                                <i class="fas fa-film"></i> Gestion Films
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($activeTab=='add-film')?'active':''; ?>" id="add-film-tab" data-toggle="tab" href="#add-film" role="tab" aria-controls="add-film" aria-selected="<?php echo ($activeTab=='add-film')?'true':'false'; ?>">
                                <i class="fas fa-video"></i> Ajouter Film
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($activeTab=='actors')?'active':''; ?>" id="actors-tab" data-toggle="tab" href="#actors" role="tab" aria-controls="actors" aria-selected="<?php echo ($activeTab=='actors')?'true':'false'; ?>">
                                <i class="fas fa-star"></i> Gestion Acteurs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($activeTab=='add-actor')?'active':''; ?>" id="add-actor-tab" data-toggle="tab" href="#add-actor" role="tab" aria-controls="add-actor" aria-selected="<?php echo ($activeTab=='add-actor')?'true':'false'; ?>">
                                <i class="fas fa-user-plus"></i> Ajouter Acteur
                            </a>
                        </li>
                    </ul>

                    <!-- Contenu des onglets -->
                    <div class="tab-content" id="myTabContent" style="border: 1px solid #dee2e6; border-top: none; padding: 30px;">
                        
                        <!-- Onglet: Gestion Clients -->
                        <div class="tab-pane fade <?php echo ($activeTab=='clients')?'show active':''; ?>" id="clients" role="tabpanel" aria-labelledby="clients-tab">
                            
                            <div class="search-wrapper">
                                <h4>Rechercher un client</h4>
                                <form action="tableaudebord.php" method="POST">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="search_client" id="search_client" placeholder="Rechercher par nom, prénom ou email..." style="padding: 25px;" autocomplete="off">
                                            <div id="client_suggestions" class="list-group" style="position: absolute; width: 100%; z-index: 1000;"></div>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="boxed-btn" style="width: 100%; border:none;">Rechercher</button>
                                        </div>
                                    </div>
                                </form>
                                <?php if($error_contact) echo "<p class='text-danger mt-2'>$error_contact</p>"; ?>
                            </div>

                            <div class="billing-address-form">
                                <h4 class="admin-section-title">Modifier les informations du client</h4>
                                <form action="../../config/infosclient.php" method="POST">
                                    <input type="hidden" name="customer_id" id="client_id" value="<?php echo $infosClient->customer_id ?? ''; ?>">  
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><input type="text" name="nom" id='nom' placeholder="Nom" value="<?php echo $infosClient->last_name ?? '';?>"></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><input type="text" name="prenom" id='prenom' placeholder="Prénom" value="<?php echo $infosClient->first_name ?? ''; ?>"></p>
                                        </div>
                                    </div>
                                    
                                    <p><input type="email" name="email" id='email' placeholder="Email" value="<?php echo $infosClient->email ?? ''; ?>"></p>
                                    <p><input type="text" name="address" id='address' placeholder="Adresse complète" value="<?php echo $infosClient->address ?? ''; ?>"></p>
                                    <p><input type="tel" name="phone" id='phone' placeholder="Téléphone" value="<?php echo $infosClient->phone ?? ''; ?>"></p>
                                    
                                    <p>Magasin : 
                                        <select name="store_id" class="form-control" style="width: 100%;">
                                            <option value="1" <?php if(isset($infosClient->store_id) && $infosClient->store_id == 1) echo 'selected'; ?>>Store 1 (Lethbridge)</option>
                                            <option value="2" <?php if(isset($infosClient->store_id) && $infosClient->store_id == 2) echo 'selected'; ?>>Store 2 (Woodridge)</option>
                                        </select>
                                    </p>
                                    
                                    <p><button type="submit" class="boxed-btn">Sauvegarder les modifications</button></p>
                                </form>
                                <?php if(isset($infosClient->customer_id)): ?>
                                <hr>
                                <form action="tableaudebord.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');">
                                    <input type="hidden" name="action" value="delete_client">
                                    <input type="hidden" name="client_id_delete" value="<?php echo $infosClient->customer_id; ?>">
                                    <button type="submit" class="boxed-btn" style="background-color: #dc3545;">Supprimer ce client</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Onglet: Ajouter Client -->
                        <div class="tab-pane fade <?php echo ($activeTab=='add-client')?'show active':''; ?>" id="add-client" role="tabpanel" aria-labelledby="add-client-tab">
                            <div class="billing-address-form">
                                <h4 class="admin-section-title">Ajouter un nouveau client</h4>
                                <form action="tableaudebord.php" method="POST">
                                    <input type="hidden" name="action" value="add_client">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><input type="text" name="nom_new" placeholder="Nom" required></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><input type="text" name="prenom_new" placeholder="Prénom" required></p>
                                        </div>
                                    </div>
                                    <p><input type="email" name="email_new" placeholder="Email" required></p>
                                    <p><input type="text" name="adresse_new" placeholder="Adresse complète" required></p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><input type="text" name="cp_new" placeholder="Code Postal" required></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><input type="number" name="city_id_new" placeholder="ID Ville (ex: 1)" required value="1"></p>
                                        </div>
                                    </div>
                                    <p><input type="tel" name="tel_new" placeholder="Téléphone" required></p>
                                    <p><button type="submit" class="boxed-btn">Ajouter le client</button></p>
                                </form>
                            </div>
                        </div>

                        <!-- Onglet: Gestion Films -->
                        <div class="tab-pane fade <?php echo ($activeTab=='films')?'show active':''; ?>" id="films" role="tabpanel" aria-labelledby="films-tab">
    
                            <div class="search-wrapper">
                                <h4>Rechercher un film</h4>
                                <form action="tableaudebord.php" method="POST"> <div class="row">
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="name" id="search_film" placeholder="Rechercher par titre de film..." style="padding: 25px;" autocomplete="off">
                                            <div id="film_suggestions" class="list-group" style="position: absolute; width: 100%; z-index: 1000;"></div>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="boxed-btn" style="width: 100%; border:none;">Rechercher</button>
                                        </div>
                                    </div>
                                </form>
                                <?php if($error_contact) echo "<p class='text-danger mt-2'>$error_contact</p>"; ?>
                            </div>

                            <div class="billing-address-form">
                                <h4 class="admin-section-title">Modifier les détails du film</h4>
                                <form action="../../config/infosfilm.php" method="POST">
                                    <input type="hidden" name="film_id" id="film_id" value="<?php echo $infosFilm->film_id ?? ''; ?>"> 
                                    <p><input type="text" name="title" id="title" placeholder="Titre du film" value="<?php echo $infosFilm->title ?? ''; ?>"></p>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <p><input type="number" name="release_year" id="release_year" placeholder="Année" value="<?php echo $infosFilm->release_year ?? ''; ?>"></p>
                                        </div>
                                        <div class="col-md-3">
                                            <p>
                                                 <select name="language_id" id="language_id" class="form-control" style="width: 100%; height: 50px;">
                                                    <?php foreach ($languages as $l): ?>
                                                        <option value="<?php echo $l->language_id; ?>" <?php if(isset($infosFilm) && $infosFilm->language_id == $l->language_id) echo 'selected'; ?>>
                                                            <?php echo htmlspecialchars($l->name); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </p>
                                        </div>
                                        <div class="col-md-3">
                                            <p><input type="number" name="length" id="length" placeholder="Durée (min)" value="<?php echo $infosFilm->length ?? ''; ?>"></p>
                                        </div>
                                        <div class="col-md-3">
                                             <p>
                                                <select name="rating" id="rating" class="form-control" style="width: 100%; height: 50px;">
                                                    <?php 
                                                    $ratings = ['G', 'PG', 'PG-13', 'R', 'NC-17'];
                                                    foreach($ratings as $r): 
                                                    ?>
                                                    <option value="<?php echo $r; ?>" <?php if(isset($infosFilm) && $infosFilm->rating == $r) echo 'selected'; ?>><?php echo $r; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p><input type="number" name="rental_duration" id="rental_duration" placeholder="Loc. Jours" value="<?php echo $infosFilm->rental_duration ?? ''; ?>"></p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><input type="number" step="0.01" name="rental_rate" id="rental_rate" placeholder="Prix Loc." value="<?php echo $infosFilm->rental_rate ?? ''; ?>"></p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><input type="number" step="0.01" name="replacement_cost" id="replacement_cost" placeholder="Coût Rempl." value="<?php echo $infosFilm->replacement_cost ?? ''; ?>"></p>
                                        </div>
                                    </div>
                                    <p><input type="text" name="special_features" id="special_features" placeholder="Bonus" value="<?php echo $infosFilm->special_features ?? ''; ?>"></p>
                                    <p><textarea name="description" id="description" cols="30" rows="5" placeholder="Description"><?php echo $infosFilm->description ?? ''; ?></textarea></p>
                                    
                                     <p class="admin-section-title" style="margin-top: 20px;">Acteurs</p>
                                    <div id="authors-container-edit">
                                        <?php 
                                        if (isset($infosFilm)) {
                                            $currentActors = $infosFilm->getActors($pdo);
                                            foreach($currentActors as $actor) {
                                                echo '<p class="author-input">';
                                                echo '<input type="text" name="authors[]" list="actors-list" placeholder=" Acteur (Prénom Nom)" class="form-control" style="width: 100%;" value="' . htmlspecialchars($actor->first_name . ' ' . $actor->last_name) . '">';
                                                echo '</p>';
                                            }
                                            if (empty($currentActors)) {
                                                 echo '<p class="author-input"><input type="text" name="authors[]" list="actors-list" placeholder="Acteur (Prénom Nom)" class="form-control" style="width: 100%;"></p>';
                                            }
                                        }
                                        ?>
                                    </div>
                                    <p style="text-align: right;"><button type="button" class="btn btn-sm btn-secondary" onclick="addAuthorFieldEdit()">+ Ajouter un auteur</button></p>
                                    
                                    <p><button type="submit" class="boxed-btn">Mettre à jour le film</button></p>
                                </form>
                                <?php if(isset($infosFilm->film_id)): ?>
                                <hr>
                                <form action="tableaudebord.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce film ?');">
                                    <input type="hidden" name="action" value="delete_film">
                                    <input type="hidden" name="film_id_delete" value="<?php echo $infosFilm->film_id; ?>">
                                    <button type="submit" class="boxed-btn" style="background-color: #dc3545;">Supprimer ce film</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Onglet: Ajouter Film -->
                        <div class="tab-pane fade <?php echo ($activeTab=='add-film')?'show active':''; ?>" id="add-film" role="tabpanel" aria-labelledby="add-film-tab">
                            <div class="billing-address-form">
                                <h4 class="admin-section-title">Ajouter un nouveau film</h4>
                                <form action="tableaudebord.php" method="POST">
                                    <input type="hidden" name="action" value="add_film">
                                    <p><input type="text" name="titre_new" placeholder="Titre du film" required></p>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <p><input type="number" name="annee_new" placeholder="Année (ex: 2024)" required></p>
                                        </div>
                                        <div class="col-md-3">
                                            <p>
                                                <select name="lang_new" class="form-control" required style="width: 100%; height: 50px;">
                                                    <?php foreach ($languages as $l): ?>
                                                        <option value="<?php echo $l->language_id; ?>"><?php echo htmlspecialchars($l->name); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </p>
                                        </div>
                                        <div class="col-md-3">
                                            <p><input type="number" name="duree_new" placeholder="Durée (min)"></p>
                                        </div>
                                        <div class="col-md-3">
                                            <p>
                                                <select name="rating_new" class="form-control" style="width: 100%; height: 50px;">
                                                    <option value="G">G</option>
                                                    <option value="PG">PG</option>
                                                    <option value="PG-13">PG-13</option>
                                                    <option value="R">R</option>
                                                    <option value="NC-17">NC-17</option>
                                                </select>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p><input type="number" name="duree_loc_new" placeholder="Durée location (jours)"></p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><input type="number" step="0.01" name="prix_loc_new" placeholder="Prix location (€)"></p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><input type="number" step="0.01" name="cout_rem_new" placeholder="Coût remplacement (€)"></p>
                                        </div>
                                    </div>
                                    <p><input type="text" name="features_new" placeholder="Bonus (Trailers, ...)"></p>
                                    <p><textarea name="desc_new" cols="30" rows="5" placeholder="Description du film"></textarea></p>
                                    
                                    <p class="admin-section-title" style="margin-top: 20px;">Acteur</p>
                                    <div id="authors-container">
                                        <p class="author-input">
                                            <input type="text" name="authors[]" list="actors-list" placeholder="Acteur (Prénom Nom)" class="form-control" style="width: 100%;">
                                        </p>
                                    </div>
                                    <p style="text-align: right;"><button type="button" class="btn btn-sm btn-secondary" onclick="addAuthorField()">+ Ajouter un auteur</button></p>
                                    <p><button type="submit" class="boxed-btn">Ajouter le film</button></p>
                                </form>
                            </div>
                        </div>

                        <!-- Onglet: Gestion Acteurs -->
                        <div class="tab-pane fade <?php echo ($activeTab=='actors')?'show active':''; ?>" id="actors" role="tabpanel" aria-labelledby="actors-tab">
                             <div class="search-wrapper">
                                <h4>Rechercher un acteur</h4>
                                <form action="tableaudebord.php" method="POST"> <div class="row">
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="search_actor" id="search_actor" placeholder="Rechercher par nom d'acteur..." style="padding: 25px;" autocomplete="off">
                                            <div id="actor_suggestions" class="list-group" style="position: absolute; width: 100%; z-index: 1000;"></div>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="boxed-btn" style="width: 100%; border:none;">Rechercher</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="billing-address-form">
                                <h4 class="admin-section-title">Modifier les détails de l'acteur</h4>
                                <form action="../../config/infosactor.php" method="POST">
                                    <input type="hidden" name="action" value="update_actor">
                                    <input type="hidden" name="actor_id" value="<?php echo $infosActor->actor_id ?? ''; ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><input type="text" name="first_name" placeholder="Prénom" value="<?php echo $infosActor->first_name ?? ''; ?>" required></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><input type="text" name="last_name" placeholder="Nom" value="<?php echo $infosActor->last_name ?? ''; ?>" required></p>
                                        </div>
                                    </div>
                                    
                                    <p class="admin-section-title" style="margin-top: 20px;">Filmes Associés</p>
                                    <div id="films-container-actor">
                                        <?php 
                                        if (isset($infosActor)) {
                                            $actorFilms = $infosActor->getFilms($pdo);
                                            foreach($actorFilms as $af) {
                                                echo '<p class="film-input">';
                                                echo '<input type="text" name="films[]" list="films-list-all" placeholder="Titre du film" class="form-control" style="width: 100%;" value="' . htmlspecialchars($af->title . ' (' . $af->release_year . ')') . '">';
                                                echo '</p>';
                                            }
                                             if (empty($actorFilms)) {
                                                 echo '<p class="film-input"><input type="text" name="films[]" list="films-list-all" placeholder="Titre du film" class="form-control" style="width: 100%;"></p>';
                                            }
                                        }
                                        ?>
                                    </div>
                                    <p style="text-align: right;"><button type="button" class="btn btn-sm btn-secondary" onclick="addFilmFieldActor()">+ Ajouter un film</button></p>

                                    <p><button type="submit" class="boxed-btn">Mettre à jour l'acteur</button></p>
                                </form>
                                <?php if(isset($infosActor->actor_id)): ?>
                                <hr>
                                <form action="../../config/infosactor.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet acteur ?');">
                                    <input type="hidden" name="action" value="delete_actor">
                                    <input type="hidden" name="actor_id_delete" value="<?php echo $infosActor->actor_id; ?>">
                                    <button type="submit" class="boxed-btn" style="background-color: #dc3545;">Supprimer cet acteur</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>

                         <!-- Onglet: Ajouter Acteur -->
                        <div class="tab-pane fade <?php echo ($activeTab=='add-actor')?'show active':''; ?>" id="add-actor" role="tabpanel" aria-labelledby="add-actor-tab">
                            <div class="billing-address-form">
                                <h4 class="admin-section-title">Ajouter un nouvel acteur</h4>
                                <form action="../../config/infosactor.php" method="POST">
                                    <input type="hidden" name="action" value="add_actor">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><input type="text" name="first_name" placeholder="Prénom" required></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><input type="text" name="last_name" placeholder="Nom" required></p>
                                        </div>
                                    </div>
                                    <p><button type="submit" class="boxed-btn">Ajouter l'acteur</button></p>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
        $page_active = 'admin';
        $chemin_racine = '../../';
        include '../includes/footer.php';
    ?>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    
    <script src="assets/js/jquery.countdown.js"></script>
    <script src="assets/js/jquery.isotope-3.0.6.min.js"></script>
    <script src="assets/js/waypoints.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    <script src="assets/js/sticker.js"></script>
    <script src="assets/js/main.js"></script>

    <datalist id="actors-list">
        <?php foreach ($allActors as $a): ?>
            <option value="<?php echo htmlspecialchars($a->first_name . ' ' . $a->last_name); ?>">
        <?php endforeach; ?>
    </datalist>


    <datalist id="films-list-all">

    </datalist>

    <script>
    function addAuthorField() {
        var container = document.getElementById("authors-container");
        var p = document.createElement("p");
        p.className = "author-input";
        p.innerHTML = '<input type="text" name="authors[]" list="actors-list" placeholder="Auteur (Prénom Nom)" class="form-control" style="width: 100%;">';
        container.appendChild(p);
    }
    
    function addAuthorFieldEdit() {
        var container = document.getElementById("authors-container-edit");
        var p = document.createElement("p");
        p.className = "author-input";
        p.innerHTML = '<input type="text" name="authors[]" list="actors-list" placeholder="Auteur (Prénom Nom)" class="form-control" style="width: 100%;">';
        container.appendChild(p);
    }

    function addFilmFieldActor() {
        var container = document.getElementById("films-container-actor");
        var p = document.createElement("p");
        p.className = "film-input";
        p.innerHTML = '<input type="text" name="films[]" list="films-list-all" placeholder="Titre du film" class="form-control film-autocomplete" style="width: 100%;" autocomplete="off">';
        container.appendChild(p);
    }

    $(document).ready(function() {
        $('#search_client').on('keyup', function() {
            var query = $(this).val();
            if (query.length >= 2) {
                $.ajax({
                    url: 'tableaudebord.php?ajax_search=1',
                    method: 'GET',
                    data: { type: 'client', query: query },
                    dataType: 'json',
                    success: function(data) {
                        var html = '';
                        if(data.length > 0) {
                             $.each(data, function(index, item) {
                                 html += '<a href="#" class="list-group-item list-group-item-action client-item" data-name="' + item.label.split('(')[0].trim() + '">' + item.label + '</a>';
                             });
                        }
                        $('#client_suggestions').html(html);
                    }
                });
            } else {
                $('#client_suggestions').html('');
            }
        });

        $(document).on('click', '.client-item', function(e) {
            e.preventDefault();
            $('#search_client').val($(this).data('name'));
            $('#client_suggestions').html('');
        });

        $('#search_film').on('keyup', function() {
            var query = $(this).val();
            if (query.length >= 2) {
                $.ajax({
                    url: 'tableaudebord.php?ajax_search=1',
                    method: 'GET',
                    data: { type: 'film', query: query },
                    dataType: 'json',
                    success: function(data) {
                         var html = '';
                         if(data.length > 0) {
                             $.each(data, function(index, item) {
                                 html += '<a href="#" class="list-group-item list-group-item-action film-item" data-name="' + item.label.split('(')[0].trim() + '">' + item.label + '</a>';
                             });
                         }
                         $('#film_suggestions').html(html);
                    }
                });
            } else {
                $('#film_suggestions').html('');
            }
        });

        $(document).on('click', '.film-item', function(e) {
             e.preventDefault();
             $('#search_film').val($(this).data('name'));
             $('#film_suggestions').html('');
        });

         $('#search_actor').on('keyup', function() {
            var query = $(this).val();
            if (query.length >= 2) {
                $.ajax({
                    url: 'tableaudebord.php?ajax_search=1',
                    method: 'GET',
                    data: { type: 'actor', query: query },
                    dataType: 'json',
                    success: function(data) {
                         var html = '';
                         if(data.length > 0) {
                             $.each(data, function(index, item) {
                                 html += '<a href="#" class="list-group-item list-group-item-action actor-item" data-name="' + item.label + '">' + item.label + '</a>';
                             });
                         }
                         $('#actor_suggestions').html(html);
                    }
                });
            } else {
                 $('#actor_suggestions').html('');
            }
         });
         
         $(document).on('click', '.actor-item', function(e) {
             e.preventDefault();
             $('#search_actor').val($(this).data('name'));
             $('#actor_suggestions').html('');
        });
)
        $(document).on('keyup', '.film-autocomplete', function() {
            var query = $(this).val();
            var suggestionsBox = $(this).siblings('.film-suggestions'); 
             if(suggestionsBox.length == 0) {
                 $(this).after('<div class="film-suggestions list-group" style="position: absolute; width: 100%; z-index: 1000;"></div>');
                 suggestionsBox = $(this).next();
             }

            if (query.length >= 2) {
                $.ajax({
                    url: 'tableaudebord.php?ajax_search=1',
                    method: 'GET',
                    data: { type: 'film', query: query },
                    dataType: 'json',
                    success: function(data) {
                         var html = '';
                         if(data.length > 0) {
                             $.each(data, function(index, item) {
                                 html += '<a href="#" class="list-group-item list-group-item-action film-sub-item" data-name="' + item.label + '">' + item.label + '</a>';
                             });
                         }
                         suggestionsBox.html(html);
                    }
                });
            } else {
                suggestionsBox.html('');
            }
        });

        $(document).on('click', '.film-sub-item', function(e) {
            e.preventDefault();
             var name = $(this).data('name');
             var input = $(this).closest('.film-input').find('input');
             input.val(name);
             $(this).parent().html('');
        });

        $(document).click(function(e) {
             if (!$(e.target).closest('#search_client, #client_suggestions').length) {
                 $('#client_suggestions').html('');
             }
             if (!$(e.target).closest('#search_film, #film_suggestions').length) {
                 $('#film_suggestions').html('');
             }
             if (!$(e.target).closest('#search_actor, #actor_suggestions').length) {
                 $('#actor_suggestions').html('');
             }
             if (!$(e.target).closest('.film-input').length) {
                 $('.film-suggestions').html('');
             }
        });
    });

    </script>
</body>
</html>