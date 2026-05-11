<h2><i class="fas fa-hashtag"></i> Social Links</h2>
<p class="text-muted" style="margin-bottom: 2rem;">Add links to your social media profiles. Leave the URL blank to remove a platform.</p>

<div class="glass-card">
    <form action="/dashboard/socials" method="POST">
        <?= csrf_field() ?>
        
        <?php
        // Organize existing socials by platform for easy lookup
        $existing = [];
        foreach ($socials as $s) {
            $existing[$s['platform']] = $s['url'];
        }
        ?>

        <div class="stats-grid">
            <?php foreach ($platforms as $platform): ?>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem; text-transform: capitalize;">
                        <i class="fab fa-<?= $platform ?> fa-fw"></i> <?= $platform ?>
                    </label>
                    <input type="hidden" name="platform[]" value="<?= $platform ?>">
                    <input type="url" name="social_url[]" class="form-control" 
                           value="<?= e($existing[$platform] ?? '') ?>" 
                           placeholder="https://<?= $platform ?>.com/...">
                </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Social Links
            </button>
        </div>
    </form>
</div>
