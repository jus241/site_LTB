<?php $currentAdminPage = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
    <aside class="sidebar" id="sidebar">
            <!-- En-tête / identité du portail -->
            <div class="sidebar-brand">
                <div class="brand-logo">
                    <img src="../asset/images/logo/logo_sans_fond_ltb.webp" alt="Logo du Lycée technique de BIKELE">
                </div>
                <div class="brand-text">
                    <h1>Lycée technique de <span>BIKELE</span></h1>
                    <span>Administration</span>
                </div>
                <button class="close-sidebar-btn" id="closeSidebar" aria-label="Fermer le menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <!-- Navigation principale -->
            <nav class="sidebar-nav" aria-label="Navigation principale">
                <p class="nav-heading">MENU PRINCIPAL</p>
                <a href="dashboard.php" class="nav-link<?= $currentAdminPage === 'dashboard.php' ? ' active' : '' ?>"<?= $currentAdminPage === 'dashboard.php' ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="pages/Accueil.php" class="nav-link<?= $currentAdminPage === 'Accueil.php' ? ' active' : '' ?>"<?= $currentAdminPage === 'Accueil.php' ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-house"></i>
                    <span>Accueil</span>
                </a>
                <p class="nav-heading">VIE SCOLAIRE</p>
                <a href="pages/filieres.php" class="nav-link<?= $currentAdminPage === 'filieres.php' ? ' active' : '' ?>"<?= $currentAdminPage === 'filieres.php' ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-book-open"></i>
                    <span>Filières</span>
                </a>
                <a href="pages/actualites.php" class="nav-link<?= $currentAdminPage === 'actualites.php' ? ' active' : '' ?>"<?= $currentAdminPage === 'actualites.php' ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-newspaper"></i>
                    <span>Actualités</span>
                </a>
                <a href="pages/evenements.php" class="nav-link<?= $currentAdminPage === 'evenements.php' ? ' active' : '' ?>"<?= $currentAdminPage === 'evenements.php' ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Événements</span>
                </a>
                <p class="nav-heading">GESTION DES MEMBRES</p>
                <a href="pages/eleves.php" class="nav-link<?= $currentAdminPage === 'eleves.php' ? ' active' : '' ?>"<?= $currentAdminPage === 'eleves.php' ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Élèves</span>
                </a>
                <a href="pages/enseignants.php" class="nav-link<?= $currentAdminPage === 'enseignants.php' ? ' active' : '' ?>"<?= $currentAdminPage === 'enseignants.php' ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-chalkboard-user"></i>
                    <span>Enseignants</span>
                </a>
                <p class="nav-heading">COMMUNICATION</p>
                <a href="pages/messages.php" class="nav-link<?= $currentAdminPage === 'messages.php' ? ' active' : '' ?>"<?= $currentAdminPage === 'messages.php' ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid fa-envelope"></i>
                    <span>Messages</span>
                </a>
                <a href="notifications.html" class="nav-link">
                    <i class="fa-solid fa-bell"></i>
                    <span>Notifications</span>
                </a>
                <p class="nav-heading">CONFIGURATION</p>
                <a href="parametres.html" class="nav-link">
                    <i class="fa-solid fa-gear"></i>
                    <span>Paramètres</span>
                </a>
            </nav>
            <!-- Bas de la sidebar : profil et déconnexion -->
            <div class="sidebar-bottom">
                <div class="admin-profile">
                    <div class="admin-avatar">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div class="admin-info">
                        <strong>Administrateur</strong>
                        <span>Gestion de l'école</span>
                    </div>
                </div>
                <a href="deconnexion.php" class="logout-link">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Déconnexion</span>
                </a>
            </div>
    </aside>
