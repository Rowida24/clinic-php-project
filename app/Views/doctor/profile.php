<?= $this->extend('layouts/doctor_layout') ?>

<?= $this->section('content') ?>

<div class="container">
    <h1 class="text-xl" style="font-size: 1.8rem; margin-bottom: 2rem;">إعدادات الحساب</h1>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: start;">

        <!-- Profile Card Preview -->
        <div class="card" style="text-align: center;">
            <div id="profileImageContainer"
                style="width: 150px; height: 150px; background-color: #f1f5f9; border-radius: 50%; margin: 0 auto 1.5rem; overflow: hidden; display: flex; align-items: center; justify-content: center; border: 4px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <?php if (!empty($doctor['image'])): ?>
                    <img src="<?= (strpos($doctor['image'], 'http') === 0) ? $doctor['image'] : base_url('uploads/doctors/' . $doctor['image']) ?>"
                        style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <i class="fas fa-user-md" style="font-size: 4rem; color: #cbd5e1;"></i>
                <?php endif; ?>
            </div>

            <h2 style="font-size: 1.5rem; margin: 0 0 0.5rem;"><?= esc($doctor['name']) ?></h2>
            <div style="color: var(--primary-color); font-weight: 500; margin-bottom: 1rem;">
                <?= esc($doctor['specialty_name']) ?>
            </div>

            <div style="display: flex; justify-content: center; gap: 0.5rem; margin-bottom: 1rem;">
                <div
                    style="background: #fef3c7; color: #d97706; padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.9rem;">
                    <i class="fas fa-star"></i> <?= number_format($doctor['rating'], 1) ?>
                </div>
            </div>

            <p class="text-gray" style="font-size: 0.9rem; line-height: 1.6;"><?= esc($doctor['bio']) ?></p>
        </div>

        <!-- Edit Form -->
        <div class="card">
            <h3 style="margin-top: 0; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #e5e7eb;">
                تعديل البيانات</h3>

            <form action="<?= base_url('doctor/profile/update') ?>" method="post" enctype="multipart/form-data">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الاسم الكامل</label>
                        <input type="text" name="name" value="<?= esc($doctor['name']) ?>" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">التخصص</label>
                        <select name="specialty_id" required
                            style="width: 106%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                            <?php foreach ($specialties as $spec): ?>
                                <option value="<?= $spec['id'] ?>" <?= $spec['id'] == $doctor['specialty_id'] ? 'selected' : '' ?>>
                                    <?= esc($spec['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">رقم الهاتف</label>
                        <input type="text" name="phone" value="<?= esc($doctor['phone']) ?>" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">سعر الكشف (بالعملة
                            المحلية)</label>
                        <input type="number" name="consultation_price" value="<?= esc($doctor['consultation_price']) ?>"
                            step="0.01" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">نبذة عني (Bio)</label>
                    <textarea name="bio" rows="4"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;"><?= esc($doctor['bio']) ?></textarea>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الصورة الشخصية</label>
                    <input type="file" name="image" id="imageInput" accept="image/*"
                        style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.5rem; background: #f9fafb;">
                    <p class="text-gray" style="font-size: 0.8rem; margin-top: 0.5rem;">يفضل استخدام صورة مربعة واضحة.
                    </p>
                </div>

                <div style="text-align: left;">
                    <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">حفظ التغييرات</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('imageInput').addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const container = document.getElementById('profileImageContainer');
                container.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover;">`;
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?= $this->endSection() ?>