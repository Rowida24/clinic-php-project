<?= $this->extend('layouts/doctor_layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1 class="text-xl" style="font-size: 1.8rem; margin-bottom: 0.5rem; color: var(--text-color);">مرحباً، د.
            <?= session()->get('name') ?>
        </h1>
        <p class="text-gray">إليك نظرة سريعة على جدول أعمالك اليوم.</p>
    </div>
    <div>
        <span
            style="background: white; padding: 0.5rem 1rem; border-radius: 2rem; box-shadow: 0 1px 2px rgba(0,0,0,0.1); font-weight: 500;">
            <i class="far fa-calendar-alt" style="color: var(--primary-color); margin-left: 0.5rem;"></i>
            <?= date('Y-m-d') ?>
        </span>
    </div>
</div>

<!-- Stats Cards -->
<div
    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <!-- Today's Appointments -->
    <div class="card" style="display: flex; align-items: center;">
        <div
            style="width: 50px; height: 50px; border-radius: 50%; background-color: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-left: 1rem;">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div>
            <div style="font-size: 2rem; font-weight: bold; color: #1e293b;"><?= $today_count ?></div>
            <div class="text-gray">مواعيد اليوم</div>
        </div>
    </div>

    <!-- Pending Requests -->
    <div class="card" style="display: flex; align-items: center;">
        <div
            style="width: 50px; height: 50px; border-radius: 50%; background-color: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-left: 1rem;">
            <i class="fas fa-clock"></i>
        </div>
        <div>
            <div style="font-size: 2rem; font-weight: bold; color: #1e293b;"><?= $pending_count ?></div>
            <div class="text-gray">طلبات معلقة</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">

    <!-- Upcoming Appointments -->
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2 class="text-xl">المواعيد القادمة</h2>
            <a href="<?= base_url('doctor/appointments') ?>"
                style="color: var(--primary-color); text-decoration: none; font-weight: 500;">عرض الجدول الكامل <i
                    class="fas fa-arrow-left" style="font-size: 0.8rem;"></i></a>
        </div>

        <?php if (empty($upcoming)): ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <p class="text-gray">لا توجد مواعيد قادمة مؤكدة.</p>
            </div>
        <?php else: ?>
            <div class="card" style="padding: 0; overflow: hidden;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>المريض</th>
                            <th>التاريخ</th>
                            <th>الوقت</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcoming as $appt): ?>
                            <tr>
                                <td style="font-weight: 500;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div
                                            style="width: 32px; height: 32px; background: #f3f4f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #6b7280;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <?= esc($appt['patient_name']) ?>
                                    </div>
                                </td>
                                <td><?= $appt['appointment_date'] ?></td>
                                <td><?= date('h:i A', strtotime($appt['appointment_time'])) ?></td>
                                <td>
                                    <a href="<?= base_url('doctor/appointments') ?>" class="btn btn-secondary"
                                        style="padding: 0.25rem 0.75rem; font-size: 0.85rem;">تفاصيل</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Notifications -->
    <div>
        <h2 class="text-xl" style="margin-bottom: 1rem;">الاشعارات</h2>
        <div class="card">
            <?php if (empty($notifications)): ?>
                <p class="text-gray" style="text-align: center;">لا توجد اشعارات جديدة.</p>
            <?php else: ?>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <?php foreach ($notifications as $notif): ?>
                        <li style="padding: 1rem 0; border-bottom: 1px solid #f3f4f6;">
                            <?php if (!empty($notif['link'])): ?>
                                <a href="<?= $notif['link'] ?>" style="text-decoration: none; color: inherit; display: block;">
                                    <div style="font-weight: 500; margin-bottom: 0.25rem; color: var(--primary-color);">
                                        <?= esc($notif['message']) ?> <i class="fas fa-external-link-alt"
                                            style="font-size: 0.8rem;"></i>
                                    </div>
                                    <div style="font-size: 0.8rem; color: #9ca3af;">
                                        <i class="far fa-clock"></i> <?= date('Y-m-d h:i A', strtotime($notif['created_at'])) ?>
                                    </div>
                                </a>
                            <?php else: ?>
                                <div style="font-weight: 500; margin-bottom: 0.25rem;"><?= esc($notif['message']) ?></div>
                                <div style="font-size: 0.8rem; color: #9ca3af;">
                                    <i class="far fa-clock"></i> <?= date('Y-m-d h:i A', strtotime($notif['created_at'])) ?>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>