<?php
$segment = service('uri')->getSegment(1);
?>
<style>
    .sidebar {
        background: #343a40;
        color: white;
        height: 100vh;
        width: 250px;
        position: fixed;
        left: 0;
        top: 0;
        padding: 20px;
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        z-index: 1001;
    }
    .sidebar-header {
        margin-bottom: 20px;
    }
    .sidebar-header h3 {
        margin: 0;
        font-size: 18px;
        color: white;
    }
    .sidebar-header .logo-icon {
        font-size: 24px;
        margin-right: 10px;
        color: white;
    }
    .sidebar-header .mt-2 {
        color: rgba(255,255,255,0.55);
    }
    .menu-label {
        font-weight: bold;
        color: rgba(255,255,255,0.7);
        margin-bottom: 10px;
        text-transform: uppercase;
        font-size: 0.8rem;
    }
    .nav-link {
        color: rgba(255,255,255,0.8);
        padding: 10px;
        border-radius: 5px;
        transition: background 0.3s;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .nav-link:hover, .nav-link.active {
        background: rgba(255,255,255,0.1);
        color: white;
    }
    .nav-link i {
        margin-right: 10px;
    }
    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            position: relative;
        }
    }
</style>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="bi bi-car-front-fill logo-icon"></i>
        <h3>RentCar Admin</h3>
        <div class="mt-2" style="color: rgba(255,255,255,0.55); font-size: 12px">CI4-style partials</div>
    </div>

<div class="sidebar-menu">
    <p class="menu-label">Main Menu</p>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="<?= base_url('/') ?>" class="nav-link active" data-page="dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('customers') ?>" class="nav-link" data-page="customers">
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('cars') ?>" class="nav-link" data-page="cars">
                <i class="bi bi-car-front"></i>
                <span>Cars</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('drivers') ?>" class="nav-link" data-page="drivers">
                <i class="bi bi-person-badge"></i>
                <span>Drivers</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('rentals') ?>" class="nav-link" data-page="rentals">
                <i class="bi bi-clipboard-check"></i>
                <span>Rental</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('payments') ?>" class="nav-link" data-page="payments">
                <i class="bi bi-credit-card"></i>
                <span>Payments</span>
            </a>
        </li>
    </ul>

    <!-- navbar bawah -->
    <p class="menu-label mt-4">Settings</p>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="#" class="nav-link" data-page="settings">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link" data-page="reports">
                <i class="bi bi-bar-chart"></i>
                <span>Reports</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link" data-page="logout">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>
</nav>
