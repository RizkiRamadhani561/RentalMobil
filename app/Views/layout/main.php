<?= $this->include('layout/header'); ?>

<!-- SIDEBAR -->
<?= $this->include('layout/sidebar'); ?>

<!-- Sidebar Overlay for mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- MAIN CONTENT -->
<div class="main-content" id="mainContent">
    <!-- TOP NAVBAR -->
    <nav class="top-navbar">
        <!-- Toggle Button -->
        <button class="toggle-btn" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <!-- Search Box -->
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search...">
        </div>

        <!-- User Info -->
        <div class="user-info">
            <!-- User Avatar -->
            <div class="user-avatar">
                <?= substr($username ?? 'Admin', 0, 1) ?>
            </div>
        </div>
    </nav>

    <!-- CONTENT AREA -->
    <div class="content-area">
        <!-- Page Header -->
        <div class="page-header">
            <h1><?= $title ?? 'Dashboard'; ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title ?? 'Dashboard'; ?></li>
                </ol>
            </nav>
        </div>

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?= session()->getFlashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?= session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Main Content -->
        <?= $this->renderSection('content'); ?>
    </div>

    <!-- FOOTER -->
    <?= $this->include('layout/footer'); ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Sidebar Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        // Toggle sidebar
        toggleBtn?.addEventListener('click', () => {
            if (window.innerWidth <= 991.98) {
                // Mobile: show/hide overlay
                sidebar?.classList.toggle('active');
                sidebarOverlay?.classList.toggle('active');
            } else {
                // Desktop: collapse/expand
                sidebar?.classList.toggle('collapsed');
                mainContent?.classList.toggle('expanded');
            }
        });

        // Close sidebar on overlay click (mobile)
        sidebarOverlay?.addEventListener('click', () => {
            sidebar?.classList.remove('active');
            sidebarOverlay?.classList.remove('active');
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth > 991.98) {
                sidebar?.classList.remove('active');
                sidebarOverlay?.classList.remove('active');
            }
        });

        // Highlight active menu item
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // User avatar demo
        document.querySelector('.user-avatar')?.addEventListener('click', function() {
            alert('User menu (demo)');
        });
    });
</script>
