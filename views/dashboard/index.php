<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Dashboard Overview</h2>
    <span class="badge" style="background: var(--primary);"><?= greeting() ?>, <?= e($currentUser['full_name'] ?: $currentUser['username']) ?>!</span>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Link Clicks</div>
        <div class="stat-value" style="color: var(--primary);"><?= number_format($totalClicks) ?></div>
        <div class="stat-label" style="font-size: 0.8rem;"><i class="fas fa-chart-line"></i> Lifetime</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Profile Views</div>
        <div class="stat-value" style="color: var(--secondary);"><?= number_format($pageViews) ?></div>
        <div class="stat-label" style="font-size: 0.8rem;"><i class="fas fa-eye"></i> Lifetime</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Active Links</div>
        <div class="stat-value"><?= $totalLinks ?></div>
        <div class="stat-label" style="font-size: 0.8rem;"><a href="/dashboard/links">Manage Links &rarr;</a></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Projects</div>
        <div class="stat-value"><?= $totalProjects ?></div>
        <div class="stat-label" style="font-size: 0.8rem;"><a href="/dashboard/projects">Manage Projects &rarr;</a></div>
    </div>
</div>

<div class="glass-card" style="margin-bottom: 2rem;">
    <h3><i class="fas fa-share-alt"></i> Share your link</h3>
    <p class="text-muted" style="margin-bottom: 1rem;">Copy your unique bio link and share it on your social media profiles.</p>
    
    <div style="display: flex; gap: 1rem;">
        <input type="text" id="shareUrl" class="form-control" value="<?= e(str_replace('://', '://' . $currentUser['username'] . '.', $app->config('app_url'))) ?>" readonly>
        <button class="btn btn-primary" onclick="copyLink()">
            <i class="fas fa-copy"></i> Copy
        </button>
    </div>
</div>

<script>
function copyLink() {
    const input = document.getElementById('shareUrl');
    input.select();
    document.execCommand('copy');
    
    // Simple toast fallback
    alert('Link copied to clipboard!');
}
</script>
