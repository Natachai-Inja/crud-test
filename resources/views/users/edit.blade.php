@extends('template.default')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>แก้ไขผู้ใช้งาน</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-2">
                <label>ชื่อ</label>
                <input type="text" name="name" class="form-control"
                       value="{{ $user->name }}" required>
            </div>

            <div class="form-group mb-2">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ $user->email }}" required>
            </div>

            <div class="form-group mb-3">
                <label>Password (ถ้าไม่เปลี่ยนให้เว้นว่าง)</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">อัปเดต</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">ยกเลิก</a>
        </form>
    </div>
</div>
@endsection
