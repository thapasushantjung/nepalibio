<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-bolt"></i> <?= e($app->config('app_name')) ?>
    </div>
    
    <nav class="sidebar-nav">
        <a href="/dashboard" class="nav-item <?= isActive('/dashboard') && !isActive('/dashboard/') ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Overview
        </a>
        <a href="/dashboard/profile" class="nav-item <?= isActive('/dashboard/profile') ? 'active' : '' ?>">
            <i class="fas fa-user-circle"></i> Profile
        </a>
        <a href="/dashboard/links" class="nav-item <?= isActive('/dashboard/links') ? 'active' : '' ?>">
            <i class="fas fa-link"></i> Links
        </a>
        <a href="/dashboard/projects" class="nav-item <?= isActive('/dashboard/projects') ? 'active' : '' ?>">
            <i class="fas fa-briefcase"></i> Projects
        </a>
        <a href="/dashboard/socials" class="nav-item <?= isActive('/dashboard/socials') ? 'active' : '' ?>">
            <i class="fas fa-hashtag"></i> Socials
        </a>
        <a href="/dashboard/templates" class="nav-item <?= isActive('/dashboard/templates') ? 'active' : '' ?>">
            <i class="fas fa-palette"></i> Templates
        </a>
        <a href="/dashboard/domain" class="nav-item <?= isActive('/dashboard/domain') ? 'active' : '' ?>">
            <i class="fas fa-globe"></i> Domain
        </a>
        <a href="/dashboard/payments" class="nav-item <?= isActive('/dashboard/payments') ? 'active' : '' ?>">
            <i class="fas fa-wallet"></i> Payments
        </a>
        
        <hr style="border-color: var(--glass-border); margin: 1rem 0;">
        
        <a href="/dashboard/messages" class="nav-item <?= isActive('/dashboard/messages') ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Messages
            <?php if ($unreadMessages > 0): ?>
                <span class="nav-badge"><?= $unreadMessages ?></span>
            <?php endif; ?>
        </a>
        <a href="/dashboard/tickets" class="nav-item <?= isActive('/dashboard/tickets') ? 'active' : '' ?>">
            <i class="fas fa-ticket-alt"></i> Tickets
            <?php if ($openTickets > 0): ?>
                <span class="nav-badge" style="background: var(--warning);"><?= $openTickets ?></span>
            <?php endif; ?>
        </a>
        
        <?php if ($currentUser['role'] === 'admin'): ?>
            <hr style="border-color: var(--glass-border); margin: 1rem 0;">
            <a href="/admin/users" class="nav-item <?= isActive('/admin/users') ? 'active' : '' ?>">
                <i class="fas fa-users-cog"></i> Users (Admin)
            </a>
            <a href="/admin/tickets" class="nav-item <?= isActive('/admin/tickets') ? 'active' : '' ?>">
                <i class="fas fa-clipboard-list"></i> All Tickets
            </a>
        <?php endif; ?>
    </nav>
</aside>
