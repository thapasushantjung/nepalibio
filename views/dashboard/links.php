<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h2><i class="fas fa-link"></i> Manage Links</h2>
        <p class="text-muted">Add, reorder, and track clicks for your external links.</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').showModal()">
        <i class="fas fa-plus"></i> Add Link
    </button>
</div>

<div class="glass-card">
    <?php if (empty($links)): ?>
        <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
            <i class="fas fa-link" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>You haven't added any links yet.</p>
        </div>
    <?php else: ?>
        <div id="linkList">
            <?php foreach ($links as $link): ?>
                <div class="list-item" data-id="<?= $link['id'] ?>">
                    <div class="drag-handle">
                        <i class="fas fa-grip-lines"></i>
                    </div>
                    <div style="width: 40px; text-align: center; font-size: 1.2rem; color: var(--text-muted);">
                        <i class="fas fa-<?= e($link['icon']) ?>"></i>
                    </div>
                    <div class="list-item-content">
                        <div style="font-weight: 600; margin-bottom: 0.25rem;"><?= e($link['title']) ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);"><a href="<?= e($link['url']) ?>" target="_blank"><?= e($link['url']) ?></a></div>
                    </div>
                    <div style="text-align: right; padding-right: 1rem;">
                        <div style="font-size: 0.8rem; color: var(--text-muted);">Clicks</div>
                        <div style="font-weight: bold; color: var(--primary);"><?= number_format($link['click_count']) ?></div>
                    </div>
                    <div class="list-item-actions">
                        <form action="/dashboard/links/<?= $link['id'] ?>/delete" method="POST" onsubmit="return confirm('Delete this link?');" style="margin: 0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger" style="padding: 0.5rem;" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add Modal (Using native <dialog> element for simplicity) -->
<dialog id="addModal" class="glass-card" style="margin: auto; max-width: 500px; width: 100%; border-color: var(--primary);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3>Add New Link</h3>
        <button class="btn btn-secondary" onclick="document.getElementById('addModal').close()" style="padding: 0.25rem 0.75rem;">&times;</button>
    </div>
    
    <form action="/dashboard/links" method="POST">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required placeholder="e.g. My Latest YouTube Video">
        </div>
        
        <div class="form-group">
            <label class="form-label">URL</label>
            <input type="url" name="url" class="form-control" required placeholder="https://...">
        </div>
        
        <div class="form-group">
            <label class="form-label">FontAwesome Icon Name (Optional)</label>
            <input type="text" name="icon" class="form-control" value="link" placeholder="e.g. youtube, github, globe">
            <small class="text-muted"><a href="https://fontawesome.com/icons" target="_blank">Find icons here</a> (use only the name, e.g. 'twitter')</small>
        </div>
        
        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('addModal').close()">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Link</button>
        </div>
    </form>
</dialog>

<!-- Simple Drag and Drop Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const list = document.getElementById('linkList');
    if (!list) return;

    let draggedItem = null;

    list.addEventListener('dragstart', function(e) {
        if (!e.target.classList.contains('list-item')) return;
        draggedItem = e.target;
        e.dataTransfer.effectAllowed = 'move';
        e.target.style.opacity = '0.5';
    });

    list.addEventListener('dragend', function(e) {
        if (e.target.style) e.target.style.opacity = '1';
        draggedItem = null;
        saveOrder();
    });

    list.addEventListener('dragover', function(e) {
        e.preventDefault();
        const targetItem = e.target.closest('.list-item');
        if (targetItem && targetItem !== draggedItem) {
            const rect = targetItem.getBoundingClientRect();
            const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > 0.5;
            list.insertBefore(draggedItem, next ? targetItem.nextSibling : targetItem);
        }
    });

    // Make items draggable
    document.querySelectorAll('.list-item').forEach(item => {
        item.setAttribute('draggable', 'true');
    });

    function saveOrder() {
        const order = Array.from(list.children).map(item => item.dataset.id);
        
        fetch('/dashboard/links/reorder', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ order: order })
        }).catch(err => console.error('Error saving order:', err));
    }
});
</script>
