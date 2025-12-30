<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 class="text-xl" style="font-size: 1.8rem;">إدارة الحجوزات</h1>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>المريض</th>
                    <th>الطبيب</th>
                    <th>التخصص</th>
                    <th>التاريخ والوقت</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appt): ?>
                    <tr>
                        <td style="font-weight: 500;"><?= esc($appt['patient_name']) ?></td>
                        <td><?= esc($appt['doctor_name']) ?></td>
                        <td><?= esc($appt['specialty_name']) ?></td>
                        <td>
                            <div><?= $appt['appointment_date'] ?></div>
                            <div style="font-size: 0.85rem; color: #6b7280;">
                                <?= date('h:i A', strtotime($appt['appointment_time'])) ?></div>
                        </td>
                        <td>
                            <span
                                class="badge badge-<?= $appt['status'] == 'pending' ? 'warning' : ($appt['status'] == 'confirmed' ? 'success' : ($appt['status'] == 'completed' ? 'info' : 'danger')) ?>">
                                <?php
                                switch ($appt['status']) {
                                    case 'pending':
                                        echo 'معلق';
                                        break;
                                    case 'confirmed':
                                        echo 'مؤكد';
                                        break;
                                    case 'cancelled':
                                        echo 'ملغي';
                                        break;
                                    case 'completed':
                                        echo 'مكتمل';
                                        break;
                                    default:
                                        echo $appt['status'];
                                }
                                ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/appointments/edit/' . $appt['id']) ?>"
                                class="btn btn-secondary btn-sm" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= base_url('admin/appointments/delete/' . $appt['id']) ?>"
                                class="btn btn-danger btn-sm" title="حذف"
                                onclick="return confirm('هل أنت متأكد من حذف هذا الموعد نهائياً؟')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>