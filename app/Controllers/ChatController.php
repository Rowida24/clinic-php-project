<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MessageModel;
use App\Models\UserModel;

class ChatController extends BaseController
{
    public function getMessages($otherUserId)
    {
        $currentUserId = session()->get('id');
        $messageModel = new MessageModel();

        $messages = $messageModel->getConversation($currentUserId, $otherUserId);

        // Mark as read (simplified)
        $messageModel->where('receiver_id', $currentUserId)
            ->where('sender_id', $otherUserId)
            ->set(['is_read' => 1])
            ->update();

        return $this->response->setJSON($messages);
    }

    public function sendMessage()
    {
        $currentUserId = session()->get('id');
        $content = $this->request->getPost('message');
        $receiverId = $this->request->getPost('receiver_id');

        if (empty($content) || empty($receiverId)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid data']);
        }

        $messageModel = new MessageModel();
        $data = [
            'sender_id' => $currentUserId,
            'receiver_id' => $receiverId,
            'message' => $content,
        ];

        $messageModel->save($data);

        // Create Notification
        $db = \Config\Database::connect();
        $sender = $db->table('users')->where('id', $currentUserId)->get()->getRowArray();

        $notifMsg = "رسالة جديدة من " . $sender['name'];
        $link = '';

        // Determine link based on role
        if ($sender['role'] == 'patient') {
            $link = base_url('doctor/patients/show/' . $sender['id'] . '?open_chat=1');
        } else {
            $link = base_url('patient/appointments?open_chat=1&doctor_id=' . $sender['id']);
        }

        $db->table('notifications')->insert([
            'user_id' => $receiverId,
            'message' => $notifMsg,
            'link' => $link,
            'type' => 'info',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON(['status' => 'success']);
    }

    // Load Chat UI (Modal content or full page)
    // We will use AJAX mainly, but maybe a view helper if needed
}
