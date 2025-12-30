<?= $this->extend('layouts/doctor_layout') ?>

<?= $this->section('content') ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 class="text-xl" style="font-size: 1.8rem;">إدارة الحجوزات</h1>

    <!-- Filters -->
    <div style="display: flex; gap: 0.5rem;">
        <a href="?filter=all" class="btn <?= $filter == 'all' ? 'btn-primary' : 'btn-secondary' ?>">الكل</a>
        <a href="?filter=today" class="btn <?= $filter == 'today' ? 'btn-primary' : 'btn-secondary' ?>">اليوم</a>
        <a href="?filter=week" class="btn <?= $filter == 'week' ? 'btn-primary' : 'btn-secondary' ?>">هذا الأسبوع</a>
        <a href="?filter=pending" class="btn <?= $filter == 'pending' ? 'btn-primary' : 'btn-secondary' ?>">المعلقة</a>
    </div>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <?php if (empty($appointments)): ?>
        <div style="padding: 3rem; text-align: center; color: #6b7280;">
            لا توجد حجوزات لعرضها حالياً.
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>المريض</th>
                        <th>التاريخ والوقت</th>
                        <th>رقم المريض</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): ?>
                        <tr>
                            <td style="font-weight: 500;"><?= esc($appt['patient_name']) ?></td>
                            <td>
                                <div><?= $appt['appointment_date'] ?></div>
                                <div style="font-size: 0.85rem; color: #6b7280;">
                                    <?= date('h:i A', strtotime($appt['appointment_time'])) ?>
                                </div>
                            </td>
                            <td><?= esc($appt['patient_phone']) ?></td>
                            <td>
                                <?php if ($appt['type'] == 'follow_up'): ?>
                                    <span class="badge badge-completed">مراجعة</span>
                                <?php else: ?>
                                    <span class="badge badge-pending">كشف</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-<?= $appt['status'] ?>">
                                    <?php
                                    switch ($appt['status']) {
                                        case 'pending':
                                            echo 'معلق';
                                            break;
                                        case 'confirmed':
                                            echo 'مؤكد';
                                            break;
                                        case 'cancelled':
                                            echo 'ملغي';
                                            break;
                                        case 'completed':
                                            echo 'مكتمل';
                                            break;
                                        default:
                                            echo $appt['status'];
                                    }
                                    ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <?php if ($appt['status'] == 'pending'): ?>
                                        <form action="<?= base_url('doctor/appointments/update/' . $appt['id']) ?>" method="post"
                                            style="display: inline;">
                                            <input type="hidden" name="action" value="confirm">
                                            <button type="submit" class="btn btn-primary"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">قبول</button>
                                        </form>
                                        <form action="<?= base_url('doctor/appointments/update/' . $appt['id']) ?>" method="post"
                                            style="display: inline;">
                                            <input type="hidden" name="action" value="cancel">
                                            <button type="submit" class="btn btn-danger"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">رفض</button>
                                        </form>
                                    <?php endif; ?>

                                    <button type="button" class="btn btn-secondary"
                                        style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"
                                        onclick="openPostponeModal(<?= $appt['id'] ?>)">
                                        تأجيل
                                    </button>

                                    <button type="button" class="btn btn-primary"
                                        style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"
                                        onclick="openFollowUpModal(<?= $appt['patient_id'] ?>)">
                                        مراجعة
                                    </button>

                                    <button type="button" class="btn btn-secondary"
                                        style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"
                                        onclick="openChatModal(<?= $appt['patient_id'] ?>, '<?= esc($appt['patient_name']) ?>')">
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
</div>

<!-- Postpone Modal -->
<div id="postponeModal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card" style="width: 400px; max-width: 90%; margin: 0;">
        <h3 style="margin-top: 0;">تأجيل الموعد</h3>
        <p class="text-gray" style="margin-bottom: 1rem;">اختر موعداً جديداً لهذا الحجز.</p>

        <form id="postponeForm" action="" method="post">
            <input type="hidden" name="action" value="postpone">

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">التاريخ الجديد</label>
                <input type="date" name="new_date" required
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">الوقت الجديد</label>
                <input type="time" name="new_time" required
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closePostponeModal()">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
            </div>
        </form>
    </div>
</div>

<!-- Follow Up Modal -->
<div id="followUpModal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card"
        style="background: white; padding: 2rem; border-radius: 0.5rem; width: 100%; max-width: 500px; margin: 0;">
        <h3 style="margin-top: 0; margin-bottom: 1rem;">حجز موعد مراجعة</h3>
        <form action="<?= base_url('doctor/appointments/create-followup') ?>" method="post">
            <input type="hidden" name="patient_id" id="modalPatientId">

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">التاريخ</label>
                <input type="date" name="date" class="form-control"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.25rem;" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">الوقت</label>
                <input type="time" name="time" class="form-control"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.25rem;" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">مدة الموعد (دقيقة)</label>
                <input type="number" name="duration" class="form-control"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.25rem;" value="30">
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">ملاحظات</label>
                <textarea name="notes" class="form-control"
                    style="width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.25rem;"
                    rows="3"></textarea>
            </div>

            <div class="flex justify-between">
                <button type="button" onclick="closeFollowUpModal()" class="btn btn-secondary">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openPostponeModal(id) {
        document.getElementById('postponeModal').style.display = 'flex';
        document.getElementById('postponeForm').action = '<?= base_url('doctor/appointments/update/') ?>' + id;
    }

    function closePostponeModal() {
        document.getElementById('postponeModal').style.display = 'none';
    }

    function openFollowUpModal(patientId) {
        document.getElementById('modalPatientId').value = patientId;
        document.getElementById('followUpModal').style.display = 'flex';
    }

    function closeFollowUpModal() {
        document.getElementById('followUpModal').style.display = 'none';
    }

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
                if(data.length === 0) {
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
        
        if(!message) return;

        const formData = new FormData();
        formData.append('message', message);
        formData.append('receiver_id', receiverId);
        
        fetch('<?= base_url('chat/send-message') ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                input.value = '';
                loadMessages(receiverId); 
            }
        });
    }
</script>

<!-- Chat Modal -->
<div id="chatModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card" style="width: 400px; max-width: 90%; height: 500px; display: flex; flex-direction: column; padding: 0;">
        <!-- Header -->
        <div style="padding: 1rem; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;" id="chatDoctorName">المحادثة</h3>
            <button onclick="closeChatModal()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer;">&times;</button>
        </div>
        
        <!-- Messages Area -->
        <div id="chatMessages" style="flex-grow: 1; overflow-y: auto; padding: 1rem; background-color: #f9fafb; display: flex; flex-direction: column; gap: 0.5rem;">
            <!-- Messages will be loaded here -->
            <p class="text-center text-gray">جاري التحميل...</p>
        </div>

        <!-- Input Area -->
        <div style="padding: 0.75rem; border-top: 1px solid #e5e7eb; display: flex; gap: 0.5rem;">
             <input type="text" id="chatInput" placeholder="اكتب رسالتك..." style="flex-grow: 1; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
             <input type="hidden" id="chatReceiverId">
             <button onclick="sendMessage()" class="btn btn-primary" style="padding: 0.5rem 1rem;">
                 <i class="fas fa-paper-plane"></i>
             </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>