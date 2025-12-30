<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<h1 class="text-xl" style="font-size: 2rem; margin-bottom: 3rem; text-align: center; color: var(--primary-color);">لوحة
    المعلومات</h1>

<div
    style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 2.5rem; margin-bottom: 2rem; justify-content: center; max-width: 900px; margin-left: auto; margin-right: auto;">

    <!-- Patients Stats -->
    <a href="<?= base_url('admin/patients') ?>" class="card"
        style="text-decoration: none; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 3rem; background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease;"
        onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
        <div
            style="width: 80px; height: 80px; border-radius: 50%; background-color: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 1.5rem; color: #34d399;">
            <i class="fas fa-users"></i>
        </div>
        <div style="font-size: 3.5rem; font-weight: 800; margin-bottom: 0.5rem;"><?= $patients_count ?></div>
        <div style="font-size: 1.25rem; font-weight: 500; opacity: 0.9;">عدد المرضى</div>
    </a>

    <!-- Doctors Stats -->
    <a href="<?= base_url('admin/doctors') ?>" class="card"
        style="text-decoration: none; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 3rem; background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease;"
        onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
        <div
            style="width: 80px; height: 80px; border-radius: 50%; background-color: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 1.5rem; color: #38bdf8;">
            <i class="fas fa-user-md"></i>
        </div>
        <div style="font-size: 3.5rem; font-weight: 800; margin-bottom: 0.5rem;"><?= $doctors_count ?></div>
        <div style="font-size: 1.25rem; font-weight: 500; opacity: 0.9;">عدد الأطباء</div>
    </a>

    <!-- Today's Appointments -->
    <a href="<?= base_url('admin/appointments') ?>" class="card"
        style="text-decoration: none; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 3rem; background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease;"
        onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
        <div
            style="width: 80px; height: 80px; border-radius: 50%; background-color: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 1.5rem; color: #fbbf24;">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div style="font-size: 3.5rem; font-weight: 800; margin-bottom: 0.5rem;"><?= $today_appointments ?></div>
        <div style="font-size: 1.25rem; font-weight: 500; opacity: 0.9;">مواعيد اليوم</div>
    </a>

    <!-- Monthly Appointments -->
    <a href="<?= base_url('admin/appointments') ?>" class="card"
        style="text-decoration: none; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 3rem; background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease;"
        onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
        <div
            style="width: 80px; height: 80px; border-radius: 50%; background-color: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 1.5rem; color: #a78bfa;">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div style="font-size: 3.5rem; font-weight: 800; margin-bottom: 0.5rem;"><?= $month_appointments ?></div>
        <div style="font-size: 1.25rem; font-weight: 500; opacity: 0.9;">حجوزات هذا الشهر</div>
    </a>
</div>

<?= $this->endSection() ?>