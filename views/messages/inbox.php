<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h2><i class="fas fa-envelope"></i> Messages</h2>
        <p class="text-muted">Chat with other users on the platform.</p>
    </div>
    
    <?php if (!empty($conversations)): ?>
    <div style="position: relative; width: 250px;">
        <i class="fas fa-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
        <input type="text" id="conversation_search" class="form-control" placeholder="Search conversations..." style="padding-left: 2.5rem; border-radius: 100px;">
    </div>
    <?php endif; ?>
</div>

<div class="glass-card">
    <?php if (empty($conversations)): ?>
        <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
            <i class="fas fa-comments" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>No active conversations.</p>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column;">
            <?php foreach ($conversations as $conv): ?>
                <a href="/dashboard/messages/<?= $conv['id'] ?>" class="list-item conversation-item" data-search="<?= strtolower(e($conv['other_username'] . ' ' . $conv['other_name'])) ?>" style="text-decoration: none; padding: 1.5rem; border: none; border-bottom: 1px solid var(--glass-border); border-radius: 0; margin: 0; transition: background 0.2s;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: bold; color: white; margin-right: 1rem;">
                        <?= strtoupper(substr($conv['other_username'], 0, 1)) ?>
                    </div>
                    
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.25rem;">
                            <h4 style="margin: 0; color: var(--text-main); font-size: 1.1rem;">
                                <?= e($conv['other_name'] ?: $conv['other_username']) ?>
                                <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: normal; margin-left: 0.5rem;">@<?= e($conv['other_username']) ?></span>
                            </h4>
                            <span style="font-size: 0.8rem; color: var(--text-muted);"><?= timeAgo($conv['last_message_at']) ?></span>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="color: var(--text-muted); font-size: 0.95rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 400px; <?= $conv['unread_count'] > 0 ? 'font-weight: bold; color: var(--text-main);' : '' ?>">
                                <?= $conv['last_message'] ? e($conv['last_message']) : '<em>No messages yet</em>' ?>
                            </div>
                            
                            <?php if ($conv['unread_count'] > 0): ?>
                                <span style="background: var(--danger); color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: bold;">
                                    <?= $conv['unread_count'] ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
            <div id="no_results_msg" style="display: none; text-align: center; padding: 2rem; color: var(--text-muted);">
                No conversations match your search.
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('conversation_search');
    if (!searchInput) return;
    
    const items = document.querySelectorAll('.conversation-item');
    const noResultsMsg = document.getElementById('no_results_msg');
    
    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();
        let visibleCount = 0;
        
        items.forEach(item => {
            const searchStr = item.dataset.search;
            if (searchStr.includes(term)) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        if (visibleCount === 0 && term !== '') {
            noResultsMsg.style.display = 'block';
        } else {
            noResultsMsg.style.display = 'none';
        }
    });
});
</script>
