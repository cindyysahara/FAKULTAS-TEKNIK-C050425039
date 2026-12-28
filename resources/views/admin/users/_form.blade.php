@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="block font-label text-label-md text-navy-gelap">Nama lengkap <span class="text-light-error">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $account->name) }}" required maxlength="150"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="Nama pengguna">
        @error('name') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block font-label text-label-md text-navy-gelap">Email <span class="text-light-error">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $account->email) }}" required maxlength="255"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang"
            placeholder="nama@fakultas-teknik.ac.id">
        @error('email') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="role" class="block font-label text-label-md text-navy-gelap">Peran <span class="text-light-error">*</span></label>
        <select id="role" name="role" required
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang sm:max-w-xs">
            <option value="{{ \App\Models\User::ROLE_EDITOR }}" @selected(old('role', $account->role) === \App\Models\User::ROLE_EDITOR)>Editor (berita & pengumuman)</option>
            <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role', $account->role) === \App\Models\User::ROLE_ADMIN)>Admin (seluruh modul)</option>
        </select>
        @error('role') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="block font-label text-label-md text-navy-gelap">
            Kata sandi @if ($isCreate)<span class="text-light-error">*</span>@endif
        </label>
        <input id="password" name="password" type="password" autocomplete="new-password" @required($isCreate) minlength="8"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
        <p class="mt-2 text-body-sm text-light-on-surface-variant">
            {{ $isCreate ? 'Minimal 8 karakter.' : 'Kosongkan jika tidak ingin mengganti kata sandi.' }}
        </p>
        @error('password') <p class="mt-2 text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block font-label text-label-md text-navy-gelap">Konfirmasi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8"
            class="mt-2 min-h-11 w-full rounded-md border border-light-outline bg-light-surface-container-lowest px-4 py-2 text-body-md text-light-on-surface focus:border-navy-gelap focus:outline-none focus:ring-2 focus:ring-cyan-terang">
    </div>
</div>

<x-admin.form-actions :cancel-url="route('admin.users.index')" :submit-label="$submitLabel" />
