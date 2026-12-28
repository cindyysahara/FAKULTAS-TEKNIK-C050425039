@extends('layouts.admin', [
    'title' => 'Tambah Pengguna',
    'heading' => 'Tambah Pengguna',
    'subheading' => 'Buat akun admin atau editor baru.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @include('admin.users._form', ['submitLabel' => 'Simpan Pengguna', 'isCreate' => true])
        </form>
    </div>
@endsection
