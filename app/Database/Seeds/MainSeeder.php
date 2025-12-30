<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // 1. Clean Database (Optional: careful in production)
        $this->db->disableForeignKeyChecks();
        $this->db->table('appointments')->truncate();
        $this->db->table('notifications')->truncate();
        $this->db->table('doctors')->truncate();
        $this->db->table('specialties')->truncate();
        $this->db->table('users')->where('role', 'doctor')->delete(); // Keep admin/patient if any
        $this->db->enableForeignKeyChecks();

        // 2. See Arabic Specialties
        $specialtiesData = [
            [
                'name' => 'طب الأسنان',
                'description' => 'علاج مشاكل الأسنان واللثة وتجميل الأسنان.',
                'icon' => 'fa-tooth',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'القلب والأوعية الدموية',
                'description' => 'تشخيص وعلاج أمراض القلب والشرايين.',
                'icon' => 'fa-heartbeat',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'طب الأطفال',
                'description' => 'رعاية صحية شاملة للأطفال والرضع.',
                'icon' => 'fa-baby',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'الجلدية والتجميل',
                'description' => 'علاج الأمراض الجلدية والإجراءات التجميلية.',
                'icon' => 'fa-allergies',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'العظام والمفاصل',
                'description' => 'تشخيص وعلاج أمراض العظام والمفاصل والكسور.',
                'icon' => 'fa-bone',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'العيون',
                'description' => 'فحص وعلاج أمراض العيون وجراحات تصحيح النظر.',
                'icon' => 'fa-eye',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'الباطنة',
                'description' => 'تشخيص وعلاج الأمراض الباطنية المزمنة والحادة.',
                'icon' => 'fa-stethoscope',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'الأنف والأذن والحنجرة',
                'description' => 'علاج اضطرابات السمع والتوازن والجيوب الأنفية.',
                'icon' => 'fa-head-side-mask',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('specialties')->insertBatch($specialtiesData);
        $specialties = $this->db->table('specialties')->get()->getResultArray();

        // 3. Seed Doctors (Multiple per Specialty)
        $doctorsData = [];
        $faker = \Faker\Factory::create('ar_SA');

        foreach ($specialties as $spec) {
            // Create 2-3 doctors for each specialty
            for ($i = 0; $i < rand(2, 3); $i++) {
                $doctorsData[] = [
                    'name' => 'د. ' . $faker->firstName . ' ' . $faker->lastName,
                    'email' => $faker->unique()->email,
                    'password' => password_hash('password123', PASSWORD_DEFAULT),
                    'phone' => '09' . $faker->numberBetween(10000000, 99999999),
                    'role' => 'doctor',
                    'specialty_id' => $spec['id'],
                    'specialty_name' => $spec['name'], // Just for reference logic inside loop if needed
                    'bio' => 'طبيب متخصص في ' . $spec['name'] . ' خبرة واسعة في تشخيص وعلاج الحالات المعقدة، يسعى دائماً لتقديم أفضل رعاية طبية للمرضى.',
                    'experience_years' => rand(5, 25),
                    'rating' => $faker->randomFloat(1, 3.5, 5.0),
                    'session_duration' => $faker->randomElement([20, 30, 45, 60]),
                    'consultation_price' => $faker->numberBetween(50, 300),
                    'services_offered' => 'كشف عام, استشارة, متابعة, ' . $spec['name'],
                ];
            }
        }

        foreach ($doctorsData as $doc) {
            // Insert User
            $this->db->table('users')->insert([
                'name' => $doc['name'],
                'email' => $doc['email'],
                'password_hash' => $doc['password'],
                'phone' => $doc['phone'],
                'role' => $doc['role'],
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $userId = $this->db->insertID();

            // Insert Doctor Details
            $this->db->table('doctors')->insert([
                'user_id' => $userId,
                'specialty_id' => $doc['specialty_id'],
                'bio' => $doc['bio'],
                'experience_years' => $doc['experience_years'],
                'rating' => $doc['rating'],
                'session_duration' => $doc['session_duration'],
                'consultation_price' => $doc['consultation_price'],
                'services_offered' => $doc['services_offered'],
                'is_verified' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'image' => null // Placeholder
            ]);
        }
    }
}
