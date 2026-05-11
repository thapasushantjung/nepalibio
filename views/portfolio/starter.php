<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($portfolio['headline'] ?: $user['full_name']) ?></title>
    <link rel="stylesheet" href="/assets/css/portfolio.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --accent-color: <?= e($portfolio['accent_color']) ?>; }
    </style>
</head>
<body class="template-starter">

    <div class="portfolio-container">
        <!-- Header -->
        <header style="margin-bottom: 2rem;">
            <?php if ($portfolio['avatar_url']): ?>
                <img src="<?= e($portfolio['avatar_url']) ?>" alt="Avatar" class="avatar">
            <?php else: ?>
                <div class="avatar-placeholder"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
            <?php endif; ?>
            
            <h1 class="headline"><?= e($portfolio['headline'] ?: $user['full_name']) ?></h1>
            <?php if ($portfolio['location']): ?>
                <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">
                    <i class="fas fa-map-marker-alt"></i> <?= e($portfolio['location']) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($portfolio['bio']): ?>
                <p class="bio"><?= nl2br(e($portfolio['bio'])) ?></p>
            <?php endif; ?>

            <?php if ($currentUser && $currentUser['id'] !== $user['id']): ?>
                <div style="margin-top: 1.5rem;">
                    <a href="<?= e($app->config('app_url')) ?>/dashboard/messages/start?user_id=<?= $user['id'] ?>" class="link-btn" style="display: inline-flex; width: auto; padding: 0.8rem 2rem; background: var(--accent-color); color: white; border: none; gap: 0.5rem; text-decoration: none; align-items: center;">
                        <i class="fas fa-paper-plane" style="position: static;"></i> Send Message
                    </a>
                </div>
            <?php elseif (!$currentUser): ?>
                <div style="margin-top: 1.5rem;">
                    <a href="<?= e($app->config('app_url')) ?>/login?redirect=<?= urlencode('/dashboard/messages/start?user_id=' . $user['id']) ?>" class="link-btn" style="display: inline-flex; align-items: center; justify-content: center; width: auto; padding: 0.8rem 2rem; background: var(--accent-color); color: white; text-decoration: none; gap: 0.5rem;">
                        <i class="fas fa-paper-plane" style="position: static;"></i> Send Message
                    </a>
                </div>
            <?php endif; ?>
        </header>

        <!-- Social Links -->
        <?php if (!empty($socials)): ?>
            <div class="social-bar">
                <?php foreach ($socials as $social): ?>
                    <a href="<?= e($social['url']) ?>" target="_blank" class="social-icon" title="<?= e($social['platform']) ?>">
                        <i class="fab fa-<?= e($social['platform']) ?>"></i>
                    </a>
                <?php endforeach; ?>
                <?php if ($portfolio['contact_email']): ?>
                    <a href="mailto:<?= e($portfolio['contact_email']) ?>" class="social-icon" title="Email"><i class="fas fa-envelope"></i></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Links -->
        <?php if (!empty($links)): ?>
            <div class="links-section">
                <?php foreach ($links as $link): ?>
                    <a href="<?= e($link['url']) ?>" target="_blank" class="link-btn" onclick="trackClick(<?= $link['id'] ?>)">
                        <i class="fas fa-<?= e($link['icon'] ?: 'link') ?>"></i>
                        <?= e($link['title']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Projects -->
        <?php if (!empty($projects)): ?>
            <div class="projects-section">
                <h2 class="section-title">Projects</h2>
                <div class="project-grid">
                    <?php foreach ($projects as $project): ?>
                        <div class="project-card">
                            <?php if ($project['image_url']): ?>
                                <img src="<?= e($project['image_url']) ?>" alt="Project" class="project-image">
                            <?php endif; ?>
                            <div class="project-content">
                                <h3 class="project-title"><?= e($project['title']) ?></h3>
                                <p class="project-desc"><?= e($project['description']) ?></p>
                                <?php if ($project['tech_stack']): ?>
                                    <div class="tech-stack"><?= e($project['tech_stack']) ?></div>
                                <?php endif; ?>
                                <?php if ($project['project_url']): ?>
                                    <a href="<?= e($project['project_url']) ?>" target="_blank" style="display: block; margin-top: 1rem; color: var(--accent-color); font-weight: bold; text-decoration: none;">View Project &rarr;</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Support Me / Payments -->
        <?php if (!empty($portfolio['esewa_qr_url']) || !empty($portfolio['esewa_id']) || !empty($portfolio['khalti_qr_url']) || !empty($portfolio['khalti_id'])): ?>
            <div class="payments-section" style="margin-top: 3rem;">
                <h2 class="section-title">Support Me</h2>
                <div class="payments-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                    
                    <?php if (!empty($portfolio['esewa_qr_url']) || !empty($portfolio['esewa_id'])): ?>
                        <div class="payment-card" style="background: rgba(108, 197, 74, 0.1); border: 1px solid rgba(108, 197, 74, 0.3); padding: 1.5rem; border-radius: 12px; text-align: center;">
                            <h3 style="color: #6cc54a; margin-bottom: 1rem;"><i class="fas fa-wallet"></i> eSewa</h3>
                            <?php if (!empty($portfolio['esewa_qr_url'])): ?>
                                <img src="<?= e($portfolio['esewa_qr_url']) ?>" alt="eSewa QR" style="max-width: 150px; width: 100%; border-radius: 8px; margin-bottom: 1rem;">
                            <?php endif; ?>
                            <?php if (!empty($portfolio['esewa_id'])): ?>
                                <div style="font-weight: bold; color: var(--text-color);"><?= e($portfolio['esewa_id']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($portfolio['khalti_qr_url']) || !empty($portfolio['khalti_id'])): ?>
                        <div class="payment-card" style="background: rgba(92, 45, 145, 0.1); border: 1px solid rgba(92, 45, 145, 0.3); padding: 1.5rem; border-radius: 12px; text-align: center;">
                            <h3 style="color: #5c2d91; margin-bottom: 1rem;"><i class="fas fa-wallet"></i> Khalti</h3>
                            <?php if (!empty($portfolio['khalti_qr_url'])): ?>
                                <img src="<?= e($portfolio['khalti_qr_url']) ?>" alt="Khalti QR" style="max-width: 150px; width: 100%; border-radius: 8px; margin-bottom: 1rem;">
                            <?php endif; ?>
                            <?php if (!empty($portfolio['khalti_id'])): ?>
                                <div style="font-weight: bold; color: var(--text-color);"><?= e($portfolio['khalti_id']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

    </div>

    <footer class="portfolio-footer">
        Powered by <a href="<?= e($app->config('app_url')) ?>" class="watermark">Hamrobio</a>
    </footer>

    <script>
        function trackClick(linkId) {
            fetch('/api/track/' + linkId, { method: 'POST' }).catch(console.error);
        }
    </script>
</body>
</html>
