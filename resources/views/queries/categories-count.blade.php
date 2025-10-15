@extends('layouts.app')

@section('content')
<h2>Danh mục và số lượng sản phẩm</h2>


<p><strong>Tổng số danh mục:</strong> {{ $categories->count() }}</p>

<table>
    <tr>
        <th>STT</th>
        <th>Tên danh mục</th>
        <th>Mô tả</th>
        <th>Số sản phẩm</th>
    </tr>
    @foreach($categories as $index => $category)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $category->name }}</td>
        <td>{{ $category->description }}</td>
        <td><strong>{{ $category->products_count }}</strong></td>
    </tr>
    @endforeach
</table>

<div style="margin-top: 20px; padding: 15px; background: #e9ecef; border-radius: 5px;">
    <h4>Thống kê:</h4>
    <p><strong>Danh mục có nhiều sản phẩm nhất:</strong> {{ $categories->first()->name }} ({{ $categories->first()->products_count }} sản phẩm)</p>
    <p><strong>Danh mục có ít sản phẩm nhất:</strong> {{ $categories->last()->name }} ({{ $categories->last()->products_count }} sản phẩm)</p>
    <p><strong>Tổng sản phẩm:</strong> {{ $categories->sum('products_count') }}</p>
</div>
@endsection
