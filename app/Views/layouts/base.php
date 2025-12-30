<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - عيادتي</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Design System CSS -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

    <?= $this->renderSection('styles') ?>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }

        /* RTL overrides */
        .nav-links li:not(:last-child) {
            margin-left: 1.5rem;
            margin-right: 0;
        }

        .alert {
            text-align: right;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="<?= base_url() ?>" class="logo">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="4" width="20" height="16" rx="3" fill="var(--primary-light)" stroke="var(--primary)"
                        stroke-width="2" />
                    <path d="M12 8V16M8 12H16" stroke="var(--primary)" stroke-width="3" stroke-linecap="round" />
                </svg>
                عيادتي
            </a>

            <ul class="nav-links">
                <li><a href="<?= base_url() ?>">الرئيسية</a></li>
                <li><a href="<?= base_url('about') ?>">حول العيادة</a></li>
                <li><a href="<?= base_url('services') ?>">خدماتنا</a></li>
                <li><a href="<?= base_url('doctors') ?>">أطباءنا</a></li>
                <li><a href="<?= base_url('contact') ?>">تواصل معنا</a></li>

                <?php if (session()->get('isLoggedIn')): ?>
                    <?php if (session()->get('role') == 'patient'): ?>
                        <li><a href="<?= base_url('patient/dashboard') ?>" class="btn btn-primary">لوحة التحكم</a></li>
                    <?php elseif (session()->get('role') == 'doctor'): ?>
                        <li><a href="<?= base_url('doctor/dashboard') ?>" class="btn btn-primary">لوحة الدكاترة</a></li>
                    <?php elseif (session()->get('role') == 'admin'): ?>
                        <li><a href="<?= base_url('admin/dashboard') ?>" class="btn btn-primary">لوحة الإدارة</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="<?= base_url('login') ?>">سجل الدخول</a></li>
                    <li><a href="<?= base_url('patient/book') ?>" class="btn btn-primary">احجز موعد</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="fade-in">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="container" style="margin-top: 20px;">
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="container" style="margin-top: 20px;">
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer style="background-color: white; border-top: 1px solid #e2e8f0; padding: 4rem 0 2rem; margin-top: auto;">
        <div class="container">
            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; margin-bottom: 3rem;">

                <!-- Right Section: Register Now (As requested: "In the right I want Register Now") -->
                <div style="text-align: right;">
                    <h3 style="color: var(--primary); font-weight: bold; margin-bottom: 1rem; font-size: 1.2rem;">انضم
                        إلينا</h3>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem; line-height: 1.6;">
                        سجل الآن للحصول على رعاية صحية متميزة ومتابعة حالتك الصحية بكل سهولة.
                    </p>
                    <a href="<?= base_url('register') ?>" class="btn btn-primary">
                        سجل الآن <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i>
                    </a>
                </div>

                <!-- Middle Section: Quick Links -->
                <div style="text-align: right;">
                    <h3 style="color: var(--primary); font-weight: bold; margin-bottom: 1rem; font-size: 1.2rem;">روابط
                        سريعة</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 0.75rem;"><a href="<?= base_url() ?>"
                                style="color: var(--text-muted); text-decoration: none; transition: 0.3s; display: block;"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='var(--text-muted)'">الرئيسية</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="<?= base_url('about') ?>"
                                style="color: var(--text-muted); text-decoration: none; transition: 0.3s; display: block;"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='var(--text-muted)'">حول العيادة</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="<?= base_url('services') ?>"
                                style="color: var(--text-muted); text-decoration: none; transition: 0.3s; display: block;"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='var(--text-muted)'">خدماتنا</a></li>
                        <li style="margin-bottom: 0.75rem;"><a href="<?= base_url('doctors') ?>"
                                style="color: var(--text-muted); text-decoration: none; transition: 0.3s; display: block;"
                                onmouseover="this.style.color='var(--primary)'"
                                onmouseout="this.style.color='var(--text-muted)'">أطباءنا</a></li>
                    </ul>
                </div>

                <!-- Left Section: Clinic Info (As requested: "On the left clinic name...") -->
                <div style="text-align: right;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="4" width="20" height="16" rx="3" fill="var(--primary-light)"
                                stroke="var(--primary)" stroke-width="2" />
                            <path d="M12 8V16M8 12H16" stroke="var(--primary)" stroke-width="3"
                                stroke-linecap="round" />
                        </svg>
                        <span style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">عيادتي</span>
                    </div>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem; line-height: 1.6;">
                        نقدم أفضل الخدمات الطبية برعاية نخبة من الأطباء المتخصصين. صحتك أمانة في أعناقنا.
                    </p>
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: var(--text-dark);">
                        <div
                            style="width: 32px; height: 32px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <span style="font-weight: 600; direction: ltr;">+123 456 7890</span>
                    </div>
                </div>

            </div>

            <div
                style="text-align: center; color: var(--text-muted); padding-top: 2rem; border-top: 1px solid #f1f5f9;">
                <p>&copy; <?= date('Y') ?> Clinic Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= base_url('js/main.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>

</html>