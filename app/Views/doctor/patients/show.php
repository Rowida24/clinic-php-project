<?= $this->extend('layouts/doctor_layout') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center" style="margin-bottom: 2rem;">
    <div>
        <h1 class="text-xl"><?= esc($patient['name']) ?></h1>
        <p class="text-gray" style="margin-top: 0.5rem;"><?= esc($patient['email']) ?> | <?= esc($patient['phone']) ?>
        </p>
    </div>
    <div class="flex gap-2">
        <button onclick="openFollowUpModal(<?= $patient['id'] ?>)" class="btn btn-primary">
            <i class="fas fa-calendar-plus"></i> موعد مراجعة
        </button>
        <button onclick="openChatModal(<?= $patient['id'] ?>, '<?= esc($patient['name']) ?>')"
            class="btn btn-secondary">
            <i class="fas fa-comment"></i> مراسلة
        </button>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom: 1rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 0.5rem;">سجل الحجوزات</h3>
    <?php if (empty($history)): ?>
        <p class="text-center text-gray">لا يوجد سجل زيارات.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>الوقت</th>
                    <th>النوع</th>
                    <th>ملاحظات</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $appt): ?>
                    <tr>
                        <td><?= date('Y-m-d', strtotime($appt['appointment_date'])) ?></td>
                        <td><?= date('H:i', strtotime($appt['appointment_time'])) ?></td>
                        <td>
                            <?php if ($appt['type'] == 'follow_up'): ?>
                                <span class="badge badge-completed">مراجعة</span>
                            <?php else: ?>
                                <span class="badge badge-pending">كشف</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($appt['notes']) ?></td>
                        <td>
                            <span class="badge badge-<?= $appt['status'] ?>">
                                <?= $appt['status'] == 'confirmed' ? 'مؤكد' : ($appt['status'] == 'completed' ? 'مكتمل' : $appt['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Follow Up Modal -->
<div id="followUpModal"
    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 2rem; border-radius: 0.5rem; width: 100%; max-width: 500px;">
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
        // Remove param from URL without refresh
        const url = new URL(window.location);
        url.searchParams.delete('open_chat');
        window.history.pushState({}, '', url);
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

    // Auto open chat if param exists
    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('open_chat')) {
            const patientId = <?= $patient['id'] ?>;
            const patientName = '<?= esc($patient['name']) ?>';
            openChatModal(patientId, patientName);
        }
    });

    // Send Message
    function sendMessage() {
        const input = document.getElementById('chatInput');
        const message = input.value.trim();
        const receiverId = document.getElementById('chatReceiverId').value;

        if (!message) return;

        const formData = new FormData();
        formData.append('message', message);
        formData.append('receiver_id', receiverId);

        fetch('<?= base_url('chat/send-message') ?>', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    input.value = '';
                    loadMessages(receiverId);
                }
            });
    }
</script>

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

<?= $this->endSection() ?>