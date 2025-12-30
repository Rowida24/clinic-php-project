<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container" style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 class="text-xl" style="font-size: 1.8rem;">تعديل الموعد</h1>
        <a href="<?= base_url('admin/appointments') ?>" class="btn btn-secondary">عودة</a>
    </div>

    <div class="card">
        <form action="<?= base_url('admin/appointments/update/' . $appointment['id']) ?>" method="post">

            <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #e5e7eb;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">المريض</label>
                <div style="padding: 0.75rem; background: #f3f4f6; border-radius: 0.5rem; font-weight: bold;">
                    <?= esc($appointment['patient_name']) ?>
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الطبيب</label>
                <select name="doctor_id" required
                    style="width: 106%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    <?php foreach ($doctors as $doc): ?>
                        <option value="<?= $doc['id'] ?>" <?= $doc['id'] == $appointment['doctor_id'] ? 'selected' : '' ?>>
                            <?= esc($doc['name']) ?> - <?= esc($doc['specialty_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">التاريخ</label>
                    <input type="date" name="appointment_date" value="<?= $appointment['appointment_date'] ?>" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الوقت</label>
                    <input type="time" name="appointment_time"
                        value="<?= date('H:i', strtotime($appointment['appointment_time'])) ?>" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الحالة</label>
                <select name="status" required
                    style="width: 106%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    <option value="pending" <?= $appointment['status'] == 'pending' ? 'selected' : '' ?>>معلق (Pending)
                    </option>
                    <option value="confirmed" <?= $appointment['status'] == 'confirmed' ? 'selected' : '' ?>>مؤكد
                        (Confirmed)</option>
                    <option value="cancelled" <?= $appointment['status'] == 'cancelled' ? 'selected' : '' ?>>ملغي
                        (Cancelled)</option>
                    <option value="completed" <?= $appointment['status'] == 'completed' ? 'selected' : '' ?>>مكتمل
                        (Completed)</option>
                </select>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">ملاحظات</label>
                <textarea name="notes" rows="4"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;"><?= esc($appointment['notes']) ?></textarea>
            </div>

            <div style="text-align: left;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">حفظ التغييرات</button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>