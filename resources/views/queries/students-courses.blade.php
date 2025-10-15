@extends('layouts.app')

@section('content')
<h2>Sinh viên và số lượng môn học đã đăng ký</h2>


<p><strong>Tổng số sinh viên:</strong> {{ $students->count() }}</p>

<table>
    <tr>
        <th>STT</th>
        <th>Tên sinh viên</th>
        <th>Email</th>
        <th>Số môn học</th>
    </tr>
    @foreach($students as $index => $student)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td><strong>{{ $student->courses_count }}</strong></td>
    </tr>
    @endforeach
</table>

<div style="margin-top: 20px; padding: 15px; background: #e9ecef; border-radius: 5px;">
    <h4>Thống kê:</h4>
    <p><strong>Sinh viên đăng ký nhiều môn nhất:</strong> {{ $students->first()->name }} ({{ $students->first()->courses_count }} môn)</p>
    <p><strong>Sinh viên đăng ký ít môn nhất:</strong> {{ $students->last()->name }} ({{ $students->last()->courses_count }} môn)</p>
    <p><strong>Tổng số đăng ký:</strong> {{ $students->sum('courses_count') }}</p>
    <p><strong>Số môn trung bình:</strong> {{ round($students->avg('courses_count'), 2) }}</p>
</div>
@endsection
