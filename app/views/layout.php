
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="<?= htmlspecialchars($description ?? '') ?>">
    <meta name="author" content="">

    <title><?= htmlspecialchars($title ?? 'HexaShop') ?></title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap"
          rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/font-awesome.css">
    <link rel="stylesheet" href="/assets/css/templatemo-hexashop.css">
    <link rel="stylesheet" href="/assets/css/owl-carousel.css">
    <link rel="stylesheet" href="/assets/css/lightbox.css">

    <!-- CSS supplémentaires propres à chaque page -->
    <?php foreach (($styles ?? []) as $style): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($style) ?>">
    <?php endforeach; ?>

</head>

<body>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <!-- Contenu dynamique -->
    <?= $content ?? '' ?>

    <?php require __DIR__ . '/partials/footer.php'; ?>

    <!-- JavaScript supplémentaires propres à chaque page -->
    <?php foreach (($scripts ?? []) as $script): ?>
        <script src="<?= htmlspecialchars($script) ?>"></script>
    <?php endforeach; ?>

</body>
</html>
