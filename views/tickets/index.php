<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h2><i class="fas fa-ticket-alt"></i> Tickets & Disputes</h2>
        <p class="text-muted">Manage payment disputes or contact support.</p>
    </div>
    <a href="/dashboard/tickets/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Open New Ticket
    </a>
</div>

<div class="glass-card" style="margin-bottom: 2rem; padding: 1rem;">
    <div style="display: flex; gap: 1rem;">
        <a href="/dashboard/tickets" class="btn <?= !$currentStatus ? 'btn-primary' : 'btn-secondary' ?>">All</a>
        <a href="/dashboard/tickets?status=open" class="btn <?= $currentStatus === 'open' ? 'btn-primary' : 'btn-secondary' ?>">Open</a>
        <a href="/dashboard/tickets?status=under_review" class="btn <?= $currentStatus === 'under_review' ? 'btn-primary' : 'btn-secondary' ?>">Under Review</a>
        <a href="/dashboard/tickets?status=escalated" class="btn <?= $currentStatus === 'escalated' ? 'btn-primary' : 'btn-secondary' ?>">Escalated</a>
        <a href="/dashboard/tickets?status=resolved" class="btn <?= $currentStatus === 'resolved' ? 'btn-primary' : 'btn-secondary' ?>">Resolved</a>
    </div>
</div>

<div class="glass-card">
    <?php if (empty($tickets)): ?>
        <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
            <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>No tickets found.</p>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($tickets as $ticket): ?>
                <a href="/dashboard/tickets/<?= e($ticket['ticket_uid']) ?>" class="list-item" style="text-decoration: none; display: flex; align-items: center; padding: 1.5rem; transition: transform 0.2s;">
                    <div style="font-size: 1.5rem; margin-right: 1.5rem; color: var(--text-muted);">
                        <?php if ($ticket['status'] === 'resolved'): ?>
                            <i class="fas fa-check-circle" style="color: var(--success);"></i>
                        <?php elseif ($ticket['status'] === 'escalated'): ?>
                            <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i>
                        <?php else: ?>
                            <i class="fas fa-ticket-alt"></i>
                        <?php endif; ?>
                    </div>
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                            <h4 style="margin: 0; color: var(--text-main);"><?= e($ticket['subject']) ?></h4>
                            <span class="badge badge-<?= e($ticket['status']) ?>">
                                <?= str_replace('_', ' ', e($ticket['status'])) ?>
                            </span>
                        </div>
                        <div style="font-size: 0.85rem; color: var(--text-muted); display: flex; gap: 1.5rem;">
                            <span><strong>UID:</strong> <?= e($ticket['ticket_uid']) ?></span>
                            <?php if ($ticket['against_id']): ?>
                                <span>
                                    <strong>Type:</strong> Payment Dispute
                                    <?php if ($ticket['reporter_id'] == $currentUser['id']): ?>
                                        (Against: @<?= e($ticket['against_name']) ?>)
                                    <?php else: ?>
                                        (Reported by: @<?= e($ticket['reporter_name']) ?>)
                                    <?php endif; ?>
                                </span>
                            <?php else: ?>
                                <span><strong>Type:</strong> General Support</span>
                            <?php endif; ?>
                            <span><strong>Updated:</strong> <?= timeAgo($ticket['updated_at']) ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
