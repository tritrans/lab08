@extends('layouts.app')

@section('content')
<h2>Danh sách Profile và thông tin User</h2>
<table>
    <tr>
        <th>STT</th>
        <th>Tên User</th>
        <th>Email</th>
        <th>Địa chỉ</th>
        <th>Số điện thoại</th>
    </tr>
    @foreach($profiles as $profile)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $profile->user->name }}</td>
        <td>{{ $profile->user->email }}</td>
        <td>{{ $profile->address }}</td>
        <td>{{ $profile->phone }}</td>
    </tr>
    @endforeach
</table>
@endsection
