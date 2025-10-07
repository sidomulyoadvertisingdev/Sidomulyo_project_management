<section>
    <h2>Hapus Akun</h2>
    <p class="text-danger text-sm mb-3">Tindakan ini tidak bisa dibatalkan. Semua data Anda akan dihapus permanen.</p>

    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
        @csrf
        @method('delete')

        <div class="flex justify-end">
            <button type="submit" style="background:#ef5350;">Hapus Akun</button>
        </div>
    </form>
</section>
