<?= $this->extend('layouts/doctor_layout') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center" style="margin-bottom: 2rem;">
    <h1 class="text-xl">ملف المرضى</h1>
</div>

<div class="card">
    <?php if (empty($patients)): ?>
        <p class="text-center text-gray">لا يوجد مرضى حالياً.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المريض</th>
                    <th>رقم الهاتف</th>
                    <th>البريد الإلكتروني</th>
                    <th>آخر زيارة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patients as $patient): ?>
                    <tr>
                        <td><?= esc($patient['name']) ?></td>
                        <td><?= esc($patient['phone']) ?></td>
                        <td><?= esc($patient['email']) ?></td>
                        <td><?= $patient['last_visit'] ? date('Y-m-d', strtotime($patient['last_visit'])) : '-' ?></td>
                        <td>
                            <a href="<?= base_url('doctor/patients/show/' . $patient['id']) ?>" class="btn btn-primary btn-sm"
                                style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                عرض الملف
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>