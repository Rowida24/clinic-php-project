<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container" style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 class="text-xl" style="font-size: 1.8rem;">تعديل بيانات الطبيب</h1>
        <a href="<?= base_url('admin/doctors') ?>" class="btn btn-secondary">عودة</a>
    </div>

    <div class="card">
        <form action="<?= base_url('admin/doctors/update/' . $doctor['id']) ?>" method="post">

            <h3 style="margin-top: 0; margin-bottom: 1.5rem; color: var(--primary-color);">بيانات الحساب</h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الاسم الكامل</label>
                    <input type="text" name="name" value="<?= esc($doctor['name']) ?>" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">البريد الإلكتروني</label>
                    <input type="email" value="<?= esc($doctor['email']) ?>" disabled
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; background-color: #f3f4f6;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">كلمة المرور (اتركه فارغاً
                        إذا لم ترد التغيير)</label>
                    <input type="password" name="password"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">رقم الهاتف</label>
                    <input type="text" name="phone" value="<?= esc($doctor['phone']) ?>" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                </div>
            </div>

            <h3 style="margin-top: 1.5rem; margin-bottom: 1.5rem; color: var(--primary-color);">التفاصيل المهنية</h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div style="margin-bottom: 1rem;">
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
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">سنوات الخبرة</label>
                    <input type="number" name="experience_years" value="<?= esc($doctor['experience_years']) ?>" min="0"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">سعر الكشف</label>
                <input type="number" name="consultation_price" value="<?= esc($doctor['consultation_price']) ?>" min="0"
                    step="0.01" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">نبذة عن الطبيب</label>
                <textarea name="bio" rows="4"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;"><?= esc($doctor['bio']) ?></textarea>
            </div>

            <div style="text-align: left;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">حفظ التغييرات</button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>