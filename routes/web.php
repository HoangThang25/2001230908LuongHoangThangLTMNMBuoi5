<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// BÀI 2: ROUTE CƠ BẢN & GỢI NHỚ PHP
// ==========================================

// 1. Route trả về chuỗi văn bản
Route::get('/hello', function () {
    return 'Xin chào Laravel 12!';
});

// 2. Route trả về thời gian hệ thống
Route::get('/time', function () {
    // Dùng Carbon (helper now()) để định dạng thời gian
    return now()->format('H:i:s d/m/Y');
});

// 3. Route tính tổng 2 số có kiểm tra lỗi
Route::get('/sum/{a}/{b}', function ($a, $b) {
    // Xử lý trường hợp a hoặc b không phải là số
    if (!is_numeric($a) || !is_numeric($b)) {
        return response('Tham số phải là số nguyên', 400);
    }
    
    // Ép kiểu về số nguyên (int) và tính tổng
    return (int)$a + (int)$b;
});

// ==========================================
// BÀI 3: CONTROLLER & BLADE (Danh sách mảng)
// ==========================================
use App\Http\Controllers\StudentController;
Route::get('/students', [StudentController::class, 'index']);

// ==========================================
// BÀI 4: ELOQUENT ORM (Danh sách từ Database)
// ==========================================
Route::get('/students/db', [StudentController::class, 'indexDb']);