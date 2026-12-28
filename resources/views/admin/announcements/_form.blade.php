@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block font-label text-label-md text-navy-gelap">Judul pengumuman <span class="text-light-error">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $announcement->title) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Contoh: Pengumuman Jadwal Ujian Akhir Semester">
        @error('title') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
        @error('slug') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="body" class="block font-label text-label-md text-navy-gelap">Isi pengumuman <span class="text-light-error">*</span></label>
        <textarea id="body" name="body" rows="10" required
            class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Tulis isi pengumuman secara lengkap">{{ old('body', $announcement->body) }}</textarea>
        <p class="mt-2 text-body-sm text-light-on-surface-variant">Anda dapat menulis teks biasa per paragraf atau HTML sederhana seperti &lt;p&gt;...&lt;/p&gt;.</p>
        @error('body') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="published_at" class="block font-label text-label-md text-navy-gelap">Waktu terbit</label>
        <input id="published_at" name="published_at" type="datetime-local"
            value="{{ old('published_at', $announcement->published_at ? \Illuminate\Support\Carbon::parse($announcement->published_at)->format('Y-m-d\TH:i') : '') }}"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang sm:max-w-xs">
        <p class="mt-2 text-body-sm text-light-on-surface-variant">Kosongkan untuk menyimpan sebagai draf. Waktu di masa depan akan terbit otomatis sesuai jadwal.</p>
        @error('published_at') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>
</div>

<x-admin.form-actions :cancel-url="route('admin.announcements.index')" :submit-label="$submitLabel" />
