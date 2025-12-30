<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>حول المنصة<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero / Intro -->
<section style="background-color: var(--bg-body); padding: 5rem 0;">
    <div class="container" style="text-align: center; max-width: 800px;">
        <h1 style="font-size: 3rem; color: var(--primary-dark); margin-bottom: 2rem;">حول عيادتي</h1>
        <p style="font-size: 1.25rem; color: var(--text-muted); line-height: 1.8;">
            منصة "عيادتي" هي نظام طبي متكامل يهدف إلى تسهيل الوصول إلى الرعاية الصحية المتميزة. نحن نجمع بين نخبة من
            الأطباء الاستشاريين وأحدث التقنيات لنقدم لك تجربة علاجية سلسة وآمنة، بدءاً من حجز الموعد وحتى متابعة العلاج.
        </p>
    </div>
</section>

<!-- Values/Mission -->
<section style="padding: 4rem 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
            <div class="card" style="text-align: center; padding: 3rem 1.5rem;">
                <i class="fas fa-bullseye" style="font-size: 3rem; color: var(--accent); margin-bottom: 1.5rem;"></i>
                <h3 style="margin-bottom: 1rem;">رؤيتنا</h3>
                <p style="color: var(--text-muted);">أن نكون الخيار الأول للرعاية الصحية الرقمية والميدانية في المنطقة.
                </p>
            </div>
            <div class="card" style="text-align: center; padding: 3rem 1.5rem;">
                <i class="fas fa-heart" style="font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem;"></i>
                <h3 style="margin-bottom: 1rem;">رسالتنا</h3>
                <p style="color: var(--text-muted);">تقديم خدمات طبية إنسانية بجودة عالية، مع التركيز على راحة المريض
                    وخصوصيته.</p>
            </div>
            <div class="card" style="text-align: center; padding: 3rem 1.5rem;">
                <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--success); margin-bottom: 1.5rem;"></i>
                <h3 style="margin-bottom: 1rem;">قيمنا</h3>
                <p style="color: var(--text-muted);">الأمانة، المهنية، الابتكار، والمسؤولية المجتمعية.</p>
            </div>
        </div>
    </div>
</section>

<!-- Certifications -->
<section style="background-color: #f0fdf4; padding: 5rem 0;">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem;">الاعتمادات والتراخيص</h2>

        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 4rem; align-items: center;">
            <div style="text-align: center;">
                <i class="fas fa-certificate" style="font-size: 5rem; color: #15803d; margin-bottom: 1rem;"></i>
                <h4 style="font-size: 1.2rem;">ISO 9001:2015</h4>
                <p style="color: var(--text-muted);">نظام إدارة الجودة</p>
            </div>
            <div style="text-align: center;">
                <i class="fas fa-file-medical-alt" style="font-size: 5rem; color: #15803d; margin-bottom: 1rem;"></i>
                <h4 style="font-size: 1.2rem;">ترخيص وزارة الصحة</h4>
                <p style="color: var(--text-muted);">رقم الترخيص: 12345-2024</p>
            </div>
            <div style="text-align: center;">
                <i class="fas fa-award" style="font-size: 5rem; color: #15803d; margin-bottom: 1rem;"></i>
                <h4 style="font-size: 1.2rem;">اعتماد JCI</h4>
                <p style="color: var(--text-muted);">اللجنة الدولية المشتركة</p>
            </div>
        </div>
    </div>
</section>

<!-- Success Stories / Operations -->
<section style="padding: 5rem 0;">
    <div class="container">
        <h2
            style="font-size: 2.5rem; margin-bottom: 3rem; text-align: right; border-right: 5px solid var(--primary); padding-right: 1.5rem;">
            أحدث الإنجازات والعمليات الناجحة</h2>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <div class="card" style="display: flex; gap: 1.5rem;">
                <div
                    style="min-width: 100px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--primary-light); border-radius: 0.5rem;">
                    <span style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">15</span>
                    <span style="font-size: 0.9rem;">ديسمبر</span>
                </div>
                <div>
                    <h3 style="margin-top: 0;">جراحة قلب مفتوح ناجحة</h3>
                    <p style="color: var(--text-muted); margin-bottom: 0.5rem;">
                        بقيادة د. سارة أحمد، تم إجراء عملية قلب مفتوح ناجحة لمريض يبلغ من العمر 60 عاماً، تكللت بالنجاح
                        التام والمريض بصحة جيدة.
                    </p>
                    <span style="font-size: 0.9rem; color: var(--primary); font-weight: bold;">قسم القلب</span>
                </div>
            </div>

            <div class="card" style="display: flex; gap: 1.5rem;">
                <div
                    style="min-width: 100px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--primary-light); border-radius: 0.5rem;">
                    <span style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">10</span>
                    <span style="font-size: 0.9rem;">نوفمبر</span>
                </div>
                <div>
                    <h3 style="margin-top: 0;">زراعة مفصل ركبة بتقنية الروبوت</h3>
                    <p style="color: var(--text-muted); margin-bottom: 0.5rem;">
                        نجاح أول عملية زراعة مفصل باستخدام الروبوت الجراحي في العيادة، مما ساهم في سرعة تعافي المريض
                        وخروجه في أقل من 24 ساعة.
                    </p>
                    <span style="font-size: 0.9rem; color: var(--primary); font-weight: bold;">قسم العظام</span>
                </div>
            </div>

            <div class="card" style="display: flex; gap: 1.5rem;">
                <div
                    style="min-width: 100px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--primary-light); border-radius: 0.5rem;">
                    <span style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">05</span>
                    <span style="font-size: 0.9rem;">نوفمبر</span>
                </div>
                <div>
                    <h3 style="margin-top: 0;">حملة صحة الفم المدرسية</h3>
                    <p style="color: var(--text-muted); margin-bottom: 0.5rem;">
                        فحص أكثر من 500 طالب وطالبة ضمن مبادرة العيادة المجتمعية للتوعية بصحة الأسنان.
                    </p>
                    <span style="font-size: 0.9rem; color: var(--primary); font-weight: bold;">قسم الأسنان</span>
                </div>
            </div>

            <div class="card" style="display: flex; gap: 1.5rem;">
                <div
                    style="min-width: 100px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--primary-light); border-radius: 0.5rem;">
                    <span style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">28</span>
                    <span style="font-size: 0.9rem;">أكتوبر</span>
                </div>
                <div>
                    <h3 style="margin-top: 0;">عمليات تصحيح النظر بالليزر</h3>
                    <p style="color: var(--text-muted); margin-bottom: 0.5rem;">
                        إتمام 100 عملية تصحيح نظر ناجحة باستخدام أحدث تقنيات الفيمتو ليزك خلال شهر أكتوبر.
                    </p>
                    <span style="font-size: 0.9rem; color: var(--primary); font-weight: bold;">قسم العيون</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>