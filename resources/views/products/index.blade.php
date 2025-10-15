@extends('layouts.app')

@section('content')
<h2>Danh sách sản phẩm</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div style="margin-bottom: 20px;">
    <a href="{{ route('products.create') }}" class="btn btn-primary">Tạo sản phẩm mới</a>
</div>

<table>
    <tr>
        <th>Tên</th>
        <th>Giá</th>
        <th>Tồn kho</th>
        <th>Danh mục</th>
        <th>Thao tác</th>
    </tr>
    @foreach($products as $p)
    <tr>
        <td>{{ $p->name }}</td>
        <td>{{ number_format($p->price) }} đ</td>
        <td>{{ $p->stock }}</td>
        <td>{{ $p->category->name }}</td>
        <td>
            <a href="{{ route('products.edit', $p) }}" class="btn btn-warning">Sửa</a>
            <form method="POST" action="{{ route('products.destroy', $p) }}" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
