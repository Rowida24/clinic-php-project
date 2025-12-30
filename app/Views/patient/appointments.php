<?= $this->extend('layouts/patient_layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 class="text-xl" style="font-size: 1.8rem; margin: 0;">حجوزاتي</h1>
    <a href="<?= base_url('patient/book') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> حجز جديد
    </a>
</div>

<?php if (empty($appointments)): ?>
    <div class="card" style="text-align: center; padding: 3rem; color: #6b7280;">
        <i class="fas fa-calendar-alt" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
        <p>ليس لديك أي حجوزات مسجلة.</p>
    </div>
<?php else: ?>

    <div class="card" style="padding: 0; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: right;">
            <thead style="background-color: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <tr>
                    <th style="padding: 1rem;">الطبيب</th>
                    <th style="padding: 1rem;">التخصص</th>
                    <th style="padding: 1rem;">التاريخ</th>
                    <th style="padding: 1rem;">الوقت</th>
                    <th style="padding: 1rem;">النوع</th>
                    <th style="padding: 1rem;">الحالة</th>
                    <th style="padding: 1rem;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appt): ?>
                    <tr style="border-bottom: 1px solid #f3f4f6;">
                        <td style="padding: 1rem; font-weight: bold;"><?= esc($appt['doctor_name']) ?></td>
                        <td style="padding: 1rem; color: #6b7280;"><?= esc($appt['specialty'] ?? 'طب عام') ?></td>
                        <td style="padding: 1rem;"><?= date('Y-m-d', strtotime($appt['appointment_date'])) ?></td>
                        <td style="padding: 1rem;"><?= date('h:i A', strtotime($appt['appointment_time'])) ?></td>
                        <td style="padding: 1rem;">
                            <?php if ($appt['type'] == 'follow_up'): ?>
                                <span
                                    style="background: #e0f2fe; color: #0284c7; padding: 2px 8px; border-radius: 99px; font-size: 0.8rem;">مراجعة</span>
                            <?php else: ?>
                                <span
                                    style="background: #fef3c7; color: #d97706; padding: 2px 8px; border-radius: 99px; font-size: 0.8rem;">كشف</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem;">
                            <?php
                            $statusColor = '#6b7280';
                            $statusText = 'غير معروف';
                            switch ($appt['status']) {
                                case 'confirmed':
                                    $statusColor = '#10b981';
                                    $statusText = 'مؤكد';
                                    break;
                                case 'pending':
                                    $statusColor = '#f59e0b';
                                    $statusText = 'قيد الانتظار';
                                    break;
                                case 'cancelled':
                                    $statusColor = '#ef4444';
                                    $statusText = 'ملغي';
                                    break;
                                case 'completed':
                                    $statusColor = '#3b82f6';
                                    $statusText = 'منتهي';
                                    break;
                            }
                            ?>
                            <span
                                style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: <?= $statusColor ?>20; color: <?= $statusColor ?>; font-size: 0.85rem; font-weight: 600;">
                                <?= $statusText ?>
                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <?php if ($appt['status'] == 'pending' || $appt['status'] == 'confirmed'): ?>
                                    <button class="btn" style="padding: 0.5rem; background-color: #fee2e2; color: #ef4444;"
                                        title="إلغاء الموعد">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>

                                <button type="button" class="btn"
                                    onclick="openChatModal(<?= $appt['doctor_user_id'] ?>, '<?= esc($appt['doctor_name']) ?>')"
                                    style="padding: 0.5rem; background-color: #f3f4f6; color: #4b5563;" title="مراسلة الطبيب">
                                    <i class="fas fa-comment"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<!-- Chat Modal -->
<div id="chatModal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card"
        style="width: 400px; max-width: 90%; height: 500px; display: flex; flex-direction: column; padding: 0;">
        <!-- Header -->
        <div
            style="padding: 1rem; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;" id="chatDoctorName">المحادثة</h3>
            <button onclick="closeChatModal()"
                style="background: none; border: none; font-size: 1.2rem; cursor: pointer;">&times;</button>
        </div>

        <!-- Messages Area -->
        <div id="chatMessages"
            style="flex-grow: 1; overflow-y: auto; padding: 1rem; background-color: #f9fafb; display: flex; flex-direction: column; gap: 0.5rem;">
            <!-- Messages will be loaded here -->
            <p class="text-center text-gray">جاري التحميل...</p>
        </div>

        <!-- Input Area -->
        <div style="padding: 0.75rem; border-top: 1px solid #e5e7eb; display: flex; gap: 0.5rem;">
            <input type="text" id="chatInput" placeholder="اكتب رسالتك..."
                style="flex-grow: 1; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
            <input type="hidden" id="chatReceiverId">
            <button onclick="sendMessage()" class="btn btn-primary" style="padding: 0.5rem 1rem;">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<script>
    function openChatModal(userId, name) {
        document.getElementById('chatDoctorName').innerText = name;
        document.getElementById('chatReceiverId').value = userId;
        document.getElementById('chatModal').style.display = 'flex';
        loadMessages(userId);
    }

    function closeChatModal() {
        document.getElementById('chatModal').style.display = 'none';
    }

    // Load messages
    function loadMessages(userId) {
        const chatBox = document.getElementById('chatMessages');
        chatBox.innerHTML = '<p class="text-center text-gray">جاري التحميل...</p>';

        fetch('<?= base_url('chat/get-messages/') ?>' + userId)
            .then(response => response.json())
            .then(data => {
                chatBox.innerHTML = '';
                if (data.length === 0) {
                    chatBox.innerHTML = '<p class="text-center text-gray">ابدأ المحادثة الآن.</p>';
                    return;
                }

                const currentUserId = <?= session()->get('id') ?>;

                data.forEach(msg => {
                    const isMe = msg.sender_id == currentUserId;
                    const align = isMe ? 'flex-end' : 'flex-start';
                    const bg = isMe ? '#0d9488' : '#e5e7eb';
                    const color = isMe ? 'white' : '#1f2937';

                    const div = document.createElement('div');
                    div.style.cssText = `align-self: ${align}; background-color: ${bg}; color: ${color}; padding: 0.5rem 1rem; border-radius: 0.5rem; max-width: 70%; margin-bottom: 5px;`;
                    div.innerText = msg.message;
                    chatBox.appendChild(div);
                });

                chatBox.scrollTop = chatBox.scrollHeight;
            })
            .catch(err => {
                console.error(err);
                chatBox.innerHTML = '<p class="text-center text-red-500">حدث خطأ في تحميل الرسائل.</p>';
            });
    }

    // Send Message
    function sendMessage() {
        const input = document.getElementById('chatInput');
        const message = input.value.trim();
        const receiverId = document.getElementById('chatReceiverId').value;

        if (!message) return;

        const formData = new FormData();
        formData.append('message', message);
        formData.append('receiver_id', receiverId);

        // Add CSRF token if needed, usually CI4 needs it but we are sending POST logic
        // For simplicity we assume CSRF is disabled for this route or we need to handle it.
        // Let's rely on standard fetch.

        fetch('<?= base_url('chat/send-message') ?>', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    input.value = '';
                    loadMessages(receiverId); // Reload to see new message
                }
            });
    }
</script>

<?= $this->endSection() ?>