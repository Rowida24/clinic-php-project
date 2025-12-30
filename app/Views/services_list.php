<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>خدماتنا<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header -->
<div style="background-color: var(--primary); padding: 4rem 0; color: white; margin-bottom: 4rem;">
    <div class="container" style="text-align: center;">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">أقسام العيادة وخدماتها</h1>
        <p style="font-size: 1.2rem; opacity: 0.9; max-width: 700px; margin: 0 auto;">
            نقدم مجموعة شاملة من الخدمات الطبية المتخصصة بأعلى معايير الجودة لضمان صحتك وراحتك.
        </p>
    </div>
</div>

<div class="container" style="margin-bottom: 5rem;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2.5rem;">
        <?php foreach ($specialties as $specialty): ?>
            <div class="card"
                style="padding: 0; overflow: hidden; display: flex; flex-direction: column; transition: transform 0.3s ease; border: 1px solid #e2e8f0; height: 100%;">

                <div
                    style="background-color: var(--primary-light); padding: 2rem; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                    <i class="fas <?= esc($specialty['icon']) ?>" style="font-size: 4rem;"></i>
                </div>

                <div style="padding: 2rem; flex-grow: 1; display: flex; flex-direction: column; text-align: center;">
                    <h3 style="margin-top: 0; font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main);">
                        <?= esc($specialty['name']) ?>
                    </h3>
                    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 2rem;">
                        <?= esc($specialty['description']) ?>
                    </p>

                    <div style="margin-top: auto;">
                        <a href="<?= base_url('doctors?specialty=' . $specialty['id']) ?>" class="btn btn-primary"
                            style="width: 100%; border-radius: 2rem;">
                            عرض أطباء القسم <i class="fas fa-arrow-left" style="margin-right: 0.5rem;"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Additional Info Section -->
<section style="background-color: #f8fafc; padding: 4rem 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div>
                <h2 style="font-size: 2.2rem; margin-bottom: 1.5rem;">رعاية متكاملة تحت سقف واحد</h2>
                <ul style="list-style: none; padding: 0;">
                    <li
                        style="margin-bottom: 1rem; display: flex; align-items: center; font-size: 1.1rem; color: var(--text-muted);">
                        <i class="fas fa-check-circle"
                            style="color: var(--success); margin-left: 1rem; font-size: 1.25rem;"></i>
                        فحوصات طبية شاملة ودقيقة
                    </li>
                    <li
                        style="margin-bottom: 1rem; display: flex; align-items: center; font-size: 1.1rem; color: var(--text-muted);">
                        <i class="fas fa-check-circle"
                            style="color: var(--success); margin-left: 1rem; font-size: 1.25rem;"></i>
                        مختبرات تحليل حديثة
                    </li>
                    <li
                        style="margin-bottom: 1rem; display: flex; align-items: center; font-size: 1.1rem; color: var(--text-muted);">
                        <i class="fas fa-check-circle"
                            style="color: var(--success); margin-left: 1rem; font-size: 1.25rem;"></i>
                        صيدلية متكاملة
                    </li>
                    <li
                        style="margin-bottom: 1rem; display: flex; align-items: center; font-size: 1.1rem; color: var(--text-muted);">
                        <i class="fas fa-check-circle"
                            style="color: var(--success); margin-left: 1rem; font-size: 1.25rem;"></i>
                        خدمات طوارئ 24/7
                    </li>
                </ul>
            </div>
            <div>
                <!-- Illustration/Image Placeholder -->
                <div
                    style="background-color: white; padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-lg); text-align: center;">
                    <i class="fas fa-hospital-user" style="font-size: 8rem; color: var(--primary-light);"></i>
                    <p style="margin-top: 1rem; font-weight: bold; color: var(--primary);">مركزك الطبي الأول</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>