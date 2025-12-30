<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>الرئيسية<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section style="background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%); padding: 5rem 0;">
    <div class="container" style="display: flex; align-items: center; gap: 4rem;">
        <div style="flex: 1;">
            <h1 class="fade-in"
                style="font-size: 3.5rem; color: var(--text-main); line-height: 1.2; margin-bottom: 1.5rem;">
                رعايتك الصحية <br> <span style="color: var(--primary);">في أيدٍ أمينة</span>
            </h1>
            <p class="fade-in"
                style="font-size: 1.25rem; color: var(--text-muted); margin-bottom: 2.5rem; max-width: 500px;">
                نوفر لك ولعائلك أفضل الخدمات الطبية مع نخبة من الاستشاريين في مختلف التخصصات. احجز موعدك الآن بكل سهولة.
            </p>
            <div class="fade-in" style="display: flex; gap: 1rem;">
                <a href="<?= base_url('patient/book') ?>" class="btn btn-primary"
                    style="padding: 1rem 2rem; font-size: 1.1rem;">
                    احجز موعد الآن
                </a>
                <a href="<?= base_url('doctors') ?>" class="btn btn-secondary"
                    style="padding: 1rem 2rem; font-size: 1.1rem;">
                    تعرف على الأطباء
                </a>
            </div>
        </div>
        <div class="fade-in" style="flex: 1; text-align: left;">
            <!-- Placeholder for Hero Image -->
            <img src="https://img.freepik.com/free-vector/doctors-concept-illustration_114360-1515.jpg?w=800"
                alt="Medical Team"
                style="width: 100%; max-width: 600px; border-radius: 20px; box-shadow: var(--shadow-xl);">
        </div>
    </div>
</section>

<!-- About Brief -->
<section style="padding: 4rem 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">لماذا تختار عيادتي؟</h2>
        <p style="color: var(--text-muted); max-width: 700px; margin: 0 auto 3rem auto;">
            نسعى لتقديم تجربة علاجية متكاملة تجمع بين الخبرة الطبية والتقنيات الحديثة في بيئة مريحة.
        </p>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
            <div class="card" style="text-align: center;">
                <div
                    style="width: 60px; height: 60px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto; font-size: 1.5rem;">
                    <i class="fas fa-user-md"></i>
                </div>
                <h3>أطباء متخصصون</h3>
                <p style="color: var(--text-muted);">فريق طبي ذو خبرة وكفاءة عالية.</p>
            </div>
            <div class="card" style="text-align: center;">
                <div
                    style="width: 60px; height: 60px; background: #fef3c7; color: var(--warning); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto; font-size: 1.5rem;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>حجز فوري</h3>
                <p style="color: var(--text-muted);">نظام حجز مواعيد سهل وسريع.</p>
            </div>
            <div class="card" style="text-align: center;">
                <div
                    style="width: 60px; height: 60px; background: #dcfce7; color: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto; font-size: 1.5rem;">
                    <i class="fas fa-microscope"></i>
                </div>
                <h3>تقنيات حديثة</h3>
                <p style="color: var(--text-muted);">أحدث الأجهزة للتشخيص والعلاج.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Doctors -->
<section style="padding: 4rem 0; background-color: #f8fafc;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
            <div>
                <h2 style="font-size: 2.5rem; margin-bottom: 0.5rem;">نخبة من الأطباء</h2>
                <p style="color: var(--text-muted);">تعرف على فريقنا الطبي المتميز</p>
            </div>
            <a href="<?= base_url('doctors') ?>" style="color: var(--primary); font-weight: bold;">عرض الجميع &larr;</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <?php foreach (array_slice($doctors, 0, 3) as $doctor): ?>
                <div class="card" style="padding: 0; overflow: hidden; transition: transform 0.3s ease;">
                    <!-- Doctor Image Placeholder -->
                    <div
                        style="height: 200px; background-color: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #cbd5e1; font-size: 3rem;">
                        <?php if (!empty($doctor['image'])): ?>
                            <img src="<?= (strpos($doctor['image'], 'http') === 0) ? $doctor['image'] : base_url('uploads/doctors/' . $doctor['image']) ?>"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-user-md"></i>
                        <?php endif; ?>
                    </div>
                    <div style="padding: 1.5rem;">
                        <div style="color: var(--primary); font-size: 0.9rem; margin-bottom: 0.5rem;">
                            <?= esc($doctor['specialty']) ?>
                        </div>
                        <h3 style="margin: 0 0 0.5rem 0; font-size: 1.25rem;"><a
                                href="<?= base_url('doctor/' . $doctor['id']) ?>"><?= esc($doctor['name']) ?></a></h3>
                        <div style="color: #f59e0b; font-size: 0.9rem; margin-bottom: 1rem;">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <i class="<?= $i < round($doctor['rating']) ? 'fas' : 'far' ?> fa-star"></i>
                            <?php endfor; ?>
                            <span
                                style="color: var(--text-muted); margin-right: 0.5rem;">(<?= esc($doctor['rating']) ?>)</span>
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="<?= base_url('doctor/' . $doctor['id']) ?>" class="btn btn-secondary"
                                style="flex: 1; text-align: center;">عرض الملف</a>
                            <a href="<?= base_url('patient/book?doctor_id=' . $doctor['id']) ?>" class="btn btn-primary"
                                style="flex: 1; text-align: center;">احجز</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Services / Specialties Carousel -->
<section style="padding: 4rem 0;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 2.5rem; margin: 0;">خدماتنا وتخصصاتنا</h2>
            <div style="display: flex; gap: 0.5rem;">
                <button onclick="scrollSpecialties('right')" class="btn btn-secondary"
                    style="border-radius: 50%; width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;"><i
                        class="fas fa-chevron-right"></i></button>
                <button onclick="scrollSpecialties('left')" class="btn btn-secondary"
                    style="border-radius: 50%; width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;"><i
                        class="fas fa-chevron-left"></i></button>
            </div>
        </div>

        <div id="specialties-container"
            style="display: flex; gap: 1.5rem; overflow-x: auto; scroll-behavior: smooth; padding-bottom: 1rem; scroll-snap-type: x mandatory;">
            <?php foreach ($specialties as $specialty): ?>
                <a href="<?= base_url('doctors?specialty=' . $specialty['id']) ?>" class="card"
                    style="min-width: 250px; scroll-snap-align: start; display: flex; flex-direction: column; align-items: center; gap: 1rem; text-align: center; color: var(--text-main); text-decoration: none; border: 1px solid #e5e7eb; transition: border-color 0.2s;">
                    <div
                        style="width: 60px; height: 60px; background: var(--primary-light); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="fas <?= esc($specialty['icon']) ?>"></i>
                    </div>
                    <h4 style="margin: 0; font-size: 1.2rem;"><?= esc($specialty['name']) ?></h4>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    function scrollSpecialties(direction) {
        const container = document.getElementById('specialties-container');
        const scrollAmount = 300;
        if (direction === 'left') {
            container.scrollLeft -= scrollAmount;
        } else {
            container.scrollLeft += scrollAmount;
        }
    }
</script>

<!-- Footer Pre-Section -->
<section style="background-color: var(--primary); color: white; padding: 4rem 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 1rem;">هل تبحث عن رعاية طبية فورية؟</h2>
        <p style="margin-bottom: 2rem; opacity: 0.9;">سجل دخولك الآن واستفد من خدماتنا الإلكترونية لحجز المواعيد ومتابعة
            حالتك.</p>
        <div style="display: flex; justify-content: center; gap: 1rem;">
            <a href="<?= base_url('register') ?>"
                style="background: white; color: var(--primary); padding: 0.75rem 2rem; border-radius: 0.5rem; font-weight: bold; text-decoration: none;">انشئ
                حساب مجاني</a>
            <a href="<?= base_url('contact') ?>"
                style="background: transparent; color: white; border: 1px solid white; padding: 0.75rem 2rem; border-radius: 0.5rem; font-weight: bold; text-decoration: none;">تواصل
                معنا</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>