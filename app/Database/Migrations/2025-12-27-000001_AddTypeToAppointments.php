<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTypeToAppointments extends Migration
{
    public function up()
    {
        $fields = [
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['checkup', 'follow_up'],
                'default' => 'checkup',
                'after' => 'status'
            ],
        ];
        $this->forge->addColumn('appointments', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('appointments', 'type');
    }
}
