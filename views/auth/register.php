<div class="glass-card">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 style="color: var(--primary);"><i class="fas fa-bolt"></i> <?= e($app->config('app_name')) ?></h1>
        <p class="text-muted">Create your free portfolio in minutes.</p>
    </div>

    <form action="/register" method="POST">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= e($app->session()->oldInput('full_name')) ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label">Username <small>(This will be your URL: /u/username)</small></label>
            <input type="text" name="username" class="form-control" value="<?= e($app->session()->oldInput('username')) ?>" required pattern="[a-zA-Z0-9_-]+" title="Only letters, numbers, dashes and underscores">
        </div>

        <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="<?= e($app->session()->oldInput('email')) ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
        </div>

        <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required minlength="6">
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <i class="fas fa-user-plus"></i> Register
        </button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
        Already have an account? <a href="/login">Login here</a>
    </div>
</div>
