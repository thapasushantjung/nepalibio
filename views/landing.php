<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($app->config('app_name')) ?> — Create your stunning portfolio in minutes</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            background: radial-gradient(circle at top, #1e1b4b, #0f172a);
        }
        .hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(to right, #6C63FF, #00D4AA);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            font-size: 1.25rem;
            color: var(--text-muted);
            max-width: 600px;
            margin-bottom: 2.5rem;
        }
        .cta-buttons {
            display: flex;
            gap: 1rem;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 4rem auto;
            padding: 0 2rem;
        }
        .feature-card {
            padding: 2rem;
            text-align: left;
            border-radius: var(--radius-lg);
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
        }
        .feature-card i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    
    <nav style="position: absolute; top: 0; left: 0; right: 0; padding: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div style="font-size: 1.5rem; font-weight: 700; color: white;">
            <i class="fas fa-bolt" style="color: var(--primary);"></i> <?= e($app->config('app_name')) ?>
        </div>
        <div>
            <?php if ($currentUser): ?>
                <a href="/dashboard" class="btn btn-primary">Go to Dashboard</a>
            <?php else: ?>
                <a href="/login" class="btn btn-secondary">Login</a>
                <a href="/register" class="btn btn-primary">Sign Up Free</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="hero">
        <h1>Your digital identity, simplified.</h1>
        <p>One link to rule them all. Share your projects, links, and contact details with beautifully designed portfolio templates made for creators in Nepal.</p>
        
        <div class="cta-buttons">
            <a href="/register" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">Claim Your Link Today</a>
            <a href="/u/ramesh" target="_blank" class="btn btn-secondary" style="font-size: 1.1rem; padding: 1rem 2rem;">View Demo Profile</a>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-paint-brush"></i>
                <h3>Beautiful Templates</h3>
                <p class="text-muted">Choose from multiple professionally designed themes. Customize colors and make it yours.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-globe"></i>
                <h3>Custom Domains</h3>
                <p class="text-muted">Already own a .com.np domain? Easily map it to your portfolio for a completely white-label experience.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Dispute Resolution</h3>
                <p class="text-muted">Built-in ticket system to resolve payment disputes with other users, ensuring a safe platform for creators.</p>
            </div>
        </div>
    </div>

</body>
</html>
