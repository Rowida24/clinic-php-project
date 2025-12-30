<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?><?= esc($doctor['name']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container" style="padding: 3rem 1.5rem;">

    <!-- Breadcrumb -->
    <div style="margin-bottom: 2rem; color: var(--text-muted); font-size: 0.9rem;">
        <a href="<?= base_url() ?>">الرئيسية</a> /
        <a href="<?= base_url('doctors') ?>">الأطباء</a> /
        <span><?= esc($doctor['name']) ?></span>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">

        <!-- Main Info -->
        <div>
            <!-- Profile Header -->
            <div class="card" style="display: flex; gap: 2rem; align-items: start; margin-bottom: 2rem;">
                <div
                    style="width: 150px; height: 150px; border-radius: 1rem; overflow: hidden; background: #f1f5f9; flex-shrink: 0;">
                    <?php if (!empty($doctor['image'])): ?>
                        <img src="<?= base_url('uploads/doctors/' . $doctor['image']) ?>"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <div
                            style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #cbd5e1;">
                            <i class="fas fa-user-md"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="flex-grow: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <h1 style="margin: 0 0 0.5rem 0; font-size: 1.8rem;"><?= esc($doctor['name']) ?></h1>
                            <div
                                style="color: var(--primary); font-weight: 500; margin-bottom: 1rem; font-size: 1.1rem;">
                                <?= esc($doctor['specialty']) ?>
                            </div>
                        </div>
                        <div style="text-align: left;">
                            <div style="font-size: 1.5rem; color: #f59e0b; font-weight: bold;">
                                <i class="fas fa-star"></i> <?= esc($doctor['rating']) ?>
                            </div>
                            <div style="font-size: 0.9rem; color: var(--text-muted);">تقييم عام</div>
                        </div>
                    </div>

                    <p style="color: var(--text-main); line-height: 1.7; margin-bottom: 1.5rem;">
                        <?= esc($doctor['bio']) ?>
                    </p>

                    <div style="display: flex; gap: 2rem; border-top: 1px solid #e5e7eb; padding-top: 1.5rem;">
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.25rem;">سنوات
                                الخبرة</div>
                            <div style="font-weight: bold; font-size: 1.1rem;"><?= esc($doctor['experience_years']) ?>
                                سنوات</div>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.25rem;">مدة الجلسة
                            </div>
                            <div style="font-weight: bold; font-size: 1.1rem;"><?= esc($doctor['session_duration']) ?>
                                دقيقة</div>
                        </div>
                        <div>
                            <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.25rem;">سعر الكشف
                            </div>
                            <div style="font-weight: bold; font-size: 1.1rem; color: var(--success);">
                                <?= esc($doctor['consultation_price']) ?> د.ل
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services -->
            <div class="card" style="margin-bottom: 2rem;">
                <h3
                    style="margin-top: 0; margin-bottom: 1.5rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 1rem;">
                    الخدمات العلاجية</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                    <?php
                    $services = explode(',', $doctor['services_offered']);
                    foreach ($services as $service):
                        if (trim($service) == '')
                            continue;
                        ?>
                        <span
                            style="background: #f0f9ff; color: var(--primary-dark); padding: 0.5rem 1rem; border-radius: 2rem; font-size: 0.95rem; border: 1px solid #bae6fd;">
                            <i class="fas fa-check" style="margin-left: 0.5rem; font-size: 0.8rem;"></i>
                            <?= trim($service) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Reviews Placeholder -->
            <div class="card">
                <h3
                    style="margin-top: 0; margin-bottom: 1.5rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 1rem;">
                    آراء المرضى</h3>
                <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                    <p>لا توجد تقييمات مكتوبة بعد.</p>
                </div>
            </div>
        </div>

        <!-- Sidebar / Booking Action -->
        <div>
            <div class="card" style="position: sticky; top: 100px;">
                <h3 style="margin-top: 0; margin-bottom: 1.5rem;">أوقات العمل</h3>

                <!-- Schedule Display -->
                <div style="margin-bottom: 2rem;">
                    <?php if (empty($scheduleMap)): ?>
                        <p style="text-align: center; color: var(--text-muted);">جدول العمل غير متوفر حالياً.</p>
                    <?php else: ?>
                        <?php foreach ($daysEnglish as $dayEn): ?>
                            <?php
                            $dayAr = $daysArabic[$dayEn];
                            $sch = $scheduleMap[$dayEn] ?? null;
                            ?>
                            <div
                                style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #f3f4f6;">
                                <span><?= $dayAr ?></span>
                                <span style="font-weight: bold;">
                                    <?php if ($sch): ?>
                                        <?= date('H:i', strtotime($sch['start_time'])) ?> -
                                        <?= date('H:i', strtotime($sch['end_time'])) ?>
                                    <?php else: ?>
                                        <span style="color: #ef4444; font-size: 0.9rem;">مغلق</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <a href="<?= base_url('patient/book?doctor_id=' . $doctor['id']) ?>" class="btn btn-primary"
                    style="width: 100%; text-align: center; font-size: 1.1rem; padding: 1rem;">
                    احجز موعد الآن
                </a>

                <?php if (!session()->get('isLoggedIn')): ?>
                    <div style="margin-top: 1rem; text-align: center; font-size: 0.9rem; color: var(--text-muted);">
                        يجب عليك <a href="<?= base_url('login') ?>" style="color: var(--primary);">تسجيل الدخول</a> أولاً
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>