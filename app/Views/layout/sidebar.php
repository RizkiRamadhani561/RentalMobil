<?php
$segment = service('uri')->getSegment(1);
?>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="bi bi-car-front-fill logo-icon"></i>
        <h3>Rental Car</h3>
    </div>

    <div class="sidebar-menu">
        <p class="menu-label">Menu</p>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="<?= base_url('/') ?>" class="nav-link <?= ($segment == '') ? 'active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('customers') ?>" class="nav-link <?= ($segment == 'customers') ? 'active' : ''; ?>">
                    <i class="bi bi-people"></i>
                    <span>Customers</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('cars') ?>" class="nav-link <?= ($segment == 'cars') ? 'active' : ''; ?>">
                    <i class="bi bi-car-front"></i>
                    <span>Cars</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('drivers') ?>" class="nav-link <?= ($segment == 'drivers') ? 'active' : ''; ?>">
                    <i class="bi bi-person-badge"></i>
                    <span>Drivers</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('rentals') ?>" class="nav-link <?= ($segment == 'rentals') ? 'active' : ''; ?>">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Rental</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?= base_url('payments') ?>" class="nav-link <?= ($segment == 'payments') ? 'active' : ''; ?>">
                    <i class="bi bi-credit-card"></i>
                    <span>Payments</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
