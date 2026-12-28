@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="laboratory_id" class="block font-label text-label-md text-navy-gelap">Laboratorium <span class="text-light-error">*</span></label>
        <select id="laboratory_id" name="laboratory_id" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
            <option value="">Pilih laboratorium</option>
            @foreach ($laboratories as $laboratory)
                <option value="{{ $laboratory->id }}" @selected((string) old('laboratory_id', $schedule->laboratory_id) === (string) $laboratory->id)>
                    {{ $laboratory->name }}
                </option>
            @endforeach
        </select>
        @error('laboratory_id') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="activity" class="block font-label text-label-md text-navy-gelap">Kegiatan <span class="text-light-error">*</span></label>
        <input id="activity" name="activity" type="text" value="{{ old('activity', $schedule->activity) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Contoh: Praktikum Sistem Kendali Digital">
        @error('activity') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="borrower" class="block font-label text-label-md text-navy-gelap">Peminjam / penanggung jawab <span class="text-light-error">*</span></label>
        <input id="borrower" name="borrower" type="text" value="{{ old('borrower', $schedule->borrower) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Nama dosen atau penanggung jawab">
        @error('borrower') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="date" class="block font-label text-label-md text-navy-gelap">Tanggal <span class="text-light-error">*</span></label>
        <input id="date" name="date" type="date" value="{{ old('date', optional($schedule->date)->format('Y-m-d')) }}" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        @error('date') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="block font-label text-label-md text-navy-gelap">Status <span class="text-light-error">*</span></label>
        <select id="status" name="status" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $schedule->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="start_time" class="block font-label text-label-md text-navy-gelap">Waktu mulai <span class="text-light-error">*</span></label>
        <input id="start_time" name="start_time" type="time" value="{{ old('start_time', $schedule->start_time ? \Illuminate\Support\Str::of($schedule->start_time)->substr(0, 5) : '') }}" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        @error('start_time') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="end_time" class="block font-label text-label-md text-navy-gelap">Waktu selesai <span class="text-light-error">*</span></label>
        <input id="end_time" name="end_time" type="time" value="{{ old('end_time', $schedule->end_time ? \Illuminate\Support\Str::of($schedule->end_time)->substr(0, 5) : '') }}" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        @error('end_time') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>
</div>

<p class="mt-5 text-body-sm text-light-on-surface-variant">Jadwal dengan status <span class="font-semibold">Batal</span> tidak dianggap bentrok.</p>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md bg-navy-gelap px-5 py-2.5 font-label text-label-lg text-putih-kebiruan transition hover:bg-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.lab-schedules.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-light-outline px-5 py-2.5 font-label text-label-lg text-navy-gelap transition hover:bg-latar">
        Batal
    </a>
</div>
