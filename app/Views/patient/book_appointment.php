<?= $this->extend('layouts/patient_layout') ?>

<?= $this->section('content') ?>

<style>
    /* Mimic Auth styles for this page */
    .book-wrapper {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-card {
        width: 100%;
        max-width: 500px;
        background: white;
        padding: 2.5rem;
        border-radius: 1rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
    }

    .book-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .book-title {
        color: #1f2937;
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .book-subtitle {
        color: #6b7280;
    }
</style>

<div class="book-wrapper">
    <div class="book-card fade-in">
        <div class="book-header">
            <h2 class="book-title">حجز موعد جديد</h2>
            <p class="book-subtitle">اختر التخصص والدكتور المناسب لك</p>
        </div>

        <form action="<?= base_url('patient/book') ?>" method="post">
            <?= csrf_field() ?>

            <!-- 1. Select Specialty -->
            <div style="margin-bottom: 1.5rem;">
                <label class="form-label"
                    style="display: block; margin-bottom: 0.5rem; font-weight: bold;">التخصص</label>
                <select name="specialty_id" id="specialty" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;" required
                    onchange="filterDoctors()">
                    <option value="">اختر التخصص...</option>
                    <?php foreach ($specialties as $specialty): ?>
                        <option value="<?= $specialty['id'] ?>"><?= esc($specialty['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 2. Select Doctor -->
            <div style="margin-bottom: 1.5rem;">
                <label class="form-label"
                    style="display: block; margin-bottom: 0.5rem; font-weight: bold;">الدكتور</label>
                <select name="doctor_id" id="doctor" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;" required
                    onchange="showSchedule()">
                    <option value="">اختر الدكتور...</option>
                    <?php foreach ($doctors as $doctor): ?>
                        <option value="<?= $doctor['id'] ?>" data-specialty="<?= $doctor['specialty_id'] ?>">
                            <?= esc($doctor['name']) ?> (<?= esc($doctor['specialty'] ?? '') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 3. View Schedule -->
            <div id="schedule-display"
                style="display: none; margin-bottom: 1.5rem; background: #f9fafb; padding: 1rem; border-radius: 0.5rem;">
                <h4 style="margin-top: 0; font-size: 1rem;">أوقات الدوام:</h4>
                <p style="font-size: 0.9rem; color: #4b5563;">
                    الأحد - الخميس: 9:00 ص - 5:00 م
                </p>
            </div>

            <!-- 4. Date and Time -->
            <div style="margin-bottom: 1.5rem;">
                <label class="form-label"
                    style="display: block; margin-bottom: 0.5rem; font-weight: bold;">التاريخ</label>
                <input type="date" name="date" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;" required
                    min="<?= date('Y-m-d') ?>">
            </div>

            <div style="margin-bottom: 2rem;">
                <label class="form-label"
                    style="display: block; margin-bottom: 0.5rem; font-weight: bold;">الوقت</label>
                <input type="time" name="time" class="form-control"
                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;" required>
            </div>

            <button type="submit" class="btn btn-primary"
                style="width: 100%; padding: 0.75rem 1.5rem; border-radius: 0.5rem; background-color: #2563eb; color: white; border: none; font-weight: 600; cursor: pointer;">
                تأكيد الحجز
            </button>
        </form>
    </div>
</div>

<script>
    function filterDoctors() {
        const specialtyId = document.getElementById('specialty').value;
        const doctorSelect = document.getElementById('doctor');
        const options = doctorSelect.querySelectorAll('option');

        doctorSelect.value = ""; // Reset selection

        options.forEach(option => {
            if (option.value === "") return; // Skip placeholder

            if (specialtyId === "" || option.dataset.specialty == specialtyId) {
                option.style.display = "block";
            } else {
                option.style.display = "none";
            }
        });
    }

    function showSchedule() {
        const doctorId = document.getElementById('doctor').value;
        const scheduleDiv = document.getElementById('schedule-display');

        if (doctorId) {
            scheduleDiv.style.display = 'block';
        } else {
            scheduleDiv.style.display = 'none';
        }
    }
</script>

<?= $this->endSection() ?>