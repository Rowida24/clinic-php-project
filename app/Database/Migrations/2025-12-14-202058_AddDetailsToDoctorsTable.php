<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDetailsToDoctorsTable extends Migration
{
    public function up()
    {
        $fields = [
            'experience_years' => [
                'type' => 'INT',
                'constraint' => 2,
                'default' => 0,
            ],
            'rating' => [
                'type' => 'DECIMAL',
                'constraint' => '2,1', // e.g., 4.5
                'default' => 0.0,
            ],
            'session_duration' => [ // in minutes
                'type' => 'INT',
                'constraint' => 3,
                'default' => 30,
            ],
            'consultation_price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => 0.00,
            ],
            'services_offered' => [ // JSON or comma-separated string
                'type' => 'TEXT',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('doctors', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('doctors', ['experience_years', 'rating', 'session_duration', 'consultation_price', 'services_offered']);
    }
}
