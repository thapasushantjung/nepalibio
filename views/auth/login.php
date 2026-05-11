<div class="glass-card">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 style="color: var(--primary);"><i class="fas fa-bolt"></i> <?= e($app->config('app_name')) ?></h1>
        <p class="text-muted">Welcome back! Please login to your account.</p>
    </div>

    <form action="/login<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>" method="POST">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="<?= e($app->session()->oldInput('email')) ?>" required autofocus>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
        Don't have an account? <a href="/register">Create one here</a>
    </div>
</div>
