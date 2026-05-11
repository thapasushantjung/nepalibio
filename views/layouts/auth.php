<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($app->config('app_name')) ?> — Login/Register</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
    <div class="auth-layout">
        <div class="auth-container">
            <!-- Flash Messages -->
            <?php require $app->config('views_path') . '/partials/flash.php'; ?>
            
            <?= $content ?>
        </div>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>
