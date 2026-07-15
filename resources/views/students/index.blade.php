<!-- Kế thừa lại toàn bộ khung giao diện từ file layout -->
@extends('layouts.app')

<!-- Gắn tiêu đề cho trang này -->
@section('title', 'Danh sách sinh viên (Mảng)')

<!-- Bắt đầu đổ nội dung vào khối main của layout -->
@section('content')
<h2>Danh sách sinh viên – Nguồn: Mảng tĩnh</h2>
<table>
    <thead>
        <tr>
            <th>STT</th>
            <th>Họ tên</th>
            <th>Tuổi</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <!-- Vòng lặp foreach quen thuộc của PHP nhưng viết kiểu Blade cực gọn -->
        @foreach($students as $s)
        <tr>
            <!-- Biến $loop->iteration tự động tăng STT từ 1 -->
            <td>{{ $loop->iteration }}</td>
            <td>{{ $s['name'] }}</td>
            <td>{{ $s['age'] }}</td>
            <td>{{ $s['email'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection