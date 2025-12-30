<?= $this->extend('layouts/patient_layout') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div style="margin-bottom: 2rem;">
    <h1 class="text-xl" style="font-size: 1.8rem; margin-bottom: 0.5rem;">الاشعارات</h1>
    <p class="text-gray">اشعارات النظام وحالة الحجوزات</p>
</div>

<!-- List -->
<div class="card" style="padding: 0; overflow: hidden;">
    <?php if (empty($notifications)): ?>
        <p style="text-align: center; color: #6b7280; padding: 2rem;">لا توجد اشعارات جديدة.</p>
    <?php else: ?>
        <div style="display: flex; flex-direction: column;">
            <?php foreach ($notifications as $index => $notification): ?>
                <?php
                $bgColor = '#fff'; // Default
                $icon = 'fa-info-circle';
                $color = '#6b7280';
                $borderLeft = 'transparent';

                if ($notification['type'] == 'confirmation') {
                    $color = '#059669'; // Green
                    $icon = 'fa-check-circle';
                    $borderLeft = '#059669';
                    $bgColor = '#ecfdf5';
                } elseif ($notification['type'] == 'reschedule') {
                    $color = '#d97706'; // Orange
                    $icon = 'fa-clock';
                    $borderLeft = '#d97706';
                    $bgColor = '#fff7ed';
                } elseif ($notification['type'] == 'cancellation') {
                    $color = '#dc2626'; // Red
                    $icon = 'fa-times-circle';
                    $borderLeft = '#dc2626';
                    $bgColor = '#fef2f2';
                }

                // Add separator line except for last one
                $borderBottom = ($index < count($notifications) - 1) ? '1px solid #f3f4f6' : 'none';
                ?>
                <div
                    style="padding: 1.5rem; border-bottom: <?= $borderBottom ?>; display: flex; gap: 1rem; align-items: start; transition: background-color 0.2s; border-right: 4px solid <?= $borderLeft ?>; background-color: <?= $bgColor ?>;">
                    <div style="font-size: 1.5rem; color: <?= $color ?>; margin-top: 0.25rem;">
                        <i class="fas <?= $icon ?>"></i>
                    </div>
                    <div style="flex-grow: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <h4 style="margin: 0; font-size: 1.1rem; color: #1f2937;"><?= esc($notification['title']) ?></h4>
                            <small style="color: #6b7280;">
                                <?= date('d M Y - H:i', strtotime($notification['created_at'])) ?>
                            </small>
                        </div>
                        <p style="margin: 0; color: #4b5563; line-height: 1.5;"><?= esc($notification['message']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>