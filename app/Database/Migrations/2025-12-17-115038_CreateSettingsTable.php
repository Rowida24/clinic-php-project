<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'setting_key' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'unique' => true,
            ],
            'setting_value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('settings');

        // Seed default settings
        $db = \Config\Database::connect();
        $db->table('settings')->insertBatch([
            ['setting_key' => 'clinic_name', 'setting_value' => 'عيادتي'],
            ['setting_key' => 'working_hours', 'setting_value' => '9:00 AM - 5:00 PM'],
            ['setting_key' => 'default_appointment_duration', 'setting_value' => '30'],
            ['setting_key' => 'cancellation_policy', 'setting_value' => 'يمكن الإلغاء قبل 24 ساعة مجاناً.'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}
