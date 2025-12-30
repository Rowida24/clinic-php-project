<?= $this->extend('layouts/doctor_layout') ?>

<?= $this->section('content') ?>

<div class="container">
    <h1 class="text-xl" style="font-size: 1.8rem; margin-bottom: 2rem;">إدارة جدول العمل</h1>
    
    <div class="card">
        <form action="<?= base_url('doctor/schedule/update') ?>" method="post">
            
            <div style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid #e5e7eb;">
                <label style="display: block; font-weight: bold; margin-bottom: 0.5rem; color: var(--text-color);">
                    <i class="fas fa-hourglass-half"></i> مدة الموعد (بالدقائق)
                </label>
                <p class="text-gray" style="font-size: 0.9rem; margin-bottom: 1rem;">حدد المدة الزمنية لكل موعد. سيتم تقسيم جدولك بناءً على هذه المدة.</p>
                <input type="number" name="session_duration" value="<?= esc($doctor['session_duration']) ?>" min="10" max="120" step="5" 
                    style="padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; width: 100px;">
                <span class="text-gray" style="margin-right: 0.5rem;">دقيقة</span>
            </div>
            
            <h3 style="margin-bottom: 1.5rem;">أيام وساعات العمل</h3>
            
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 150px;">اليوم</th>
                            <th>الحالة</th>
                            <th>من الساعة</th>
                            <th>إلى الساعة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($days as $englishDay => $arabicDay): 
                            $sch = $scheduleMap[$englishDay] ?? null;
                            $isActive = $sch ? $sch['is_available'] : 0;
                            $startTime = $sch ? $sch['start_time'] : '09:00';
                            $endTime = $sch ? $sch['end_time'] : '17:00';
                        ?>
                        <tr>
                            <td style="font-weight: bold;">
                                <?= $arabicDay ?>
                                <input type="hidden" name="days[]" value="<?= $englishDay ?>">
                            </td>
                            <td>
                                <label class="switch" style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                    <input type="checkbox" name="active_days[]" value="<?= $englishDay ?>" <?= $isActive ? 'checked' : '' ?> 
                                        style="width: 1.2rem; height: 1.2rem;">
                                    <span style="<?= $isActive ? 'color: var(--primary-color); font-weight: bold;' : 'color: #9ca3af;' ?>">
                                        <?= $isActive ? 'متاح' : 'مغلق' ?>
                                    </span>
                                </label>
                            </td>
                            <td>
                                <input type="time" name="start_time[<?= $englishDay ?>]" value="<?= date('H:i', strtotime($startTime)) ?>" 
                                    style="padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
                            </td>
                            <td>
                                <input type="time" name="end_time[<?= $englishDay ?>]" value="<?= date('H:i', strtotime($endTime)) ?>"
                                    style="padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 2rem; text-align: left;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">
                    <i class="fas fa-save" style="margin-left: 0.5rem;"></i> حفظ التغييرات
                </button>
            </div>
            
        </form>
    </div>
</div>

<?= $this->endSection() ?>
