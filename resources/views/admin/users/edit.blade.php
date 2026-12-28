@extends('layouts.admin', [
    'title' => 'Ubah Pengguna',
    'heading' => 'Ubah Pengguna',
    'subheading' => 'Perbarui data akun pengguna.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.users.update', $account) }}">
            @method('PUT')
            @include('admin.users._form', ['submitLabel' => 'Simpan Perubahan', 'isCreate' => false])
        </form>
    </div>
@endsection
