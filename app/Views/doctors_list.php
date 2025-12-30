<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>أطباءنا<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div style="background-color: var(--primary-light); padding: 3rem 0; margin-bottom: 3rem;">
    <div class="container" style="text-align: center;">
        <h1 style="font-size: 2.5rem; color: var(--text-main); margin-bottom: 1rem;">أطباءنا المتميزون</h1>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">
            تصفح قائمة أطبائنا في مختلف التخصصات واختر الطبيب المناسب لك ولعائلتك.
        </p>
    </div>
</div>

<div class="container" style="margin-bottom: 4rem;">

    <!-- Filter (Optional Enhancement) -->
    <!-- <div style="margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="<?= base_url('doctors') ?>" class="btn <?= !isset($_GET['specialty']) ? 'btn-primary' : 'btn-secondary' ?>">الكل</a>
        ... loop specialties ...
    </div> -->

    <?php if (empty($doctors)): ?>
        <div style="text-align: center; padding: 4rem; color: var(--text-muted);">
            <i class="fas fa-user-md" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>لا يوجد أطباء متاحين حالياً في هذا القسم.</p>
            <a href="<?= base_url('doctors') ?>" class="btn btn-primary" style="margin-top: 1rem;">عرض كل الأطباء</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <?php foreach ($doctors as $doctor): ?>
                <div class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
                    <div
                        style="height: 250px; background-color: #f1f5f9; display: flex; align-items: center; justify-content: center; position: relative;">
                        <?php if (!empty($doctor['image'])): ?>
                            <img src="<?= (strpos($doctor['image'], 'http') === 0) ? $doctor['image'] : base_url('uploads/doctors/' . $doctor['image']) ?>"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-user-md" style="font-size: 4rem; color: #cbd5e1;"></i>
                        <?php endif; ?>

                        <?php if (isset($doctor['is_verified']) && $doctor['is_verified']): ?>
                            <div
                                style="position: absolute; top: 1rem; right: 1rem; background: white; padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.8rem; color: var(--primary); font-weight: bold; box-shadow: var(--shadow-sm);">
                                <i class="fas fa-check-circle"></i> موثق
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                            <div>
                                <span
                                    style="display: inline-block; background: var(--primary-light); color: var(--primary-dark); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.5rem;">
                                    <?= esc($doctor['specialty']) ?>
                                </span>
                                <h3 style="margin: 0; font-size: 1.25rem; font-weight: 700;">
                                    <a href="<?= base_url('doctor/' . $doctor['id']) ?>"
                                        style="color: var(--text-main);"><?= esc($doctor['name']) ?></a>
                                </h3>
                            </div>
                            <div
                                style="background: #fffbeb; color: #b45309; padding: 0.25rem 0.5rem; border-radius: 0.5rem; font-weight: bold; display: flex; align-items: center; gap: 0.25rem;">
                                <i class="fas fa-star" style="font-size: 0.8rem;"></i>
                                <?= number_format($doctor['rating'], 1) ?>
                            </div>
                        </div>

                        <p
                            style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= esc($doctor['bio']) ?>
                        </p>

                        <div style="margin-top: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <a href="<?= base_url('doctor/' . $doctor['id']) ?>" class="btn btn-secondary"
                                style="text-align: center;">التفاصيل</a>
                            <a href="<?= base_url('patient/book?doctor_id=' . $doctor['id']) ?>" class="btn btn-primary"
                                style="text-align: center;">حجز موعد</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>