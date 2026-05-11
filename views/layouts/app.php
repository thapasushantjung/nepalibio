<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — <?= e($app->config('app_name')) ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
    <div class="app-layout">
        <!-- Sidebar -->
        <?php require $app->config('views_path') . '/partials/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navbar -->
            <?php require $app->config('views_path') . '/partials/navbar.php'; ?>
            
            <!-- Flash Messages -->
            <?php require $app->config('views_path') . '/partials/flash.php'; ?>

            <?= $content ?>
        </main>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>
