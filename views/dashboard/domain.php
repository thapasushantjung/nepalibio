<h2><i class="fas fa-globe"></i> Custom Domain</h2>
<p class="text-muted" style="margin-bottom: 2rem;">Map your own domain name (e.g., ramesh.com.np) to your portfolio.</p>

<div class="glass-card">
    <div class="alert alert-success" style="background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2); color: #60a5fa;">
        <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-info-circle"></i> How to setup</h4>
        <ol style="margin-left: 1.5rem; font-size: 0.9rem;">
            <li style="margin-bottom: 0.5rem;">Enter your domain name below (e.g., portfolio.mydomain.com).</li>
            <li style="margin-bottom: 0.5rem;">Go to your domain registrar's DNS settings.</li>
            <li>Create an <strong>A Record</strong> pointing to our server IP: <strong style="color: white; background: rgba(255,255,255,0.1); padding: 0.2rem 0.4rem; border-radius: 4px;">[SERVER_IP]</strong> (or setup a CNAME if using a subdomain).</li>
        </ol>
    </div>

    <form action="/dashboard/domain" method="POST">
        <?= csrf_field() ?>
        
        <div class="form-group" style="max-width: 500px;">
            <label class="form-label">Your Custom Domain</label>
            <div style="display: flex; gap: 1rem;">
                <input type="text" name="domain" class="form-control" 
                       value="<?= e($domain['domain'] ?? '') ?>" 
                       placeholder="e.g. ramesh.com.np">
                <button type="submit" class="btn btn-primary" style="white-space: nowrap;">
                    <i class="fas fa-save"></i> Save Domain
                </button>
            </div>
            <small class="text-muted" style="display: block; margin-top: 0.5rem;">Leave blank and save to remove the custom domain.</small>
        </div>
    </form>

    <?php if ($domain): ?>
        <hr style="border-color: var(--glass-border); margin: 2rem 0;">
        <div>
            <h4>Status: 
                <?php if ($domain['is_verified']): ?>
                    <span style="color: var(--success);"><i class="fas fa-check-circle"></i> Verified</span>
                <?php else: ?>
                    <span style="color: var(--warning);"><i class="fas fa-clock"></i> Pending Verification</span>
                <?php endif; ?>
            </h4>
            <p class="text-muted" style="font-size: 0.9rem; margin-top: 0.5rem;">
                Your portfolio is currently accessible at <a href="http://<?= e($domain['domain']) ?>" target="_blank">http://<?= e($domain['domain']) ?></a>
                <br>
                <em>Note: DNS propagation can take up to 48 hours.</em>
            </p>
        </div>
    <?php endif; ?>
</div>
