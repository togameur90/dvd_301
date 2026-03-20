<div class="top-header-area" id="sticker">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-sm-12 text-center">
                <div class="main-menu-wrap">
                    <div class="site-logo">
                        <a href="<?php echo $chemin_racine; ?>index.php">
                            <img src="<?php echo $chemin_racine; ?>assets/img/logo-cd.png" alt="The Rewind Shop Logo">
                        </a>
                    </div>
                    <nav class="main-menu">
                        <ul>
                            <li class="<?php echo ($page_active == 'accueil') ? 'current-list-item' : ''; ?>">
                                <a href="<?php echo $chemin_racine; ?>index.php">Accueil</a>
                            </li>

                            <li class="<?php echo ($page_active == 'propos') ? 'current-list-item' : ''; ?>">
                                <a href="<?php echo $chemin_racine; ?>views/client/about.php">À propos</a>
                            </li>

                            <li class="<?php echo ($page_active == 'shop') ? 'current-list-item' : ''; ?>">
                                <a href="<?php echo $chemin_racine; ?>views/client/boutique.php">Boutique</a>
                            </li>

							<li class="<?php echo (strpos($page_active, 'admin') !== false) ? 'current-list-item' : ''; ?>">
                                <a href="#">Administrateurs</a>
                                <ul class="sub-menu">
                                    <?php
                                    if (isset($_SESSION['logged']) && $_SESSION['logged'] === true) { 
                                    ?>
                                        <li class="<?php echo (strpos($page_active, 'admin_tdb') !== false) ? 'current-list-item' : ''; ?>"><a href="<?php echo $chemin_racine; ?>views/admins/tableaudebord.php">Tableau de bord</a></li>
                                        <li class="<?php echo (strpos($page_active, 'admin_inventaire') !== false) ? 'current-list-item' : ''; ?>"><a href="<?php echo $chemin_racine; ?>views/admins/gestion_inventaire.php">Inventaire</a></li>
                                        <li class="<?php echo (strpos($page_active, 'admin_location') !== false) ? 'current-list-item' : ''; ?>"><a href="<?php echo $chemin_racine; ?>views/admins/location_ajout.php">Louer un film</a></li>
                                        <li class="<?php echo (strpos($page_active, 'admin_infos') !== false) ? 'current-list-item' : ''; ?>"><a href="<?php echo $chemin_racine; ?>views/admins/consultationadmin.php">Mon compte</a></li>
                                        <li class="<?php echo (strpos($page_active, 'admin_classement') !== false) ? 'current-list-item' : ''; ?>"><a href="<?php echo $chemin_racine; ?>views/admins/classement.php">Classements</a></li>
                                        <li><a href="<?php echo $chemin_racine; ?>config/logout.php" style="color: red;">Déconnexion</a></li>
                                    <?php 
                                    } else { 
                                    ?>
                                        <li><a href="<?php echo $chemin_racine; ?>views/client/connexion.php">Connexion Admin</a></li>
                                    <?php 
                                    } 
                                    ?>
                                </ul>
                            </li>
                            
                            <li>
                                <div class="header-icons">
                                    <a href="<?php echo $chemin_racine; ?>views/client/consultation.php">
										<i class="fas fa-user"></i>
									</a>
                                    
                                    <?php if(isset($_SESSION['store_id']) && $page_active === 'shop'): ?>
                                        <a href="<?php echo $chemin_racine; ?>views/client/choix_boutique.php" title="Changer de boutique" style="margin-left: 15px;">
                                            <i class="fas fa-store"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </li>
                        </ul>
                    </nav>
                    </div>
            </div>
        </div>
    </div>
</div>