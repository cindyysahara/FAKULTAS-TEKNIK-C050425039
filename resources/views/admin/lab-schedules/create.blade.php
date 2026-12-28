@extends('layouts.admin', [
    'title' => 'Tambah Jadwal Lab',
    'heading' => 'Tambah Jadwal Lab',
    'subheading' => 'Catat jadwal pemakaian laboratorium.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.lab-schedules.store') }}">
            @include('admin.lab-schedules._form', ['submitLabel' => 'Simpan Jadwal'])
        </form>
    </div>
@endsection
