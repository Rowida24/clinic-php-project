<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>تواصل معنا<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header Section -->
<div style="background-color: var(--primary-light); padding: 3rem 0; margin-bottom: 3rem;">
    <div class="container" style="text-align: center;">
        <h1 style="font-size: 2.5rem; color: var(--text-main); margin-bottom: 1rem;">تواصل معنا</h1>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">
            نحن هنا للإجابة على استفساراتك. لا تتردد في التواصل معنا لحجز موعد أو تقديم اقتراح.
        </p>
    </div>
</div>

<div class="container" style="margin-bottom: 4rem;">

    <?php if (session()->getFlashdata('success')): ?>
        <div
            style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; text-align: center;">
            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; align-items: start;">

        <!-- Contact Form -->
        <div class="card">
            <h2 style="margin-top: 0; margin-bottom: 1.5rem; color: var(--primary);">أرسل لنا رسالة</h2>
            <form action="<?= base_url('contact/send') ?>" method="post">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الاسم الكامل</label>
                    <input type="text" name="name" required placeholder="أدخل اسمك الكامل"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">البريد
                            الإلكتروني</label>
                        <input type="email" name="email" required placeholder="example@email.com"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">رقم الهاتف</label>
                        <input type="tel" name="phone" required placeholder="09xxxxxxxx"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">نوع الاستفسار</label>
                    <select name="type" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; background-color: white;">
                        <option value="">اختر نوع الاستفسار...</option>
                        <option value="appointment">حجز موعد</option>
                        <option value="inquiry">استفسار عام</option>
                        <option value="complaint">شكوى</option>
                        <option value="suggestion">اقتراح</option>
                    </select>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الرسالة</label>
                    <textarea name="message" rows="5" required placeholder="اكتب رسالتك هنا..."
                        style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; resize: vertical;"></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                    <i class="fas fa-paper-plane" style="margin-left: 0.5rem;"></i> إرسال الرسالة
                </button>
            </form>
        </div>

        <!-- Info Card -->
        <div>
            <div class="card" style="background-color: var(--primary); color: white; margin-bottom: 2rem;">
                <h3
                    style="margin-top: 0; margin-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 1rem;">
                    معلومات الاتصال</h3>

                <div style="margin-bottom: 1.5rem; display: flex; align-items: start; gap: 1rem;">
                    <i class="fas fa-phone-alt" style="margin-top: 0.25rem;"></i>
                    <div>
                        <div style="font-weight: bold; margin-bottom: 0.25rem;">رقم الهاتف</div>
                        <div style="opacity: 0.9;">+218 91 123 4567</div>
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem; display: flex; align-items: start; gap: 1rem;">
                    <i class="fas fa-envelope" style="margin-top: 0.25rem;"></i>
                    <div>
                        <div style="font-weight: bold; margin-bottom: 0.25rem;">البريد الإلكتروني</div>
                        <div style="opacity: 0.9;">info@clinic.com</div>
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem; display: flex; align-items: start; gap: 1rem;">
                    <i class="fas fa-map-marker-alt" style="margin-top: 0.25rem;"></i>
                    <div>
                        <div style="font-weight: bold; margin-bottom: 0.25rem;">العنوان</div>
                        <div style="opacity: 0.9;">طرابلس، شارع عمر المختار، برج الفاتح</div>
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem; display: flex; align-items: start; gap: 1rem;">
                    <i class="fas fa-clock" style="margin-top: 0.25rem;"></i>
                    <div>
                        <div style="font-weight: bold; margin-bottom: 0.25rem;">ساعات العمل</div>
                        <div style="opacity: 0.9;">السبت - الخميس: 9:00 ص - 9:00 م</div>
                        <div style="opacity: 0.9;">الجمعة: مغلق</div>
                    </div>
                </div>

                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.2);">
                    <div style="font-weight: bold; margin-bottom: 1rem;">تابعنا على</div>
                    <div style="display: flex; gap: 1rem;">
                        <a href="#" style="color: white; font-size: 1.5rem; transition: opacity 0.2s;"><i
                                class="fab fa-facebook"></i></a>
                        <a href="#" style="color: white; font-size: 1.5rem; transition: opacity 0.2s;"><i
                                class="fab fa-whatsapp"></i></a>
                        <a href="#" style="color: white; font-size: 1.5rem; transition: opacity 0.2s;"><i
                                class="fab fa-instagram"></i></a>
                        <a href="#" style="color: white; font-size: 1.5rem; transition: opacity 0.2s;"><i
                                class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>

            <!-- Map Placeholder -->
            <!-- Google Map -->
            <div class="card" style="padding: 0; overflow: hidden; height: 300px; position: relative;">
                <iframe
                    src="https://maps.google.com/maps?q=Tripoli+Tower,+Omar+Al+Mukhtar+St,+Tripoli&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div style="margin-top: 4rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--text-main);">الأسئلة الشائعة</h2>

        <div style="max-width: 800px; margin: 0 auto;">

            <div class="card" style="margin-bottom: 1rem; cursor: pointer;"
                onclick="this.querySelector('.faq-answer').style.display = this.querySelector('.faq-answer').style.display === 'none' ? 'block' : 'none';">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; font-weight: bold; color: var(--primary);">
                    <span>كيف يمكنني حجز موعد؟</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer"
                    style="display: none; margin-top: 1rem; color: var(--text-muted); padding-top: 1rem; border-top: 1px solid #f3f4f6;">
                    يمكنك حجز موعد بسهولة عن طريق <a href="<?= base_url('register') ?>">إنشاء حساب</a> وتسجيل الدخول
                    كمريض، ثم اختيار الطبيب المناسب والوقت المتاح.
                </div>
            </div>

            <div class="card" style="margin-bottom: 1rem; cursor: pointer;"
                onclick="this.querySelector('.faq-answer').style.display = this.querySelector('.faq-answer').style.display === 'none' ? 'block' : 'none';">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; font-weight: bold; color: var(--primary);">
                    <span>هل تقبلون جميع شركات التأمين؟</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer"
                    style="display: none; margin-top: 1rem; color: var(--text-muted); padding-top: 1rem; border-top: 1px solid #f3f4f6;">
                    نقبل معظم شركات التأمين المحلية. يرجى التواصل معنا عبر الهاتف أو زيارتنا للتأكد من تغطية تأمينك.
                </div>
            </div>

            <div class="card" style="margin-bottom: 1rem; cursor: pointer;"
                onclick="this.querySelector('.faq-answer').style.display = this.querySelector('.faq-answer').style.display === 'none' ? 'block' : 'none';">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; font-weight: bold; color: var(--primary);">
                    <span>ما هي ساعات عمل العيادة في العطلات؟</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer"
                    style="display: none; margin-top: 1rem; color: var(--text-muted); padding-top: 1rem; border-top: 1px solid #f3f4f6;">
                    نعمل بشكل اعتيادي من السبت إلى الخميس. قد تختلف الساعات في العطلات الرسمية، ويتم الإعلان عن ذلك في
                    صفحتنا على وسائل التواصل.
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>