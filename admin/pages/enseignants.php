<!DOCTYPE html>
<html lang="fr">

<?php
$adminPageTitle = 'Enseignants';
$adminBaseHref = '../';
require_once __DIR__ . '/../includes/head/head.php';
?>

<body>
    <div class="dashboard">
        <button class="mobile-menu-btn" id="openSidebar" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Ouvrir le menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <!-- SIDEBAR -->
        <?php require_once __DIR__ . '/../includes/Sidebar/sidebar.php'; ?>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <!-- CONTENU PRINCIPAL : exemple de zone de travail -->
        <main class="main-content">
            <?php require_once __DIR__ . '/../includes/Header/Header.php'; ?>
        </main>
    </div>

    <script src="../asset/Bootstrap/Bootstrap_src/boostrap.min.js"></script>
    <script src="assets/dashboard_js/siderbar/sidebar.js"></script>
</body>

</html>