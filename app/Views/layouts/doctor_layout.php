<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'لوحة الطبيب' ?> - عيادتي</title>
    <style>
        :root {
            --primary-color: #0d9488;
            /* Teal for doctors to differentiate */
            --secondary-color: #0f766e;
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
        }

        .logo h2 {
            margin: 0;
            color: var(--primary-color);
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
            transition: all 0.3s;
            border-right: 4px solid transparent;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #f0fdfa;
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
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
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
        }

        .text-xl {
            font-size: 1.25rem;
            font-weight: bold;
        }

        .text-gray {
            color: #6b7280;
        }

        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 1rem;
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

        /* Status Badges */
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #d97706;
        }

        .badge-confirmed {
            background-color: #d1fae5;
            color: #059669;
        }

        .badge-cancelled {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .badge-completed {
            background-color: #e0f2fe;
            color: #0284c7;
        }
    </style>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <h2>بوابة الطبيب</h2>
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="<?= base_url('doctor/dashboard') ?>"
                    class="nav-link <?= (uri_string() == 'doctor/dashboard') ? 'active' : '' ?>">
                    <i class="fas fa-home"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('doctor/appointments') ?>"
                    class="nav-link <?= (uri_string() == 'doctor/appointments') ? 'active' : '' ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>إدارة الحجوزات</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('doctor/schedule') ?>"
                    class="nav-link <?= (uri_string() == 'doctor/schedule') ? 'active' : '' ?>">
                    <i class="fas fa-clock"></i>
                    <span>جدول العمل</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('doctor/patients') ?>"
                    class="nav-link <?= (strpos(uri_string(), 'doctor/patients') !== false) ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    <span>مرضاي</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('doctor/profile') ?>"
                    class="nav-link <?= (uri_string() == 'doctor/profile') ? 'active' : '' ?>">
                    <i class="fas fa-user-md"></i>
                    <span>حسابي</span>
                </a>
            </li>
        </ul>
        <div class="user-info">
            <div style="font-weight: bold;"><?= session()->get('name') ?></div>
            <div style="font-size: 0.85rem; color: #6b7280;"><?= session()->get('email') ?></div>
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