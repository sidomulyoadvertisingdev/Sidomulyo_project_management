<section>
    <h2>Ubah Password</h2>

    @if (session('status') === 'password-updated')
        <p class="text-green-600 text-sm mb-3">Password berhasil diperbarui.</p>
    @endif

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <label>Password Sekarang</label>
            <input type="password" name="current_password" required>
            @error('current_password') <p class="text-danger text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Password Baru</label>
            <input type="password" name="password" required>
            @error('password') <p class="text-danger text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <div class="flex justify-end">
            <button type="submit">Perbarui Password</button>
        </div>
    </form>
</section>
