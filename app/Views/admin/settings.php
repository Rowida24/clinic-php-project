<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container" style="max-width: 800px; margin: 0 auto;">
    <h1 class="text-xl" style="font-size: 1.8rem; margin-bottom: 2rem;">إعدادات النظام</h1>

    <div class="card">
        <form action="<?= base_url('admin/settings/update') ?>" method="post">

            <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: var(--primary-color);">بيانات العيادة</h3>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">اسم العيادة</label>
                <input type="text" name="clinic_name" value="<?= esc($settings['clinic_name'] ?? '') ?>" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">ساعات العمل (للعرض
                    العام)</label>
                <input type="text" name="working_hours" value="<?= esc($settings['working_hours'] ?? '') ?>"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
            </div>

            <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: var(--primary-color);">إعدادات الحجوزات</h3>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">مدة الموعد الافتراضية
                    (بالدقائق)</label>
                <input type="number" name="default_appointment_duration"
                    value="<?= esc($settings['default_appointment_duration'] ?? '30') ?>"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                <p class="text-gray" style="font-size: 0.85rem; margin-top: 0.25rem;">هذه المدة ستكون القيمة الافتراضية
                    للأطباء الجدد.</p>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">سياسة الإلغاء</label>
                <textarea name="cancellation_policy" rows="3"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;"><?= esc($settings['cancellation_policy'] ?? '') ?></textarea>
            </div>

            <div style="text-align: left;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">حفظ الإعدادات</button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>