<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'Trang chủ', ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <nav class="navbar navbar-expand-md bg-light justify-content-center">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link text-uppercase" href="<?= BASE_URL ?>"><b>Trang chủ</b></a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-uppercase" href="<?= BASE_URL . '?action=drinks' ?>"><b>Quản lý đồ uống</b></a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-uppercase" href="<?= BASE_URL . '?action=drinktypes' ?>"><b>Loại đồ uống</b></a>
            </li>
        </ul>
    </nav>

    <main class="container py-4">
        <?php if (isset($content_view)): ?>
            <?php require PATH_VIEW . $content_view; ?>
        <?php else: ?>
            <h1>Quản lý thực đơn đồ uống</h1>
        <?php endif; ?>
    </main>

</body>

</html>