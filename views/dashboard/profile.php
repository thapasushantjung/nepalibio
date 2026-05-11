<h2><i class="fas fa-user-circle"></i> Edit Profile</h2>
<p class="text-muted" style="margin-bottom: 2rem;">Update your personal details, bio, and avatar.</p>

<div class="glass-card">
    <form action="/dashboard/profile" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div style="display: flex; gap: 2rem; margin-bottom: 2rem; align-items: center;">
            <div>
                <?php if ($portfolio['avatar_url']): ?>
                    <img src="<?= e($portfolio['avatar_url']) ?>" alt="Avatar" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary);">
                <?php else: ?>
                    <div style="width: 100px; height: 100px; border-radius: 50%; background: var(--bg-dark); display: flex; align-items: center; justify-content: center; font-size: 2rem; border: 3px dashed var(--glass-border);">
                        <i class="fas fa-camera text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div class="form-group" style="flex: 1; margin: 0;">
                <label class="form-label">Profile Avatar</label>
                <input type="file" name="avatar" class="form-control" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">Max size: 5MB. Recommended: 500x500px square.</small>
            </div>
        </div>

        <div class="stats-grid" style="gap: 1rem; margin-bottom: 1rem;">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" value="<?= e($currentUser['full_name']) ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Headline / Title</label>
                <input type="text" name="headline" class="form-control" value="<?= e($portfolio['headline']) ?>" placeholder="e.g. Full-Stack Developer">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Bio</label>
            <textarea name="bio" class="form-control" rows="4" placeholder="Tell people a little about yourself..."><?= e($portfolio['bio']) ?></textarea>
        </div>

        <div class="stats-grid" style="gap: 1rem; margin-bottom: 1rem;">
            <div class="form-group">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" value="<?= e($portfolio['location']) ?>" placeholder="e.g. Kathmandu, Nepal">
            </div>
            <div class="form-group">
                <label class="form-label">Contact Email (Public)</label>
                <input type="email" name="contact_email" class="form-control" value="<?= e($portfolio['contact_email']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Contact Phone</label>
                <input type="text" name="contact_phone" class="form-control" value="<?= e($portfolio['contact_phone']) ?>">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 2rem;">
            <label class="form-label">Accent Color</label>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <input type="color" name="accent_color" value="<?= e($portfolio['accent_color']) ?>" style="height: 40px; width: 60px; padding: 0; border: none; border-radius: 4px; cursor: pointer; background: transparent;">
                <span class="text-muted">Used for buttons and highlights in some templates.</span>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 2rem;">
            <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                <input type="checkbox" name="is_published" value="1" <?= $portfolio['is_published'] ? 'checked' : '' ?> style="width: 18px; height: 18px;">
                <strong>Publish Portfolio</strong>
                <span class="text-muted">(Make your page visible to the public)</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save Changes
        </button>
    </form>
</div>
