@extends('layouts.app')

@section('content')
<h2>Dashboard - Advanced Queries</h2>

<div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 30px;">
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Sản phẩm đắt (>100k)</h3>
        <div style="font-size: 2em; color: #007bff; font-weight: bold;">{{ $expensiveProducts }}</div>
        <a href="{{ route('queries.expensive-products') }}" class="btn btn-primary">Xem chi tiết</a>
    </div>
    
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Danh mục sản phẩm</h3>
        <div style="font-size: 2em; color: #28a745; font-weight: bold;">{{ $categoriesWithCount->count() }}</div>
        <a href="{{ route('queries.categories-count') }}" class="btn btn-success">Xem chi tiết</a>
    </div>
    
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Sinh viên</h3>
        <div style="font-size: 2em; color: #ffc107; font-weight: bold;">{{ $studentsWithCount->count() }}</div>
        <a href="{{ route('queries.students-courses') }}" class="btn btn-warning">Xem chi tiết</a>
    </div>
</div>

<h3>Top 5 Danh mục có nhiều sản phẩm nhất</h3>
<table>
    <tr>
        <th>Danh mục</th>
        <th>Số sản phẩm</th>
    </tr>
    @foreach($categoriesWithCount->take(5) as $category)
    <tr>
        <td>{{ $category->name }}</td>
        <td>{{ $category->products_count }}</td>
    </tr>
    @endforeach
</table>

<h3>Top 5 Sinh viên đăng ký nhiều môn nhất</h3>
<table>
    <tr>
        <th>Tên sinh viên</th>
        <th>Email</th>
        <th>Số môn học</th>
    </tr>
    @foreach($studentsWithCount->take(5) as $student)
    <tr>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->courses_count }}</td>
    </tr>
    @endforeach
</table>
@endsection
