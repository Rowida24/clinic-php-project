<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table = 'messages';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'sender_id',
        'receiver_id',
        'message',
        'is_read',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Get conversation between two users
    public function getConversation($user1, $user2)
    {
        return $this->groupStart()
            ->where('sender_id', $user1)
            ->where('receiver_id', $user2)
            ->groupEnd()
            ->orGroupStart()
            ->where('sender_id', $user2)
            ->where('receiver_id', $user1)
            ->groupEnd()
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }
}
