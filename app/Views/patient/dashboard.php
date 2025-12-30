<?= $this->extend('layouts/patient_layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1 class="text-xl" style="font-size: 1.8rem; margin-bottom: 0.5rem;">مرحباً، <?= session()->get('name') ?> 👋
        </h1>
        <p class="text-gray">نتمنى لك دوام الصحة والعافية</p>
    </div>
    <a href="<?= base_url('patient/book') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> حجز موعد جديد
    </a>
</div>

<!-- Notifications / Alerts -->
<?php if ($pendingCount > 0): ?>
    <div
        style="background-color: #fff7ed; color: #9a3412; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border-right: 4px solid #f97316; display: flex; align-items: center;">
        <i class="fas fa-info-circle" style="margin-left: 1rem; font-size: 1.2rem;"></i>
        <div>
            <strong>تنبيه:</strong> لديك <?= $pendingCount ?> موعد في انتظار التأكيد.
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 1rem;">
        <h3 class="text-xl" style="margin: 0;">أقرب موعد قادم</h3>
        <a href="<?= base_url('patient/appointments') ?>"
            style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem;">عرض كل المواعيد</a>
    </div>

    <?php if ($nextAppointment): ?>
        <div style="display: flex; gap: 2rem; align-items: center;">
            <div
                style="background-color: #eff6ff; padding: 1.5rem; border-radius: 1rem; text-align: center; min-width: 100px;">
                <div style="color: var(--primary-color); font-weight: bold; font-size: 1.2rem;">
                    <?= date('d', strtotime($nextAppointment['appointment_date'])) ?>
                </div>
                <div style="color: #6b7280; font-size: 0.9rem;">
                    <?= date('M', strtotime($nextAppointment['appointment_date'])) ?>
                </div>
                <div style="margin-top: 0.5rem; font-weight: bold;">
                    <?= date('H:i', strtotime($nextAppointment['appointment_time'])) ?>
                </div>
            </div>

            <div style="flex-grow: 1;">
                <h4 style="margin: 0 0 0.5rem 0; font-size: 1.1rem;"><?= esc($nextAppointment['doctor_name']) ?></h4>
                <div style="color: #6b7280; margin-bottom: 0.5rem;">
                    <i class="fas fa-stethoscope" style="margin-left: 0.5rem;"></i>
                    <?= esc($nextAppointment['specialty'] ?? 'طب عام') ?>
                </div>
                <div class="text-gray" style="font-size: 0.9rem;">
                    <i class="fas fa-map-marker-alt" style="margin-left: 0.5rem;"></i>
                    العيادة الرئيسية
                </div>
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <!-- Actions for appointment (Edit/Cancel could go here) -->
                <button class="btn" style="background-color: #fee2e2; color: #ef4444;">
                    <i class="fas fa-times"></i> إلغاء
                </button>
            </div>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 2rem; color: #6b7280;">
            <i class="far fa-calendar-times" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>لا توجد مواعيد قادمة مؤكدة حالياً.</p>
            <a href="<?= base_url('patient/book') ?>" style="color: var(--primary-color); font-weight: bold;">احجز موعدك
                الآن</a>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Stats or Info -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
    <div class="card">
        <div style="color: #6b7280; margin-bottom: 0.5rem;">نصيحة طبية</div>
        <h4 style="margin: 0;">شرب الماء بانتظام يحسن صحتك العامة.</h4>
    </div>
    <!-- More widgets can be added here -->
</div>

<?= $this->endSection() ?>