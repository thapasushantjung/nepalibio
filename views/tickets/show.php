<div style="margin-bottom: 2rem;">
    <a href="<?= $isAdmin ? '/admin/tickets' : '/dashboard/tickets' ?>" style="color: var(--text-muted); text-decoration: none;">&larr; Back to Tickets</a>
</div>

<div style="display: flex; gap: 2rem; align-items: flex-start; flex-wrap: wrap;">
    
    <!-- Left Column: Chat Thread -->
    <div style="flex: 1; min-width: 300px;">
        <div class="glass-card" style="margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 1rem;">
                <div>
                    <h2 style="margin: 0;"><?= e($ticket['subject']) ?></h2>
                    <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.5rem;">
                        Ticket: #<?= e($ticket['ticket_uid']) ?> | Created: <?= timeAgo($ticket['created_at']) ?>
                    </div>
                </div>
                <span class="badge badge-<?= e($ticket['status']) ?>" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                    <?= str_replace('_', ' ', strtoupper(e($ticket['status']))) ?>
                </span>
            </div>
            
            <!-- Original Description -->
            <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--bg-dark); display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid var(--glass-border);">
                    <?= strtoupper(substr($ticket['reporter_name'], 0, 1)) ?>
                </div>
                <div style="flex: 1; background: rgba(0,0,0,0.2); padding: 1.5rem; border-radius: 0 12px 12px 12px; border: 1px solid var(--glass-border);">
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                        <strong>@<?= e($ticket['reporter_name']) ?></strong> (Reporter) &middot; <?= timeAgo($ticket['created_at']) ?>
                    </div>
                    <div style="white-space: pre-wrap; line-height: 1.6;"><?= e($ticket['description']) ?></div>
                </div>
            </div>

            <!-- Replies -->
            <?php foreach ($replies as $reply): ?>
                <?php $isSystem = $reply['role'] === 'admin'; ?>
                <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: <?= $isSystem ? 'var(--primary)' : 'var(--bg-dark)' ?>; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid var(--glass-border);">
                        <?= $isSystem ? '<i class="fas fa-shield-alt"></i>' : strtoupper(substr($reply['username'], 0, 1)) ?>
                    </div>
                    <div style="flex: 1; background: <?= $isSystem ? 'rgba(108, 99, 255, 0.1)' : 'rgba(0,0,0,0.2)' ?>; padding: 1.5rem; border-radius: 0 12px 12px 12px; border: 1px solid <?= $isSystem ? 'rgba(108, 99, 255, 0.3)' : 'var(--glass-border)' ?>;">
                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.5rem;">
                            <strong>@<?= e($reply['username']) ?></strong> <?= $isSystem ? '<span class="badge" style="background:var(--primary); font-size:0.6rem; padding:0.1rem 0.3rem;">ADMIN</span>' : '' ?> &middot; <?= timeAgo($reply['created_at']) ?>
                        </div>
                        <div style="white-space: pre-wrap; line-height: 1.6;"><?= e($reply['body']) ?></div>
                        
                        <?php if ($reply['attachment_url']): ?>
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                                <a href="<?= e($reply['attachment_url']) ?>" target="_blank" class="btn btn-secondary" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                                    <i class="fas fa-paperclip"></i> View Attachment
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Resolution Note (if closed/resolved) -->
            <?php if (in_array($ticket['status'], ['resolved', 'closed']) && $ticket['resolution_note']): ?>
                <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 12px; text-align: center;">
                    <h4 style="color: var(--success); margin-bottom: 0.5rem;"><i class="fas fa-check-circle"></i> Final Resolution</h4>
                    <p style="margin-bottom: 0.5rem;"><?= nl2br(e($ticket['resolution_note'])) ?></p>
                    <small style="color: var(--text-muted);">Resolved by @<?= e($ticket['resolved_by_name']) ?></small>
                </div>
            <?php endif; ?>

            <!-- Reply Form (if open/under_review/escalated) -->
            <?php if (!in_array($ticket['status'], ['resolved', 'closed'])): ?>
                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--glass-border);">
                    <form action="/dashboard/tickets/<?= e($ticket['ticket_uid']) ?>/reply" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label class="form-label">Add Reply / Evidence</label>
                            <textarea name="body" class="form-control" rows="4" required placeholder="Type your message here..."></textarea>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <input type="file" name="attachment" class="form-control" style="width: auto; max-width: 250px; font-size: 0.8rem;" accept="image/*,application/pdf">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-reply"></i> Send Reply
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Column: Metadata & Admin Actions -->
    <div style="width: 300px;">
        <div class="glass-card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.1rem; margin-bottom: 1rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 0.5rem;">Ticket Details</h3>
            
            <div style="margin-bottom: 1rem; font-size: 0.9rem;">
                <div style="color: var(--text-muted); margin-bottom: 0.2rem;">Reporter</div>
                <div style="font-weight: 600;">@<?= e($ticket['reporter_name']) ?></div>
            </div>

            <?php if ($ticket['against_id']): ?>
                <div style="margin-bottom: 1rem; font-size: 0.9rem;">
                    <div style="color: var(--text-muted); margin-bottom: 0.2rem;">Disputed User</div>
                    <div style="font-weight: 600; color: var(--danger);">@<?= e($ticket['against_name']) ?></div>
                </div>
            <?php endif; ?>

            <?php if ($ticket['amount_disputed']): ?>
                <div style="margin-bottom: 1rem; font-size: 0.9rem;">
                    <div style="color: var(--text-muted); margin-bottom: 0.2rem;">Amount in Dispute</div>
                    <div style="font-weight: 600; font-size: 1.1rem; color: var(--warning);"><?= formatCurrency($ticket['amount_disputed']) ?></div>
                </div>
            <?php endif; ?>
            
            <?php if ($ticket['escalated_at']): ?>
                <div style="margin-bottom: 1rem; font-size: 0.9rem; color: var(--danger);">
                    <i class="fas fa-exclamation-triangle"></i> Escalated <?= timeAgo($ticket['escalated_at']) ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($isAdmin): ?>
            <div class="glass-card" style="padding: 1.5rem; border-color: var(--primary);">
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem; color: var(--primary);"><i class="fas fa-shield-alt"></i> Admin Actions</h3>
                
                <form action="/admin/tickets/<?= e($ticket['ticket_uid']) ?>/status" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label">Change Status</label>
                        <select name="status" class="form-control" style="appearance: none;" onchange="toggleResolution(this.value)">
                            <option value="open" <?= $ticket['status'] === 'open' ? 'selected' : '' ?>>Open</option>
                            <option value="under_review" <?= $ticket['status'] === 'under_review' ? 'selected' : '' ?>>Under Review</option>
                            <option value="escalated" <?= $ticket['status'] === 'escalated' ? 'selected' : '' ?>>Escalated</option>
                            <option value="resolved" <?= $ticket['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                            <option value="closed" <?= $ticket['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                        </select>
                    </div>

                    <div class="form-group" id="resolutionBlock" style="display: <?= in_array($ticket['status'], ['resolved', 'closed']) ? 'block' : 'none' ?>;">
                        <label class="form-label">Resolution Note (Sent to users)</label>
                        <textarea name="resolution_note" class="form-control" rows="3"><?= e($ticket['resolution_note']) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Update Ticket</button>
                </form>
            </div>
            
            <script>
            function toggleResolution(val) {
                document.getElementById('resolutionBlock').style.display = (val === 'resolved' || val === 'closed') ? 'block' : 'none';
            }
            </script>
        <?php endif; ?>
    </div>
</div>
