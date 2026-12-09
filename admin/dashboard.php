<!DOCTYPE html>
<html lang="fr">

<?php require_once __DIR__ . '/includes/head/head.php'; ?>

<body>
    <div class="dashboard">
        <!-- SIDEBAR -->
        <?php require_once __DIR__ . '/includes/sidebar/sidebar.php'; ?>
        <!-- CONTENU PRINCIPAL : exemple de zone de travail -->
        <main class="main-content">
            <header class="content-header">
                <div>
                    <h2>Tableau de bord</h2>
                    <p>Bienvenue dans l'espace d'administration.</p>
                </div>
            </header>
            <section class="content-placeholder">
                <h3>Zone de contenu</h3>
                <p>Les statistiques et les informations de l'école
                    seront affichées ici.</p>
            </section>
        </main>
    </div>

    <script src="../asset/Bootstrap/Bootstrap_src/boostrap.min.js"></script>
</body>

</html>