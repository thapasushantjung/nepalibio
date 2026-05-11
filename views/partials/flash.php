<?php if (!empty($flash)): ?>
    <?php foreach ($flash as $type => $message): ?>
        <div class="alert alert-<?= $type === 'success' ? 'success' : 'error' ?>">
            <?php if ($type === 'success'): ?>
                <i class="fas fa-check-circle"></i>
            <?php else: ?>
                <i class="fas fa-exclamation-circle"></i>
            <?php endif; ?>
            <?= e($message) ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php
// Handle Validation Errors globally if set in session
$errors = $app->session()->get('_validation_errors', []);
if (!empty($errors)) {
    echo '<div class="alert alert-error"><ul style="margin-left: 20px;">';
    foreach ($errors as $fieldErrors) {
        foreach ($fieldErrors as $err) {
            echo '<li>' . e($err) . '</li>';
        }
    }
    echo '</ul></div>';
    $app->session()->remove('_validation_errors');
}
?>
