<section>
    <h2>Informasi Profil</h2>

    @if (session('status') === 'profile-updated')
        <p class="text-green-600 text-sm mb-3">Profil berhasil diperbarui.</p>
    @endif

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <div>
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required autofocus>
            @error('name') <p class="text-danger text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
            @error('email') <p class="text-danger text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
</section>
