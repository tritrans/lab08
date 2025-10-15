@extends('layouts.app')

@section('content')
<h2>Sản phẩm có giá > 100,000 VND</h2>


<p><strong>Tổng số sản phẩm:</strong> {{ $products->count() }}</p>

<table>
    <tr>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Tồn kho</th>
        <th>Danh mục</th>
    </tr>
    @foreach($products as $product)
    <tr>
        <td>{{ $product->name }}</td>
        <td>{{ number_format($product->price) }} đ</td>
        <td>{{ $product->stock }}</td>
        <td>{{ $product->category->name }}</td>
    </tr>
    @endforeach
</table>

@if($products->isEmpty())
    <p style="text-align: center; color: #666; margin-top: 20px;">Không có sản phẩm nào có giá > 100,000 VND</p>
@endif
@endsection
