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
        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 3rem 2rem;
            width: 100%;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body class="template-creative">

    <div class="portfolio-container">
        
        <div class="glass-panel">
            <?php if ($portfolio['avatar_url']): ?>
                <img src="<?= e($portfolio['avatar_url']) ?>" alt="Avatar" class="avatar" style="border: none; padding: 4px; background: linear-gradient(135deg, var(--accent-color), white);">
            <?php endif; ?>
            
            <h1 class="headline" style="font-size: 2rem; margin-bottom: 0.5rem;"><?= e($portfolio['headline'] ?: $user['full_name']) ?></h1>
            
            <?php if ($portfolio['bio']): ?>
                <p class="bio" style="color: rgba(255,255,255,0.9); margin: 0 auto 1.5rem auto; font-size: 1.1rem; line-height: 1.6; max-width: 80%;"><?= nl2br(e($portfolio['bio'])) ?></p>
            <?php endif; ?>

            <?php if ($currentUser && $currentUser['id'] !== $user['id']): ?>
                <div style="margin-bottom: 1.5rem;">
                    <a href="<?= e($app->config('app_url')) ?>/dashboard/messages/start?user_id=<?= $user['id'] ?>" class="link-btn" style="display: inline-flex; width: auto; padding: 0.6rem 2rem; background: var(--accent-color); color: white; border: none; border-radius: 100px; gap: 0.5rem; align-items: center; text-decoration: none;">
                        <i class="fas fa-paper-plane" style="position: static;"></i> Send Message
                    </a>
                </div>
            <?php elseif (!$currentUser): ?>
                <div style="margin-bottom: 1.5rem;">
                    <a href="<?= e($app->config('app_url')) ?>/login?redirect=<?= urlencode('/dashboard/messages/start?user_id=' . $user['id']) ?>" class="link-btn" style="display: inline-flex; width: auto; padding: 0.6rem 2rem; background: var(--accent-color); color: white; text-decoration: none; border-radius: 100px; gap: 0.5rem; align-items: center;">
                        <i class="fas fa-paper-plane" style="position: static;"></i> Send Message
                    </a>
                </div>
            <?php endif; ?>

            <?php if (!empty($socials)): ?>
                <div class="social-bar" style="margin-bottom: 0;">
                    <?php foreach ($socials as $social): ?>
                        <a href="<?= e($social['url']) ?>" target="_blank" class="social-icon">
                            <i class="fab fa-<?= e($social['platform']) ?>"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($links)): ?>
            <div class="links-section">
                <?php foreach ($links as $link): ?>
                    <a href="<?= e($link['url']) ?>" target="_blank" class="link-btn" style="border-radius: 100px;" onclick="trackClick(<?= $link['id'] ?>)">
                        <i class="fas fa-<?= e($link['icon'] ?: 'link') ?>"></i>
                        <?= e($link['title']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($projects)): ?>
            <div class="projects-section">
                <div class="project-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                    <?php foreach ($projects as $project): ?>
                        <div class="project-card">
                            <?php if ($project['image_url']): ?>
                                <img src="<?= e($project['image_url']) ?>" alt="Project" class="project-image">
                            <?php endif; ?>
                            <div class="project-content">
                                <h3 class="project-title"><?= e($project['title']) ?></h3>
                                <p class="project-desc" style="color: rgba(255,255,255,0.8);"><?= e($project['description']) ?></p>
                                <?php if ($project['project_url']): ?>
                                    <a href="<?= e($project['project_url']) ?>" target="_blank" style="display: inline-block; margin-top: 0.5rem; color: white; border-bottom: 1px solid white; padding-bottom: 2px; text-decoration: none;">View Project</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($portfolio['esewa_qr_url']) || !empty($portfolio['esewa_id']) || !empty($portfolio['khalti_qr_url']) || !empty($portfolio['khalti_id'])): ?>
            <div class="glass-panel" style="margin-top: 2rem;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: white;">Support Me</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                    
                    <?php if (!empty($portfolio['esewa_qr_url']) || !empty($portfolio['esewa_id'])): ?>
                        <div style="background: rgba(108, 197, 74, 0.1); border: 1px solid rgba(108, 197, 74, 0.3); padding: 1.5rem; border-radius: 16px; text-align: center;">
                            <h3 style="color: #6cc54a; margin-bottom: 1rem;"><i class="fas fa-wallet"></i> eSewa</h3>
                            <?php if (!empty($portfolio['esewa_qr_url'])): ?>
                                <img src="<?= e($portfolio['esewa_qr_url']) ?>" alt="eSewa QR" style="max-width: 150px; width: 100%; border-radius: 8px; margin-bottom: 1rem;">
                            <?php endif; ?>
                            <?php if (!empty($portfolio['esewa_id'])): ?>
                                <div style="font-weight: bold; color: white;"><?= e($portfolio['esewa_id']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($portfolio['khalti_qr_url']) || !empty($portfolio['khalti_id'])): ?>
                        <div style="background: rgba(92, 45, 145, 0.1); border: 1px solid rgba(92, 45, 145, 0.3); padding: 1.5rem; border-radius: 16px; text-align: center;">
                            <h3 style="color: #c98eff; margin-bottom: 1rem;"><i class="fas fa-wallet"></i> Khalti</h3>
                            <?php if (!empty($portfolio['khalti_qr_url'])): ?>
                                <img src="<?= e($portfolio['khalti_qr_url']) ?>" alt="Khalti QR" style="max-width: 150px; width: 100%; border-radius: 8px; margin-bottom: 1rem;">
                            <?php endif; ?>
                            <?php if (!empty($portfolio['khalti_id'])): ?>
                                <div style="font-weight: bold; color: white;"><?= e($portfolio['khalti_id']) ?></div>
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
