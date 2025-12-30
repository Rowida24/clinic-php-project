<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLinkToNotifications extends Migration
{
    public function up()
    {
        $fields = [
            'link' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'message'
            ],
            'related_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'link' // To store sender_id for easier lookups if needed
            ]
        ];
        $this->forge->addColumn('notifications', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('notifications', ['link', 'related_id']);
    }
}
