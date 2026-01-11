<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Rental Car') ?></title>

    <!-- Tailwind (required) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <style>
        :root {
          --primary-blue: #1a56db;
          --dark-blue: #1e3a5f;
          --light-blue: #3b82f6;
          --black: #111827;
          --dark-gray: #1f2937;
          --white: #ffffff;
          --light-gray: #f3f4f6;
          --sidebar-width: 260px;

          --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
          --shadow-md: 0 4px 15px rgba(0,0,0,0.06);
          --shadow-lg: 0 10px 30px rgba(0,0,0,0.10);
        }

        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Poppins', sans-serif;
        }

        body {
          background-color: var(--light-gray);
          min-height: 100vh;
          overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
          position: fixed;
          top: 0;
          left: 0;
          width: var(--sidebar-width);
          height: 100vh;
          background: linear-gradient(180deg, var(--black) 0%, var(--dark-blue) 100%);
          z-index: 1000;
          transition: all 0.3s ease;
          overflow-y: auto;
        }

        .sidebar.collapsed {
          left: calc(-1 * var(--sidebar-width));
        }

        .sidebar-header {
          padding: 20px;
          text-align: center;
          border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h3 {
          color: var(--white);
          font-weight: 700;
          font-size: 1.4rem;
          margin: 0;
        }

        .sidebar-header .logo-icon {
          font-size: 2.5rem;
          color: var(--light-blue);
          margin-bottom: 10px;
          display: inline-block;
        }

        .sidebar-menu {
          padding: 20px 0;
        }

        .menu-label {
          color: rgba(255,255,255,0.5);
          font-size: 0.75rem;
          text-transform: uppercase;
          padding: 10px 20px;
          letter-spacing: 1px;
          margin: 0;
        }

        .nav-item {
          margin: 5px 15px;
        }

        .nav-link {
          color: rgba(255,255,255,0.7);
          padding: 12px 15px;
          border-radius: 10px;
          display: flex;
          align-items: center;
          gap: 12px;
          transition: all 0.3s ease;
          text-decoration: none;
        }

        .nav-link:hover,
        .nav-link.active {
          background: var(--primary-blue);
          color: var(--white);
          transform: translateX(5px);
        }

        .nav-link i {
          font-size: 1.2rem;
          width: 24px;
          text-align: center;
        }

        /* Main Content */
        .main-content {
          margin-left: var(--sidebar-width);
          transition: all 0.3s ease;
          min-height: 100vh;
          display: flex;
          flex-direction: column;
        }

        .main-content.expanded {
          margin-left: 0;
        }

        /* Top Navbar */
        .top-navbar {
          background: rgba(255,255,255,0.86);
          backdrop-filter: blur(10px);
          -webkit-backdrop-filter: blur(10px);
          padding: 15px 30px;
          display: flex;
          justify-content: space-between;
          align-items: center;
          box-shadow: var(--shadow-sm);
          border-bottom: 1px solid rgba(17,24,39,0.06);
          position: sticky;
          top: 0;
          z-index: 999;
          gap: 16px;
        }

        .toggle-btn {
          background: var(--primary-blue);
          border: none;
          color: var(--white);
          width: 40px;
          height: 40px;
          border-radius: 10px;
          cursor: pointer;
          transition: all 0.2s ease;
          box-shadow: var(--shadow-sm);
        }

        .toggle-btn:hover {
          background: var(--dark-blue);
          transform: translateY(-1px);
        }

        .search-box {
          position: relative;
          flex: 1;
          max-width: 520px;
          margin: 0 10px;
        }

        .search-box input {
          width: 100%;
          padding: 10px 20px 10px 45px;
          border: 1px solid rgba(17,24,39,0.10);
          background: rgba(243,244,246,0.7);
          border-radius: 999px;
          outline: none;
          transition: all 0.2s ease;
        }

        .search-box input:focus {
          border-color: rgba(26,86,219,0.45);
          box-shadow: 0 0 0 4px rgba(26,86,219,0.12);
          background: rgba(255,255,255,0.95);
        }

        .search-box i {
          position: absolute;
          left: 18px;
          top: 50%;
          transform: translateY(-50%);
          color: #9ca3af;
        }

        .user-info {
          display: flex;
          align-items: center;
          gap: 12px;
        }

        .notification-btn {
          position: relative;
          background: rgba(243,244,246,0.9);
          border: 1px solid rgba(17,24,39,0.08);
          width: 40px;
          height: 40px;
          border-radius: 999px;
          cursor: pointer;
          transition: all 0.2s ease;
        }

        .notification-btn:hover {
          background: var(--primary-blue);
          color: var(--white);
          border-color: rgba(26,86,219,0.5);
        }

        .notification-badge {
          position: absolute;
          top: -5px;
          right: -5px;
          background: #ef4444;
          color: white;
          font-size: 0.7rem;
          width: 18px;
          height: 18px;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          border: 2px solid rgba(255,255,255,0.85);
        }

        .user-avatar {
          width: 45px;
          height: 45px;
          border-radius: 999px;
          background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
          display: flex;
          align-items: center;
          justify-content: center;
          color: white;
          font-weight: 600;
          cursor: pointer;
          box-shadow: var(--shadow-sm);
        }

        /* Content Area */
        .content-area {
          padding: 30px;
          flex: 1;
        }

        .page-header {
          margin-bottom: 30px;
        }

        .page-header h1 {
          color: var(--black);
          font-weight: 700;
          font-size: 1.8rem;
          margin-bottom: 6px;
        }

        .breadcrumb {
          background: transparent;
          padding: 0;
          margin: 0;
        }

        .breadcrumb-item a {
          color: var(--primary-blue);
          text-decoration: none;
        }

        /* Stats Cards */
        .stats-card {
          background: var(--white);
          border-radius: 16px;
          padding: 25px;
          box-shadow: var(--shadow-md);
          transition: all 0.25s ease;
          border: 1px solid rgba(17,24,39,0.06);
        }

        .stats-card:hover {
          transform: translateY(-5px);
          box-shadow: var(--shadow-lg);
        }

        .stats-card.blue {
          background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
          color: var(--white);
          border: none;
        }

        .stats-card.dark {
          background: linear-gradient(135deg, var(--black), var(--dark-gray));
          color: var(--white);
          border: none;
        }

        .stats-card.gradient-blue {
          background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue));
          color: var(--white);
          border: none;
        }

        .stats-icon {
          width: 60px;
          height: 60px;
          border-radius: 14px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.8rem;
          background: rgba(255,255,255,0.2);
        }

        .stats-card:not(.blue):not(.dark):not(.gradient-blue) .stats-icon {
          background: var(--light-gray);
          color: var(--primary-blue);
        }

        .stats-value {
          font-size: 2rem;
          font-weight: 700;
          margin: 10px 0 5px;
        }

        .stats-label {
          font-size: 0.9rem;
          opacity: 0.85;
        }

        .stats-change {
          font-size: 0.85rem;
          display: flex;
          align-items: center;
          gap: 6px;
          margin-top: 10px;
        }

        .stats-change.up {
          color: #10b981;
        }

        .stats-change.down {
          color: #ef4444;
        }

        /* Data Table Card */
        .data-card {
          background: rgba(255,255,255,0.92);
          border-radius: 16px;
          box-shadow: var(--shadow-md);
          overflow: hidden;
          border: 1px solid rgba(17,24,39,0.06);
        }

        .data-card-header {
          padding: 20px 25px;
          border-bottom: 1px solid rgba(17,24,39,0.06);
          display: flex;
          justify-content: space-between;
          align-items: center;
          flex-wrap: wrap;
          gap: 15px;
        }

        .data-card-header h5 {
          font-weight: 600;
          color: var(--black);
          margin: 0;
        }

        .btn-primary-custom {
          background: var(--primary-blue);
          border: none;
          padding: 10px 20px;
          border-radius: 10px;
          color: white;
          font-weight: 500;
          transition: all 0.2s ease;
          box-shadow: var(--shadow-sm);
        }

        .btn-primary-custom:hover {
          background: var(--dark-blue);
          transform: translateY(-2px);
          color: #fff;
        }

        .table {
          margin: 0;
        }

        .table thead th {
          background: rgba(243,244,246,0.95);
          color: var(--dark-gray);
          font-weight: 600;
          border: none;
          padding: 15px 20px;
          font-size: 0.85rem;
          text-transform: uppercase;
          letter-spacing: 0.5px;
          white-space: nowrap;
        }

        .table tbody td {
          padding: 15px 20px;
          vertical-align: middle;
          border-bottom: 1px solid rgba(243,244,246,0.9);
          color: var(--dark-gray);
        }

        .table tbody tr:hover {
          background: rgba(26, 86, 219, 0.05);
        }

        .status-badge {
          padding: 6px 12px;
          border-radius: 999px;
          font-size: 0.8rem;
          font-weight: 600;
          border: 1px solid rgba(17,24,39,0.06);
          background: rgba(243,244,246,0.65);
        }

        .status-badge.active {
          background: rgba(16, 185, 129, 0.1);
          color: #10b981;
        }

        .status-badge.pending {
          background: rgba(245, 158, 11, 0.1);
          color: #f59e0b;
        }

        .status-badge.completed {
          background: rgba(59, 130, 246, 0.1);
          color: #3b82f6;
        }

        .status-badge.cancelled {
          background: rgba(239, 68, 68, 0.1);
          color: #ef4444;
        }

        .action-btns .btn {
          padding: 6px 10px;
          border-radius: 10px;
          margin-right: 6px;
          font-size: 0.85rem;
          border: 1px solid rgba(17,24,39,0.06);
        }

        .btn-view {
          background: rgba(59, 130, 246, 0.1);
          color: var(--primary-blue);
        }

        .btn-view:hover {
          background: var(--primary-blue);
          color: white;
        }

        .btn-edit {
          background: rgba(16, 185, 129, 0.1);
          color: #10b981;
        }

        .btn-edit:hover {
          background: #10b981;
          color: white;
        }

        .btn-delete {
          background: rgba(239, 68, 68, 0.1);
          color: #ef4444;
        }

        .btn-delete:hover {
          background: #ef4444;
          color: white;
        }

        /* Quick Actions */
        .quick-actions {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
          gap: 15px;
        }

        .quick-action-btn {
          background: var(--white);
          border: 1px solid rgba(17,24,39,0.08);
          padding: 20px;
          border-radius: 14px;
          text-align: center;
          cursor: pointer;
          transition: all 0.25s ease;
          text-decoration: none;
          color: var(--dark-gray);
          box-shadow: 0 1px 0 rgba(17,24,39,0.02);
        }

        .quick-action-btn:hover {
          border-color: rgba(26, 86, 219, 0.35);
          background: rgba(26, 86, 219, 0.05);
          transform: translateY(-3px);
        }

        .quick-action-btn i {
          font-size: 2rem;
          color: var(--primary-blue);
          margin-bottom: 10px;
          display: block;
        }

        /* Page Sections (Hidden by default, shown via JS) */
        .page-section {
          display: none;
        }

        .page-section.active {
          display: block;
        }

        /* Car image placeholder */
        .car-img {
          width: 60px;
          height: 45px;
          background: var(--light-gray);
          border-radius: 10px;
          display: flex;
          align-items: center;
          justify-content: center;
          color: var(--primary-blue);
          border: 1px solid rgba(17,24,39,0.06);
        }

        /* Avatar placeholder */
        .avatar-sm {
          width: 40px;
          height: 40px;
          border-radius: 999px;
          background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
          display: flex;
          align-items: center;
          justify-content: center;
          color: white;
          font-weight: 600;
          font-size: 0.9rem;
          box-shadow: var(--shadow-sm);
        }

        /* Footer */
        .app-footer {
          padding: 18px 26px;
          background: rgba(255,255,255,0.86);
          backdrop-filter: blur(10px);
          -webkit-backdrop-filter: blur(10px);
          border-top: 1px solid rgba(17,24,39,0.06);
        }

        /* Responsive */
        @media (max-width: 991.98px) {
          .sidebar {
            left: calc(-1 * var(--sidebar-width));
          }

          .sidebar.active {
            left: 0;
          }

          .main-content {
            margin-left: 0;
          }

          .search-box {
            display: none;
          }
        }

        @media (max-width: 767.98px) {
          .content-area {
            padding: 20px 15px;
          }

          .top-navbar {
            padding: 14px 15px;
          }

          .stats-value {
            font-size: 1.5rem;
          }

          .data-card-header {
            flex-direction: column;
            align-items: flex-start;
          }

          .table-responsive {
            font-size: 0.85rem;
          }
        }

        /* Overlay for mobile */
        .sidebar-overlay {
          display: none;
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background: rgba(0,0,0,0.5);
          z-index: 999;
        }

        .sidebar-overlay.active {
          display: block;
        }

        /* Loading */
        .app-loading {
          min-height: 100vh;
          display: grid;
          place-items: center;
          color: rgba(31,41,55,0.75);
        }

        .app-loading .card {
          border-radius: 16px;
          border: 1px solid rgba(17,24,39,0.08);
          box-shadow: var(--shadow-md);
        }
    </style>
</head>
