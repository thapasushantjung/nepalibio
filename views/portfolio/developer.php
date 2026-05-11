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
        .terminal-header {
            background: #161b22;
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #30363d;
            border-radius: 8px 8px 0 0;
            display: flex;
            gap: 0.5rem;
        }
        .terminal-dot { width: 12px; height: 12px; border-radius: 50%; }
        .dot-red { background: #ff5f56; }
        .dot-yellow { background: #ffbd2e; }
        .dot-green { background: #27c93f; }
        .terminal-body {
            background: #0d1117;
            padding: 2rem;
            border: 1px solid #30363d;
            border-top: none;
            border-radius: 0 0 8px 8px;
            margin-bottom: 2rem;
            text-align: left;
        }
        .prompt { color: var(--accent-color); font-weight: bold; }
    </style>
</head>
<body class="template-developer">

    <div class="portfolio-container">
        
        <div style="width: 100%;">
            <div class="terminal-header">
                <div class="terminal-dot dot-red"></div>
                <div class="terminal-dot dot-yellow"></div>
                <div class="terminal-dot dot-green"></div>
                <div style="margin-left: 1rem; font-size: 0.8rem; opacity: 0.7;">~/<?= e($user['username']) ?>/profile</div>
            </div>
            <div class="terminal-body">
                <div style="display: flex; gap: 1.5rem; align-items: flex-start; margin-bottom: 1.5rem;">
                    <?php if ($portfolio['avatar_url']): ?>
                        <img src="<?= e($portfolio['avatar_url']) ?>" alt="Avatar" style="width: 80px; height: 80px; border-radius: 4px; border: 1px solid #30363d;">
                    <?php endif; ?>
                    <div>
                        <div style="margin-bottom: 0.5rem;"><span class="prompt">$</span> whoami</div>
                        <h1 style="font-size: 1.5rem; margin: 0; color: #58a6ff;"><?= e($portfolio['headline'] ?: $user['full_name']) ?></h1>
                        <?php if ($portfolio['location']): ?>
                            <div style="color: #8b949e; font-size: 0.9rem; margin-top: 0.25rem;">[Location: <?= e($portfolio['location']) ?>]</div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($portfolio['bio']): ?>
                    <div style="margin-bottom: 0.5rem;"><span class="prompt">$</span> cat about.txt</div>
                    <p style="color: #c9d1d9; line-height: 1.6; margin-bottom: 1.5rem;"><?= nl2br(e($portfolio['bio'])) ?></p>
                <?php endif; ?>

                <?php if ($currentUser && $currentUser['id'] !== $user['id']): ?>
                    <div style="margin-bottom: 0.5rem;"><span class="prompt">$</span> ./message --send</div>
                    <a href="<?= e($app->config('app_url')) ?>/dashboard/messages/start?user_id=<?= $user['id'] ?>" style="background: #238636; color: white; border: 1px solid rgba(240,246,252,0.1); padding: 0.4rem 1rem; border-radius: 6px; text-decoration: none; display: inline-block; margin-bottom: 1.5rem;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </a>
                <?php elseif (!$currentUser): ?>
                    <div style="margin-bottom: 0.5rem;"><span class="prompt">$</span> ./message --send</div>
                    <div style="margin-bottom: 1.5rem;">
                        <a href="<?= e($app->config('app_url')) ?>/login?redirect=<?= urlencode('/dashboard/messages/start?user_id=' . $user['id']) ?>" style="background: #238636; color: white; border: 1px solid rgba(240,246,252,0.1); padding: 0.4rem 1rem; border-radius: 6px; text-decoration: none; display: inline-block;">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </a>
                    </div>
                <?php endif; ?>

                <?php if (!empty($socials)): ?>
                    <div style="margin-bottom: 0.5rem;"><span class="prompt">$</span> ls -la ./socials</div>
                    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                        <?php foreach ($socials as $social): ?>
                            <a href="<?= e($social['url']) ?>" target="_blank" style="color: #8b949e; text-decoration: none;">
                                <i class="fab fa-<?= e($social['platform']) ?>"></i> <?= e($social['platform']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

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

        <?php if (!empty($projects)): ?>
            <div class="projects-section">
                <div style="text-align: left; margin-bottom: 1rem;"><span class="prompt">$</span> ls ./projects</div>
                <div class="project-grid">
                    <?php foreach ($projects as $project): ?>
                        <div class="project-card" style="display: flex; flex-direction: row; align-items: center; padding: 1rem; background: #161b22; border: 1px solid #30363d; border-radius: 6px;">
                            <div style="flex: 1;">
                                <h3 style="color: #58a6ff; font-size: 1.1rem; margin-bottom: 0.25rem;"><?= e($project['title']) ?></h3>
                                <p style="color: #8b949e; font-size: 0.9rem; margin-bottom: 0.5rem;"><?= e($project['description']) ?></p>
                                <?php if ($project['tech_stack']): ?>
                                    <div style="font-size: 0.8rem; color: #238636;">[<?= e($project['tech_stack']) ?>]</div>
                                <?php endif; ?>
                            </div>
                            <?php if ($project['project_url']): ?>
                                <a href="<?= e($project['project_url']) ?>" target="_blank" style="color: #c9d1d9; margin-left: 1rem;"><i class="fas fa-external-link-alt"></i></a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($portfolio['esewa_qr_url']) || !empty($portfolio['esewa_id']) || !empty($portfolio['khalti_qr_url']) || !empty($portfolio['khalti_id'])): ?>
            <div class="projects-section" style="margin-top: 2rem;">
                <div style="text-align: left; margin-bottom: 1rem;"><span class="prompt">$</span> ls ./support</div>
                <div class="project-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                    
                    <?php if (!empty($portfolio['esewa_qr_url']) || !empty($portfolio['esewa_id'])): ?>
                        <div class="project-card" style="padding: 1rem; background: #161b22; border: 1px solid #30363d; border-radius: 6px; text-align: center;">
                            <h3 style="color: #6cc54a; font-size: 1.1rem; margin-bottom: 1rem;"><i class="fas fa-wallet"></i> eSewa</h3>
                            <?php if (!empty($portfolio['esewa_qr_url'])): ?>
                                <img src="<?= e($portfolio['esewa_qr_url']) ?>" alt="eSewa QR" style="max-width: 150px; width: 100%; border-radius: 4px; margin-bottom: 1rem;">
                            <?php endif; ?>
                            <?php if (!empty($portfolio['esewa_id'])): ?>
                                <div style="color: #c9d1d9;">[<?= e($portfolio['esewa_id']) ?>]</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($portfolio['khalti_qr_url']) || !empty($portfolio['khalti_id'])): ?>
                        <div class="project-card" style="padding: 1rem; background: #161b22; border: 1px solid #30363d; border-radius: 6px; text-align: center;">
                            <h3 style="color: #a871ff; font-size: 1.1rem; margin-bottom: 1rem;"><i class="fas fa-wallet"></i> Khalti</h3>
                            <?php if (!empty($portfolio['khalti_qr_url'])): ?>
                                <img src="<?= e($portfolio['khalti_qr_url']) ?>" alt="Khalti QR" style="max-width: 150px; width: 100%; border-radius: 4px; margin-bottom: 1rem;">
                            <?php endif; ?>
                            <?php if (!empty($portfolio['khalti_id'])): ?>
                                <div style="color: #c9d1d9;">[<?= e($portfolio['khalti_id']) ?>]</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

    </div>

    <footer class="portfolio-footer">
        <span class="prompt">></span> Powered by <a href="<?= e($app->config('app_url')) ?>" class="watermark" style="color: #58a6ff;">Hamrobio</a><span style="animation: blink 1s step-end infinite;">_</span>
    </footer>

    <style>@keyframes blink { 50% { opacity: 0; } }</style>
    <script>
        function trackClick(linkId) {
            fetch('/api/track/' + linkId, { method: 'POST' }).catch(console.error);
        }
    </script>
</body>
</html>
