<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'لوحة التحكم' ?> - عيادتي</title>
    <style>
        :root {
            --primary-color: #2563eb;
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
            background-color: #eff6ff;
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

        .card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .text-xl {
            font-size: 1.25rem;
            font-weight: bold;
        }

        .text-gray {
            color: #6b7280;
        }

        .mt-4 {
            margin-top: 1rem;
        }
    </style>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <h2>عيادتي</h2>
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="<?= base_url('patient/dashboard') ?>"
                    class="nav-link <?= (uri_string() == 'patient/dashboard') ? 'active' : '' ?>">
                    <i class="fas fa-home"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('patient/book') ?>"
                    class="nav-link <?= (uri_string() == 'patient/book') ? 'active' : '' ?>">
                    <i class="fas fa-calendar-plus"></i>
                    <span>احجز موعد</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('patient/appointments') ?>"
                    class="nav-link <?= (uri_string() == 'patient/appointments') ? 'active' : '' ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>حجوزاتي</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('patient/profile') ?>"
                    class="nav-link <?= (uri_string() == 'patient/profile') ? 'active' : '' ?>">
                    <i class="fas fa-user-circle"></i>
                    <span>حسابي</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('patient/notifications') ?>"
                    class="nav-link <?= (uri_string() == 'patient/notifications') ? 'active' : '' ?>">
                    <i class="fas fa-bell"></i>
                    <span>الاشعارات</span>
                </a>
            </li>
        </ul>
        <div class="user-info">
            <div style="font-weight: bold;"><?= session()->get('name') ?></div>
            <a href="<?= base_url('logout') ?>" style="color: #ef4444; text-decoration: none; font-size: 0.9rem;">
                <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <?= $this->renderSection('content') ?>
    </main>

</body>

</html>