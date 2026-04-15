<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class StudentsController extends ResourceController
{
    protected $format = 'json';

    // GET /api/v1/students
    public function index()
    {
        $students = [
            ['id' => 1, 'name' => 'Juan Dela Cruz', 'course' => 'BSIT'],
            ['id' => 2, 'name' => 'Maria Santos', 'course' => 'BSCS'],
            ['id' => 3, 'name' => 'Pedro Reyes', 'course' => 'BSIS'],
        ];

        return $this->respond($students, 200);
    }

    // GET /api/v1/students/{id}
    public function show($id = null)
    {
        if ($id === null) {
            return $this->failNotFound('Student ID is required');
        }

        // Sample static data (pwede mo palitan ng DB query)
        $student = [
            'id'     => $id,
            'name'   => 'Sample Student ' . $id,
            'course' => 'BSIT'
        ];

        return $this->respond($student, 200);
    }
}
