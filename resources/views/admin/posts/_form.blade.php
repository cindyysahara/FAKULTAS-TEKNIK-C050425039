@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="block font-label text-label-md text-navy-gelap">Judul berita <span class="text-light-error">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Contoh: Mahasiswa Teknik Raih Juara Kompetisi Robotika">
        @error('title') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
        @error('slug') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="excerpt" class="block font-label text-label-md text-navy-gelap">Ringkasan <span class="text-light-error">*</span></label>
        <textarea id="excerpt" name="excerpt" rows="3" required
            class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Ringkasan singkat yang tampil pada daftar berita">{{ old('excerpt', $post->excerpt) }}</textarea>
        @error('excerpt') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="body" class="block font-label text-label-md text-navy-gelap">Isi berita <span class="text-light-error">*</span></label>
        <textarea id="body" name="body" rows="10" required
            class="mt-2 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-3 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Tulis isi berita secara lengkap">{{ old('body', $post->body) }}</textarea>
        <p class="mt-2 text-body-sm text-light-on-surface-variant">Anda dapat menulis teks biasa per paragraf atau HTML sederhana seperti &lt;p&gt;...&lt;/p&gt;.</p>
        @error('body') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="published_at" class="block font-label text-label-md text-navy-gelap">Waktu terbit</label>
        <input id="published_at" name="published_at" type="datetime-local"
            value="{{ old('published_at', $post->published_at ? \Illuminate\Support\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') : '') }}"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang sm:max-w-xs">
        <p class="mt-2 text-body-sm text-light-on-surface-variant">Kosongkan untuk menyimpan sebagai draf. Waktu di masa depan akan terbit otomatis sesuai jadwal.</p>
        @error('published_at') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <x-admin.image-field label="Foto berita" :current="$post->image" :alt="$post->title ?? 'Foto berita'" />
</div>

<x-admin.form-actions :cancel-url="route('admin.posts.index')" :submit-label="$submitLabel" />
