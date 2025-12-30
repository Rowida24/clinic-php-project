<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 class="text-xl" style="font-size: 1.8rem;">إدارة المرضى</h1>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>رقم الهاتف</th>
                <th>الحالة</th>
                <th>تاريخ التسجيل</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $patient): ?>
                <tr>
                    <td><?= $patient['id'] ?></td>
                    <td style="font-weight: 500;"><?= esc($patient['name']) ?></td>
                    <td><?= esc($patient['email']) ?></td>
                    <td><?= esc($patient['phone']) ?></td>
                    <td>
                        <?php if ($patient['is_active']): ?>
                            <span class="badge badge-success">نشط</span>
                        <?php else: ?>
                            <span class="badge badge-danger">معطل</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('Y-m-d', strtotime($patient['created_at'])) ?></td>
                    <td>
                        <a href="<?= base_url('admin/patients/toggle-status/' . $patient['id']) ?>"
                            class="btn btn-sm <?= $patient['is_active'] ? 'btn-danger' : 'btn-success' ?>"
                            title="<?= $patient['is_active'] ? 'تعطيل' : 'تفعيل' ?>"
                            onclick="return confirm('هل أنت متأكد من تغيير حالة هذا الحساب؟')">
                            <i class="fas <?= $patient['is_active'] ? 'fa-ban' : 'fa-check' ?>"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>