@extends('layouts.app')

@section('content')
<h2>Chỉnh sửa sản phẩm</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('products.update', $product) }}">
    @csrf
    @method('PUT')
    
    <x-input 
        name="name" 
        label="Tên sản phẩm" 
        placeholder="Nhập tên sản phẩm"
        :value="$product->name"
        required 
    />
    
    <x-input 
        name="price" 
        label="Giá" 
        type="number" 
        placeholder="Nhập giá sản phẩm"
        :value="$product->price"
        required 
    />
    
    <x-input 
        name="stock" 
        label="Tồn kho" 
        type="number" 
        placeholder="Nhập số lượng tồn kho"
        :value="$product->stock"
        required 
    />
    
    <x-select 
        name="category_id" 
        label="Danh mục" 
        :options="$categories->pluck('name', 'id')"
        :value="$product->category_id"
        placeholder="Chọn danh mục"
        required 
    />
    
    <div class="form-group">
        <button type="submit" class="btn btn-success">Cập nhật sản phẩm</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Hủy</a>
    </div>
</form>
@endsection
