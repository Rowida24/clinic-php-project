<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 class="text-xl" style="font-size: 1.8rem;">إدارة الأطباء</h1>
    <a href="<?= base_url('admin/doctors/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة طبيب جديد
    </a>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table class="table">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>التخصص</th>
                <th>رقم الهاتف</th>
                <th>الحالة</th>
                <th>التقييم</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($doctors as $doc): ?>
                <tr>
                    <td style="font-weight: 500;"><?= esc($doc['name']) ?></td>
                    <td><?= esc($doc['specialty_name']) ?></td>
                    <td><?= esc($doc['phone']) ?></td>
                    <td>
                        <?php if ($doc['is_active']): ?>
                            <span class="badge badge-success">نشط</span>
                        <?php else: ?>
                            <span class="badge badge-danger">معطل</span>
                        <?php endif; ?>
                    </td>
                    <td><i class="fas fa-star" style="color: #f59e0b;"></i> <?= $doc['rating'] ?></td>
                    <td>
                        <a href="<?= base_url('admin/doctors/edit/' . $doc['id']) ?>" class="btn btn-secondary btn-sm"
                            title="تعديل">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= base_url('admin/doctors/toggle-status/' . $doc['id']) ?>"
                            class="btn btn-sm <?= $doc['is_active'] ? 'btn-danger' : 'btn-success' ?>"
                            title="<?= $doc['is_active'] ? 'تعطيل' : 'تفعيل' ?>">
                            <i class="fas <?= $doc['is_active'] ? 'fa-ban' : 'fa-check' ?>"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>