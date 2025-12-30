<?= $this->extend('layouts/patient_layout') ?>

<?= $this->section('content') ?>

<h1 class="text-xl" style="font-size: 1.8rem; margin-bottom: 2rem;">حسابي</h1>

<?php if (session()->getFlashdata('success')): ?>
    <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem;">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
    <!-- Profile Info Form -->
    <div class="card">
        <h3 class="text-xl"
            style="margin-top: 0; margin-bottom: 1.5rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 1rem;">
            <i class="fas fa-user-edit" style="margin-left: 0.5rem;"></i> تعديل البيانات
        </h3>

        <form action="<?= base_url('patient/profile/update') ?>" method="post">
            <?= csrf_field() ?>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">الاسم الكامل</label>
                <input type="text" name="name" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;"
                    value="<?= esc($user['name']) ?>" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;"
                    value="<?= esc($user['email']) ?>" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">رقم الهاتف</label>
                <input type="text" name="phone" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;"
                    value="<?= esc($user['phone'] ?? '') ?>" required>
            </div>

            <?php if (session()->has('errors')): ?>
                <div style="color: #ef4444; margin-bottom: 1rem;">
                    <?php foreach (session('errors') as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-save" style="margin-left: 0.5rem;"></i> حفظ التغييرات
            </button>
        </form>
    </div>

    <!-- Change Password Form -->
    <div class="card">
        <h3 class="text-xl"
            style="margin-top: 0; margin-bottom: 1.5rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 1rem;">
            <i class="fas fa-lock" style="margin-left: 0.5rem;"></i> تغيير كلمة المرور
        </h3>

        <form action="<?= base_url('patient/profile/change-password') ?>" method="post">
            <?= csrf_field() ?>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">كلمة المرور الحالية</label>
                <input type="password" name="current_password" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">كلمة المرور الجديدة</label>
                <input type="password" name="new_password" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">تأكيد كلمة المرور
                    الجديدة</label>
                <input type="password" name="confirm_password" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;" required>
            </div>

            <?php if (session()->has('errors_password')): ?>
                <div style="color: #ef4444; margin-bottom: 1rem;">
                    <?php foreach (session('errors_password') as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-key" style="margin-left: 0.5rem;"></i> تغيير كلمة المرور
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>