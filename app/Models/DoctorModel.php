<?php

namespace App\Models;

use CodeIgniter\Model;

class DoctorModel extends Model
{
    protected $table = 'doctors';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'specialty_id',
        'bio',
        'image',
        'is_verified',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;

    public function getDoctorDetails($id = null)
    {
        $builder = $this->db->table('doctors');
        $builder->select('doctors.*, users.name, users.phone, specialties.name as specialty');
        $builder->join('users', 'users.id = doctors.user_id');
        $builder->join('specialties', 'specialties.id = doctors.specialty_id');

        if ($id) {
            $builder->where('doctors.id', $id);
            return $builder->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }
}
