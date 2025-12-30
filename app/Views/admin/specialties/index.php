<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 class="text-xl" style="font-size: 1.8rem;">إدارة التخصصات</h1>
    <button onclick="document.getElementById('addModal').style.display='flex'" class="btn btn-primary">
        <i class="fas fa-plus"></i> إضافة تخصص
    </button>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>التخصص</th>
                <th>الوصف</th>
                <th>الأيقونة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($specialties as $spec): ?>
                <tr>
                    <td><?= $spec['id'] ?></td>
                    <td style="font-weight: 500;"><?= esc($spec['name']) ?></td>
                    <td style="color: var(--text-gray); max-width: 300px;">
                        <?= esc(substr($spec['description'], 0, 50)) ?>...</td>
                    <td><i class="fas <?= esc($spec['icon']) ?>"></i> <?= esc($spec['icon']) ?></td>
                    <td>
                        <button onclick='openEditModal(<?= json_encode($spec) ?>)' class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="<?= base_url('admin/specialties/delete/' . $spec['id']) ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('هل أنت متأكد من الحذف؟')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div id="addModal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card" style="width: 500px; max-width: 90%; margin: 0;">
        <h3 style="margin-top: 0; border-bottom: 1px solid #e5e7eb; padding-bottom: 1rem;">إضافة تخصص جديد</h3>
        <form action="<?= base_url('admin/specialties/create') ?>" method="post">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">اسم التخصص</label>
                <input type="text" name="name" required
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الوصف</label>
                <textarea name="description" rows="3"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"></textarea>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">رمز الأيقونة
                    (FontAwesome)</label>
                <input type="text" name="icon" placeholder="fa-stethoscope"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('addModal').style.display='none'">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card" style="width: 500px; max-width: 90%; margin: 0;">
        <h3 style="margin-top: 0; border-bottom: 1px solid #e5e7eb; padding-bottom: 1rem;">تعديل التخصص</h3>
        <form id="editForm" action="" method="post">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">اسم التخصص</label>
                <input type="text" name="name" id="editName" required
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الوصف</label>
                <textarea name="description" id="editDescription" rows="3"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;"></textarea>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">رمز الأيقونة
                    (FontAwesome)</label>
                <input type="text" name="icon" id="editIcon"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('editModal').style.display='none'">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(spec) {
        document.getElementById('editName').value = spec.name;
        document.getElementById('editDescription').value = spec.description;
        document.getElementById('editIcon').value = spec.icon;
        document.getElementById('editForm').action = '<?= base_url('admin/specialties/update/') ?>' + spec.id;
        document.getElementById('editModal').style.display = 'flex';
    }
</script>

<?= $this->endSection() ?>