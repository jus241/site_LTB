<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (isset($adminBaseHref)): ?>
        <base href="<?= htmlspecialchars($adminBaseHref, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <title><?= htmlspecialchars($adminPageTitle ?? 'Tableau de bord', ENT_QUOTES, 'UTF-8') ?> | Lycée technique de BIKELE</title>
    <link rel="shortcut icon" href="../asset/images/logo/logo_sans_fond_ltb.webp" type="image/x-icon">
    <link rel="stylesheet" href="assets/dashboard_css/dashboard_principale.css">
    <script src="https://kit.fontawesome.com/e6f374f6c0.js" crossorigin="anonymous"></script>
</head>