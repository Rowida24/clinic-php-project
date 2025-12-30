<?php

namespace App\Models;

use CodeIgniter\Model;

class ScheduleModel extends Model
{
    protected $table = 'schedules';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['doctor_id', 'day_of_week', 'start_time', 'end_time', 'is_available', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    public function getDoctorSchedule($doctorId)
    {
        return $this->where('doctor_id', $doctorId)->findAll();
    }
}
