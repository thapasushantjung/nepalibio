<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h2><i class="fas fa-briefcase"></i> Manage Projects</h2>
        <p class="text-muted">Showcase your portfolio pieces, open source work, or products.</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').showModal()">
        <i class="fas fa-plus"></i> Add Project
    </button>
</div>

<div class="glass-card">
    <?php if (empty($projects)): ?>
        <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
            <i class="fas fa-laptop-code" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>No projects added yet.</p>
        </div>
    <?php else: ?>
        <div class="stats-grid">
            <?php foreach ($projects as $project): ?>
                <div class="list-item" style="flex-direction: column; align-items: flex-start; padding: 0; overflow: hidden;">
                    <?php if ($project['image_url']): ?>
                        <div style="width: 100%; height: 140px; background: url('<?= e($project['image_url']) ?>') center/cover;"></div>
                    <?php else: ?>
                        <div style="width: 100%; height: 140px; background: rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-image text-muted" style="font-size: 2rem;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div style="padding: 1rem; width: 100%;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                            <h4 style="margin: 0;"><?= e($project['title']) ?></h4>
                            <form action="/dashboard/projects/<?= $project['id'] ?>/delete" method="POST" onsubmit="return confirm('Delete project?');" style="margin: 0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.75rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= e($project['description']) ?>
                        </p>
                        
                        <?php if ($project['tech_stack']): ?>
                            <div style="font-size: 0.75rem; color: var(--secondary); margin-bottom: 0.75rem;">
                                <?= e($project['tech_stack']) ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($project['project_url']): ?>
                            <a href="<?= e($project['project_url']) ?>" target="_blank" style="font-size: 0.85rem; font-weight: 600;">View Project &rarr;</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Add Modal -->
<dialog id="addModal" class="glass-card" style="margin: auto; max-width: 600px; width: 100%; border-color: var(--primary);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3>Add New Project</h3>
        <button class="btn btn-secondary" onclick="document.getElementById('addModal').close()" style="padding: 0.25rem 0.75rem;">&times;</button>
    </div>
    
    <form action="/dashboard/projects" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label class="form-label">Project Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="stats-grid" style="gap: 1rem; margin-bottom: 1rem;">
            <div class="form-group">
                <label class="form-label">External URL</label>
                <input type="url" name="project_url" class="form-control" placeholder="https://...">
            </div>
            
            <div class="form-group">
                <label class="form-label">Tech Stack</label>
                <input type="text" name="tech_stack" class="form-control" placeholder="e.g. PHP, MySQL, React">
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Project Thumbnail Image</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>
        
        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('addModal').close()">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Project</button>
        </div>
    </form>
</dialog>
