<header style="display: flex; justify-content: flex-end; align-items: center; padding-bottom: 2rem; margin-bottom: 2rem; border-bottom: 1px solid var(--glass-border);">
    
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <a href="<?= e(str_replace('://', '://' . $currentUser['username'] . '.', $app->config('app_url'))) ?>" target="_blank" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
            <i class="fas fa-external-link-alt"></i> View Public Bio
        </a>
        
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: bold;">
                <?= strtoupper(substr($currentUser['username'], 0, 1)) ?>
            </div>
            <div>
                <div style="font-weight: 600; line-height: 1.2;"><?= e($currentUser['full_name'] ?: $currentUser['username']) ?></div>
                <div style="font-size: 0.8rem; color: var(--text-muted);">@<?= e($currentUser['username']) ?></div>
            </div>
        </div>

        <form action="/logout" method="POST" style="margin: 0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>
</header>
