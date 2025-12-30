<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'لوحة الإدارة' ?> - عيادتي</title>
    <style>
        :root {
            --primary-color: #1e3a8a;
            /* Keep Admin Blue */
            --secondary-color: #1e40af;
            --bg-color: #f3f4f6;
            --text-color: #1f2937;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background-color: white;
            /* Changed to white */
            color: var(--text-color);
            /* Changed to dark text */
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            right: 0;
            /* RTL */
            top: 0;
            z-index: 1000;
        }

        .logo {
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
            /* Light border */
        }

        .logo h2 {
            margin: 0;
            color: var(--primary-color);
            /* Primary color logo */
        }

        .nav-links {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
            flex-grow: 1;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 1rem 2rem;
            text-decoration: none;
            color: #4b5563;
            /* Gray text */
            transition: all 0.3s;
            border-right: 4px solid transparent;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #eff6ff;
            /* Light blue bg */
            color: var(--primary-color);
            border-right-color: var(--primary-color);
        }

        .nav-link i {
            margin-left: 1rem;
            font-size: 1.2rem;
        }

        .user-info {
            padding: 1.5rem;
            border-top: 1px solid #e5e7eb;
            background-color: #f9fafb;
        }

        /* Main Content Styles */
        .main-content {
            margin-right: var(--sidebar-width);
            /* RTL */
            flex-grow: 1;
            padding: 2rem;
            width: calc(100% - var(--sidebar-width));
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-right: 0;
                width: 100%;
            }
        }

        /* Utility Classes */
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            border: none;
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .btn-success {
            background-color: #10b981;
            color: white;
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-warning {
            background-color: #f59e0b;
            color: white;
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }

        .card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 1rem;
            text-align: right;
            border-bottom: 1px solid #e5e7eb;
        }

        .table th {
            font-weight: 600;
            color: #6b7280;
            background-color: #f9fafb;
        }

        .text-xl {
            font-size: 1.25rem;
            font-weight: bold;
        }

        .text-gray {
            color: #6b7280;
        }

        .text-success {
            color: #059669;
        }

        .text-danger {
            color: #dc2626;
        }

        .flex {
            display: flex;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        .justify-between {
            justify-content: space-between;
        }

        .items-center {
            align-items: center;
        }

        .badge {
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-info {
            background: #e0f2fe;
            color: #075985;
        }
    </style>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <h2>إدارة النظام</h2>
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="<?= base_url('admin/dashboard') ?>"
                    class="nav-link <?= (uri_string() == 'admin/dashboard') ? 'active' : '' ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>لوحة المعلومات</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/doctors') ?>"
                    class="nav-link <?= (strpos(uri_string(), 'admin/doctors') !== false) ? 'active' : '' ?>">
                    <i class="fas fa-user-md"></i>
                    <span>إدارة الأطباء</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/patients') ?>"
                    class="nav-link <?= (strpos(uri_string(), 'admin/patients') !== false) ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    <span>إدارة المرضى</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/appointments') ?>"
                    class="nav-link <?= (strpos(uri_string(), 'admin/appointments') !== false) ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>إدارة الحجوزات</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/specialties') ?>"
                    class="nav-link <?= (strpos(uri_string(), 'admin/specialties') !== false) ? 'active' : '' ?>">
                    <i class="fas fa-stethoscope"></i>
                    <span>إدارة التخصصات</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/settings') ?>"
                    class="nav-link <?= (uri_string() == 'admin/settings') ? 'active' : '' ?>">
                    <i class="fas fa-cogs"></i>
                    <span>إعدادات النظام</span>
                </a>
            </li>
        </ul>
        <div class="user-info">
            <div style="font-weight: bold;"><?= session()->get('name') ?></div>
            <a href="<?= base_url('logout') ?>"
                style="color: #ef4444; text-decoration: none; font-size: 0.9rem; margin-top: 0.5rem; display: inline-block;">
                <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <?php if (session()->getFlashdata('success')): ?>
            <div
                style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div
                style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

</body>

</html>