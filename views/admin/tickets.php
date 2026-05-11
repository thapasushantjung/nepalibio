<div style="margin-bottom: 2rem;">
    <h2><i class="fas fa-clipboard-list"></i> All Platform Tickets</h2>
    <p class="text-muted">Manage system-wide disputes and support requests.</p>
</div>

<div class="stats-grid" style="margin-bottom: 2rem;">
    <div class="stat-card" style="border-color: var(--danger);">
        <div class="stat-label">Escalated (Auto-flagged)</div>
        <div class="stat-value" style="color: var(--danger);"><?= $stats['escalated'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Open</div>
        <div class="stat-value"><?= $stats['open'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Under Review</div>
        <div class="stat-value"><?= $stats['under_review'] ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Resolved</div>
        <div class="stat-value" style="color: var(--success);"><?= $stats['resolved'] ?></div>
    </div>
</div>

<div class="glass-card" style="margin-bottom: 2rem; padding: 1rem;">
    <div style="display: flex; gap: 1rem;">
        <a href="/admin/tickets" class="btn <?= !$currentStatus ? 'btn-primary' : 'btn-secondary' ?>">All</a>
        <a href="/admin/tickets?status=escalated" class="btn <?= $currentStatus === 'escalated' ? 'btn-danger' : 'btn-secondary' ?>">Escalated</a>
        <a href="/admin/tickets?status=open" class="btn <?= $currentStatus === 'open' ? 'btn-primary' : 'btn-secondary' ?>">Open</a>
        <a href="/admin/tickets?status=under_review" class="btn <?= $currentStatus === 'under_review' ? 'btn-primary' : 'btn-secondary' ?>">Under Review</a>
    </div>
</div>

<div class="glass-card" style="padding: 0; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 1px solid var(--glass-border); background: rgba(0,0,0,0.2);">
                <th style="padding: 1rem;">UID / Subject</th>
                <th style="padding: 1rem;">Parties</th>
                <th style="padding: 1rem;">Status</th>
                <th style="padding: 1rem;">Amount</th>
                <th style="padding: 1rem;">Updated</th>
                <th style="padding: 1rem;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tickets as $t): ?>
                <tr style="border-bottom: 1px solid var(--glass-border);">
                    <td style="padding: 1rem;">
                        <div style="font-weight: bold; margin-bottom: 0.25rem;"><?= e($t['subject']) ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">#<?= e($t['ticket_uid']) ?></div>
                    </td>
                    <td style="padding: 1rem; font-size: 0.9rem;">
                        <div><strong style="color: var(--text-muted);">Reporter:</strong> @<?= e($t['reporter_name']) ?></div>
                        <?php if ($t['against_id']): ?>
                            <div><strong style="color: var(--text-muted);">Against:</strong> <span style="color: var(--danger);">@<?= e($t['against_name']) ?></span></div>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem;">
                        <span class="badge badge-<?= e($t['status']) ?>"><?= str_replace('_', ' ', strtoupper(e($t['status']))) ?></span>
                        <?php if ($t['status'] === 'escalated' && $t['escalated_at']): ?>
                            <div style="font-size: 0.75rem; color: var(--danger); margin-top: 0.25rem;">Since <?= date('M j', strtotime($t['escalated_at'])) ?></div>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1rem; font-size: 0.9rem;">
                        <?= $t['amount_disputed'] ? formatCurrency($t['amount_disputed']) : '<span style="color: var(--text-muted);">-</span>' ?>
                    </td>
                    <td style="padding: 1rem; font-size: 0.9rem; color: var(--text-muted);">
                        <?= timeAgo($t['updated_at']) ?>
                    </td>
                    <td style="padding: 1rem;">
                        <a href="/dashboard/tickets/<?= e($t['ticket_uid']) ?>" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($tickets)): ?>
                <tr>
                    <td colspan="6" style="padding: 3rem; text-align: center; color: var(--text-muted);">No tickets found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
