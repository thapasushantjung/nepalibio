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
        .template-minimal {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4rem 2rem;
        }
        .minimal-wrapper {
            max-width: 600px;
            width: 100%;
            text-align: left;
        }
        .headline { font-size: 2.5rem; letter-spacing: -1px; margin-bottom: 1.5rem; }
        .bio { font-size: 1.2rem; line-height: 1.8; color: #444; margin-bottom: 3rem; }
        .section-title { font-size: 0.9rem; letter-spacing: 2px; color: #888; border-bottom: 1px solid #eee; padding-bottom: 0.5rem; margin-bottom: 1.5rem; }
        .minimal-link {
            display: block;
            font-size: 1.1rem;
            color: #111;
            text-decoration: none;
            padding: 0.75rem 0;
            border-bottom: 1px solid #eee;
            transition: color 0.2s;
        }
        .minimal-link:hover { color: var(--accent-color); }
        .minimal-link i { margin-right: 1rem; color: #888; width: 20px; text-align: center; }
    </style>
</head>
<body class="template-minimal">

    <div class="minimal-wrapper">
        <header>
            <h1 class="headline"><?= e($portfolio['headline'] ?: $user['full_name']) ?></h1>
            <?php if ($portfolio['bio']): ?>
                <p class="bio"><?= nl2br(e($portfolio['bio'])) ?></p>
            <?php endif; ?>

            <?php if ($currentUser && $currentUser['id'] !== $user['id']): ?>
                <div style="margin-bottom: 3rem;">
                    <a href="<?= e($app->config('app_url')) ?>/dashboard/messages/start?user_id=<?= $user['id'] ?>" style="background: none; color: #111; border: 1px solid #111; padding: 0.5rem 1.5rem; text-decoration: none; font-size: 1rem; display: inline-block;">
                        Message
                    </a>
                </div>
            <?php elseif (!$currentUser): ?>
                <div style="margin-bottom: 3rem;">
                    <a href="<?= e($app->config('app_url')) ?>/login?redirect=<?= urlencode('/dashboard/messages/start?user_id=' . $user['id']) ?>" style="background: none; color: #111; border: 1px solid #111; padding: 0.5rem 1.5rem; text-decoration: none; font-size: 1rem; display: inline-block;">
                        Message
                    </a>
                </div>
            <?php endif; ?>
        </header>

        <?php if (!empty($socials)): ?>
            <div style="display: flex; gap: 1.5rem; margin-bottom: 3rem;">
                <?php foreach ($socials as $social): ?>
                    <a href="<?= e($social['url']) ?>" target="_blank" style="color: #111; font-size: 1.2rem;" title="<?= e($social['platform']) ?>">
                        <i class="fab fa-<?= e($social['platform']) ?>"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($links)): ?>
            <div style="margin-bottom: 3rem;">
                <h2 class="section-title">LINKS</h2>
                <?php foreach ($links as $link): ?>
                    <a href="<?= e($link['url']) ?>" target="_blank" class="minimal-link" onclick="trackClick(<?= $link['id'] ?>)">
                        <i class="fas fa-<?= e($link['icon'] ?: 'arrow-right') ?>"></i>
                        <?= e($link['title']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($projects)): ?>
            <div>
                <h2 class="section-title">WORK</h2>
                <?php foreach ($projects as $project): ?>
                    <div style="margin-bottom: 2rem;">
                        <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem;">
                            <?php if ($project['project_url']): ?>
                                <a href="<?= e($project['project_url']) ?>" target="_blank" style="color: #111; text-decoration: none; border-bottom: 1px solid #111;">
                                    <?= e($project['title']) ?>
                                </a>
                            <?php else: ?>
                                <?= e($project['title']) ?>
                            <?php endif; ?>
                        </h3>
                        <p style="color: #666; line-height: 1.6; font-size: 0.95rem;"><?= e($project['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($portfolio['esewa_qr_url']) || !empty($portfolio['esewa_id']) || !empty($portfolio['khalti_qr_url']) || !empty($portfolio['khalti_id'])): ?>
            <div style="margin-bottom: 2rem;">
                <h2 class="section-title">SUPPORT</h2>
                <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                    
                    <?php if (!empty($portfolio['esewa_qr_url']) || !empty($portfolio['esewa_id'])): ?>
                        <div style="text-align: center;">
                            <div style="color: #6cc54a; margin-bottom: 0.5rem; font-size: 0.9rem; letter-spacing: 1px;">ESEWA</div>
                            <?php if (!empty($portfolio['esewa_qr_url'])): ?>
                                <img src="<?= e($portfolio['esewa_qr_url']) ?>" alt="eSewa QR" style="max-width: 120px; border: 1px solid #eee; margin-bottom: 0.5rem;">
                            <?php endif; ?>
                            <?php if (!empty($portfolio['esewa_id'])): ?>
                                <div style="font-family: monospace; color: #444;"><?= e($portfolio['esewa_id']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($portfolio['khalti_qr_url']) || !empty($portfolio['khalti_id'])): ?>
                        <div style="text-align: center;">
                            <div style="color: #5c2d91; margin-bottom: 0.5rem; font-size: 0.9rem; letter-spacing: 1px;">KHALTI</div>
                            <?php if (!empty($portfolio['khalti_qr_url'])): ?>
                                <img src="<?= e($portfolio['khalti_qr_url']) ?>" alt="Khalti QR" style="max-width: 120px; border: 1px solid #eee; margin-bottom: 0.5rem;">
                            <?php endif; ?>
                            <?php if (!empty($portfolio['khalti_id'])): ?>
                                <div style="font-family: monospace; color: #444;"><?= e($portfolio['khalti_id']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

        <footer style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid #eee; text-align: center; font-size: 0.8rem; color: #888;">
            &copy; <?= date('Y') ?> &middot; Created with <a href="<?= e($app->config('app_url')) ?>" style="color: #888; text-decoration: none;">Hamrobio</a>
        </footer>
    </div>

    <script>
        function trackClick(linkId) {
            fetch('/api/track/' + linkId, { method: 'POST' }).catch(console.error);
        }
    </script>
</body>
</html>
