<div style="margin-bottom: 2rem;">
    <a href="/dashboard/tickets" style="color: var(--text-muted); text-decoration: none;">&larr; Back to Tickets</a>
    <h2 style="margin-top: 1rem;"><i class="fas fa-plus-circle"></i> Open New Ticket</h2>
</div>

<div class="glass-card">
    <div class="alert alert-success" style="background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.2); color: #fbbf24;">
        <h4 style="margin-bottom: 0.5rem;"><i class="fas fa-info-circle"></i> Opening a Payment Dispute?</h4>
        <p style="font-size: 0.9rem;">
            If you are reporting a payment issue with a creator, please select their username below and attach proof of work/payment (e.g., eSewa receipt screenshot).
            <strong>Disputes not resolved within 7 days will be automatically escalated to administration.</strong>
        </p>
    </div>

    <form action="/dashboard/tickets" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control" required placeholder="Brief summary of the issue">
        </div>
        
        <div class="stats-grid" style="gap: 1rem; margin-bottom: 1rem;">
            <div class="form-group" style="position: relative;">
                <label class="form-label">Dispute Against (Optional)</label>
                <input type="text" id="user_search_input" class="form-control" placeholder="Search by username or name..." autocomplete="off">
                <input type="hidden" name="against_id" id="against_id_input">
                
                <div id="user_search_dropdown" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: var(--bg-card); border: 1px solid var(--glass-border); border-radius: 6px; max-height: 200px; overflow-y: auto; z-index: 10; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div class="user-option" data-id="" style="padding: 0.75rem 1rem; cursor: pointer; border-bottom: 1px solid var(--glass-border);">
                        -- General Support (No Specific User) --
                    </div>
                    <?php foreach ($users as $u): ?>
                        <div class="user-option" data-id="<?= $u['id'] ?>" data-search="<?= strtolower(e($u['username'] . ' ' . $u['full_name'])) ?>" style="padding: 0.75rem 1rem; cursor: pointer; border-bottom: 1px solid var(--glass-border);">
                            <strong>@<?= e($u['username']) ?></strong> <span style="color: var(--text-muted); font-size: 0.9rem;">(<?= e($u['full_name']) ?>)</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <small class="text-muted" id="selected_user_text">Select a user if this is a payment/contract dispute.</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Amount Disputed (NPR - Optional)</label>
                <input type="number" name="amount_disputed" step="0.01" min="0" class="form-control" placeholder="0.00">
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Description & Details</label>
            <textarea name="description" class="form-control" rows="6" required placeholder="Please provide all relevant details here..."></textarea>
        </div>
        
        <div class="form-group" style="margin-bottom: 2rem;">
            <label class="form-label">Attach Proof (Screenshot/Receipt)</label>
            <input type="file" name="attachment" class="form-control" accept="image/jpeg,image/png,image/webp,application/pdf">
            <small class="text-muted">Max 10MB. Formats: JPG, PNG, PDF.</small>
        </div>
        
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i> Submit Ticket
        </button>
    </form>
</div>

<style>
.user-option:hover {
    background: rgba(var(--primary-rgb, 59, 130, 246), 0.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('user_search_input');
    const dropdown = document.getElementById('user_search_dropdown');
    const hiddenInput = document.getElementById('against_id_input');
    const options = document.querySelectorAll('.user-option');
    const helperText = document.getElementById('selected_user_text');

    // Show dropdown on focus
    searchInput.addEventListener('focus', () => {
        dropdown.style.display = 'block';
    });

    // Hide dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    // Filter options on input
    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();
        dropdown.style.display = 'block';
        
        options.forEach(opt => {
            if (!opt.dataset.id) {
                // Always show the general support option if search is empty
                opt.style.display = term ? 'none' : 'block';
                return;
            }
            
            if (opt.dataset.search.includes(term)) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
    });

    // Handle option selection
    options.forEach(opt => {
        opt.addEventListener('click', () => {
            const id = opt.dataset.id;
            
            if (!id) {
                searchInput.value = '';
                hiddenInput.value = '';
                helperText.innerHTML = 'Select a user if this is a payment/contract dispute.';
            } else {
                const username = opt.querySelector('strong').innerText;
                searchInput.value = username;
                hiddenInput.value = id;
                helperText.innerHTML = 'Selected: <span style="color: var(--primary); font-weight: bold;">' + username + '</span>. Click input to change.';
            }
            
            dropdown.style.display = 'none';
        });
    });
});
</script>
