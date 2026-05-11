<h2><i class="fas fa-palette"></i> Choose Template</h2>
<p class="text-muted" style="margin-bottom: 2rem;">Select the design that best fits your brand.</p>

<form action="/dashboard/templates" method="POST">
    <?= csrf_field() ?>
    
    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
        <?php foreach ($templates as $tpl): ?>
            <?php $isActive = $portfolio['template'] === $tpl['id']; ?>
            
            <label class="glass-card" style="cursor: pointer; position: relative; border: 2px solid <?= $isActive ? 'var(--primary)' : 'var(--glass-border)' ?>; transition: all 0.2s;">
                
                <input type="radio" name="template" value="<?= $tpl['id'] ?>" <?= $isActive ? 'checked' : '' ?> style="position: absolute; opacity: 0; pointer-events: none;">
                
                <?php if ($isActive): ?>
                    <div style="position: absolute; top: 1rem; right: 1rem; background: var(--primary); color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-check"></i>
                    </div>
                <?php endif; ?>
                
                <div style="font-size: 3rem; margin-bottom: 1rem; text-align: center;">
                    <?= $tpl['icon'] ?>
                </div>
                
                <h3 style="text-align: center; color: <?= $tpl['color'] ?>; margin-bottom: 0.5rem;"><?= e($tpl['name']) ?></h3>
                <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem;"><?= e($tpl['description']) ?></p>
                
                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="/u/<?= e($currentUser['username']) ?>?preview=<?= $tpl['id'] ?>" target="_blank" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.4rem 0.8rem;" onclick="event.stopPropagation();">
                        Preview
                    </a>
                </div>
            </label>
        <?php endforeach; ?>
    </div>

    <div style="margin-top: 2rem; text-align: center;">
        <button type="submit" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 3rem;">
            Apply Selected Template
        </button>
    </div>
</form>

<script>
// Simple visual feedback when clicking radio labels
document.querySelectorAll('input[name="template"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('label.glass-card').forEach(label => {
            label.style.borderColor = 'var(--glass-border)';
            const check = label.querySelector('.fa-check');
            if (check) check.parentElement.remove();
        });
        
        if (this.checked) {
            this.parentElement.style.borderColor = 'var(--primary)';
        }
    });
});
</script>
