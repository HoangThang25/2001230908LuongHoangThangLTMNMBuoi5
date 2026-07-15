<?php
namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Tự động tạo 10 sinh viên
        Student::factory()->count(10)->create();
    }
}