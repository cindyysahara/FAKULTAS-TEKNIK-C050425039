@extends('layouts.admin', [
    'title' => 'Ubah Jadwal Lab',
    'heading' => 'Ubah Jadwal Lab',
    'subheading' => 'Perbarui data jadwal pemakaian laboratorium.',
])

@section('content')
    <div class="max-w-4xl rounded-md border border-light-outline-variant bg-putih-kebiruan p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.lab-schedules.update', $schedule) }}">
            @method('PUT')
            @include('admin.lab-schedules._form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
@endsection
