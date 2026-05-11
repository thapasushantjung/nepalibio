<div style="margin-bottom: 2rem;">
    <h2><i class="fas fa-users-cog"></i> User Management</h2>
    <p class="text-muted">Total Users: <?= number_format($totalUsers) ?> &middot; Total Page Views: <?= number_format($totalViews) ?></p>
</div>

<div class="glass-card" style="padding: 0; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 1px solid var(--glass-border); background: rgba(0,0,0,0.2);">
                <th style="padding: 1rem;">ID</th>
                <th style="padding: 1rem;">User</th>
                <th style="padding: 1rem;">Role</th>
                <th style="padding: 1rem;">Portfolio Status</th>
                <th style="padding: 1rem;">Stats</th>
                <th style="padding: 1rem;">Joined</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr style="border-bottom: 1px solid var(--glass-border);">
                    <td style="padding: 1rem; color: var(--text-muted);">#<?= $u['id'] ?></td>
                    <td style="padding: 1rem;">
                        <div style="font-weight: bold;"><?= e($u['full_name']) ?></div>
                        <div style="font-size: 0.85rem; color: var(--text-muted);">@<?= e($u['username']) ?> &middot; <?= e($u['email']) ?></div>
                    </td>
                    <td style="padding: 1rem;">
                        <?php if ($u['role'] === 'admin'): ?>
                            <span class="badge" style="background: var(--primary);">Admin</span>
                        <?php else: ?>
                            <span class="badge" style="background: rgba(255,255,255,0.1);">User</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <?php if ($u['is_published']): ?>
                            <span style="color: var(--success);"><i class="fas fa-check-circle"></i> Published</span>
                            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.2rem;">Tpl: <?= e($u['template']) ?></div>
                            <a href="/u/<?= e($u['username']) ?>" target="_blank" style="font-size: 0.8rem;">View Link <i class="fas fa-external-link-alt"></i></a>
                        <?php else: ?>
                            <span style="color: var(--text-muted);"><i class="fas fa-eye-slash"></i> Draft</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem; font-size: 0.9rem;">
                        <div><i class="fas fa-eye fa-fw text-muted"></i> <?= number_format($u['page_views'] ?? 0) ?> views</div>
                        <div><i class="fas fa-link fa-fw text-muted"></i> <?= $u['link_count'] ?> links</div>
                    </td>
                    <td style="padding: 1rem; font-size: 0.9rem; color: var(--text-muted);">
                        <?= date('M j, Y', strtotime($u['created_at'])) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
