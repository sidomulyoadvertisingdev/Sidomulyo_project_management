{{-- 📈 Modal Update Progress --}}
<div x-show="openProgress && productionId"
     style="display:none;"
     class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-lg w-full overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center p-4 border-b dark:border-gray-600">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                📈 Update Progress Produksi
            </h2>
            <button @click="openProgress = false; productionId = null"
                    class="text-gray-600 dark:text-gray-300 hover:text-red-500">
                ❌
            </button>
        </div>

        <form method="POST" 
              :action="'{{ url('produksi') }}/' + productionId + '/progress'" 
              enctype="multipart/form-data" 
              class="p-6 space-y-4">
            @csrf

            {{-- Judul Progress --}}
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Judul Progress</label>
                <input type="text" name="title" required
                       placeholder="Contoh: Finishing, QC, Packing"
                       class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
            </div>

            {{-- Status Progress --}}
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <select name="status" required
                        class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                    <option value="pending">⏳ Pending</option>
                    <option value="in_progress">⚙️ Sedang Dikerjakan</option>
                    <option value="done">✅ Selesai</option>
                </select>
            </div>

            {{-- Jumlah Selesai --}}
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah Selesai (pcs)</label>
                <input type="number" name="ready_qty" min="0" required
                       class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan</label>
                <textarea name="note" rows="3"
                          class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white"></textarea>
            </div>

            {{-- Foto --}}
            <div>
                <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Upload Foto</label>
                <input type="file" name="photo" accept="image/*"
                       class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-2 pt-4 border-t dark:border-gray-600">
                <button type="button"
                        @click="openProgress = false; productionId = null"
                        class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 text-sm">
                    ❌ Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                    ✅ Simpan Progress
                </button>
            </div>
        </form>
    </div>
</div>
