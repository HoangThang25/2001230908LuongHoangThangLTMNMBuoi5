<?php
namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        // Tạo một mảng tĩnh chứa dữ liệu sinh viên (ôn tập PHP)
        $students = [
            ['name' => 'Nguyễn An', 'age' => 19, 'email' => 'an@huit.edu.vn'],
            ['name' => 'Trần Bình', 'age' => 18, 'email' => 'binh@huit.edu.vn'],
            ['name' => 'Lê Chi', 'age' => 17, 'email' => 'chi@huit.edu.vn'],
            ['name' => 'Phạm Dũng', 'age' => 20, 'email' => 'dung@huit.edu.vn'],
            ['name' => 'Đỗ Em', 'age' => 21, 'email' => 'em@huit.edu.vn'],
        ];

        // Trả dữ liệu này sang file giao diện (View) có tên là 'students.index'
        return view('students.index', compact('students'));
    }

    public function indexDb()
    {
    // Lấy danh sách sinh viên từ Database, sắp xếp giảm dần theo ID và phân trang 5 người/trang
    $students = Student::orderBy('id', 'desc')->paginate(5);
    return view('students.index_db', compact('students'));
    }
}