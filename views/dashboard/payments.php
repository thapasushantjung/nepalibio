<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Payment Options</h2>
</div>

<div class="glass-card" style="max-width: 800px;">
    <form action="/dashboard/payments" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            
            <!-- eSewa Section -->
            <div style="background: rgba(108, 197, 74, 0.05); border: 1px solid rgba(108, 197, 74, 0.2); padding: 1.5rem; border-radius: 12px;">
                <h3 style="color: #6cc54a; margin-bottom: 1rem;"><i class="fas fa-wallet"></i> eSewa</h3>
                
                <div class="form-group">
                    <label>eSewa ID (Phone Number)</label>
                    <input type="text" name="esewa_id" class="form-control" placeholder="e.g., 98XXXXXXXX" value="<?= e($portfolio['esewa_id'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>eSewa QR Code</label>
                    <?php if (!empty($portfolio['esewa_qr_url'])): ?>
                        <div style="margin-bottom: 1rem;">
                            <img src="<?= e($portfolio['esewa_qr_url']) ?>" alt="eSewa QR" style="max-width: 150px; border-radius: 8px; border: 1px solid var(--border-color);">
                            <label style="display: block; margin-top: 0.5rem; cursor: pointer;">
                                <input type="checkbox" name="remove_esewa_qr" value="1"> Remove QR Code
                            </label>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="esewa_qr" class="form-control" accept="image/png, image/jpeg, image/webp">
                    <small class="text-muted">Upload a clear image of your eSewa QR code.</small>
                </div>
            </div>

            <!-- Khalti Section -->
            <div style="background: rgba(92, 45, 145, 0.05); border: 1px solid rgba(92, 45, 145, 0.2); padding: 1.5rem; border-radius: 12px;">
                <h3 style="color: #5c2d91; margin-bottom: 1rem;"><i class="fas fa-wallet"></i> Khalti</h3>
                
                <div class="form-group">
                    <label>Khalti ID (Phone Number)</label>
                    <input type="text" name="khalti_id" class="form-control" placeholder="e.g., 98XXXXXXXX" value="<?= e($portfolio['khalti_id'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Khalti QR Code</label>
                    <?php if (!empty($portfolio['khalti_qr_url'])): ?>
                        <div style="margin-bottom: 1rem;">
                            <img src="<?= e($portfolio['khalti_qr_url']) ?>" alt="Khalti QR" style="max-width: 150px; border-radius: 8px; border: 1px solid var(--border-color);">
                            <label style="display: block; margin-top: 0.5rem; cursor: pointer;">
                                <input type="checkbox" name="remove_khalti_qr" value="1"> Remove QR Code
                            </label>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="khalti_qr" class="form-control" accept="image/png, image/jpeg, image/webp">
                    <small class="text-muted">Upload a clear image of your Khalti QR code.</small>
                </div>
            </div>

        </div>

        <div style="margin-top: 2rem; text-align: right;">
            <button type="submit" class="btn btn-primary">Save Payment Options</button>
        </div>
    </form>
</div>
