<div class="animate-fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Data Barang</h1>
            <p class="text-slate-500 text-sm">Tambah, edit, atau hapus inventaris koperasi.</p>
        </div>
        <button type="button" onclick="openModalTambah()" class="px-5 py-2.5 bg-koperasi-500 text-white rounded-xl hover:bg-koperasi-600 transition-all shadow-lg shadow-koperasi-100 font-medium flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus"></i> Tambah Barang
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-100">
                    <th class="py-4 px-6 font-semibold">Kode</th>
                    <th class="py-4 px-6 font-semibold">Nama Barang</th>
                    <th class="py-4 px-6 font-semibold text-right">Harga Jual</th>
                    <th class="py-4 px-6 font-semibold text-center">Stok</th>
                    <th class="py-4 px-6 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php if(isset($data['brg']) && is_array($data['brg'])) : ?>
                    <?php foreach($data['brg'] as $brg) : ?>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-6 font-medium text-slate-700"><?= $brg['kode']; ?></td>
                        <td class="py-4 px-6 text-slate-600"><?= $brg['nama']; ?></td>
                        <td class="py-4 px-6 text-right font-semibold text-koperasi-600">Rp <?= number_format($brg['harga_jual'], 0, ',', '.'); ?></td>
                        <td class="py-4 px-6 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?= ($brg['stok'] > $brg['min_stok']) ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600'; ?>">
                                <?= $brg['stok']; ?>
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="<?= BASEURL; ?>/index.php?url=barang/detail/<?= $brg['id']; ?>" class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Detail"><i class="fa-solid fa-eye text-sm"></i></a>
                                
                                <button type="button" onclick="openModalUbah(<?= $brg['id']; ?>)" class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors cursor-pointer" title="Ubah"><i class="fa-solid fa-pen text-sm"></i></button>
                                
                                <?php if($_SESSION['role'] != 'Staff') : ?>
                                <a href="<?= BASEURL; ?>/index.php?url=barang/hapus/<?= $brg['id']; ?>" onclick="return confirm('Yakin ingin menghapus <?= $brg['nama']; ?>?');" class="w-9 h-9 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus"><i class="fa-solid fa-trash text-sm"></i></a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalBarang" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm items-center justify-center transition-opacity" style="display: none;">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-xl transform scale-95 transition-transform" id="modalContent">
        <div class="flex justify-between items-center mb-5 border-b border-slate-100 pb-4">
            <h3 class="text-lg font-bold text-slate-800" id="modalTitle">Tambah Data Barang</h3>
            <button type="button" onclick="closeModal()" class="text-slate-400 hover:text-red-500 transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>
        
        <form action="<?= BASEURL; ?>/index.php?url=barang/tambah" method="post" id="formBarang">
            <input type="hidden" name="id" id="id">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Barang</label>
                    <input type="text" name="kode" id="kode" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500 focus:ring-1 focus:ring-koperasi-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Barang</label>
                    <input type="text" name="nama" id="nama" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500 focus:ring-1 focus:ring-koperasi-500" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga Beli (Rp)</label>
                        <input type="number" name="harga_beli" id="harga_beli" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500 focus:ring-1 focus:ring-koperasi-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" id="harga_jual" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500 focus:ring-1 focus:ring-koperasi-500" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                        <input type="number" name="stok" id="stok" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500 focus:ring-1 focus:ring-koperasi-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Batas Min Stok</label>
                        <input type="number" name="min_stok" id="min_stok" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500 focus:ring-1 focus:ring-koperasi-500" required>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition-colors font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 bg-koperasi-500 text-white rounded-lg hover:bg-koperasi-600 transition-colors shadow-sm font-medium">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalTambah() {
        document.getElementById('modalTitle').innerText = 'Tambah Data Barang';
        document.getElementById('formBarang').action = '<?= BASEURL; ?>/index.php?url=barang/tambah';
        document.getElementById('id').value = '';
        document.getElementById('kode').value = '';
        document.getElementById('nama').value = '';
        document.getElementById('harga_beli').value = '';
        document.getElementById('harga_jual').value = '';
        document.getElementById('stok').value = '';
        document.getElementById('min_stok').value = '';
        document.getElementById('modalBarang').style.display = 'flex';
    }

    function closeModal() { document.getElementById('modalBarang').style.display = 'none'; }

    async function openModalUbah(id) {
        document.getElementById('modalTitle').innerText = 'Ubah Data Barang';
        document.getElementById('formBarang').action = '<?= BASEURL; ?>/index.php?url=barang/ubah';
        const formData = new FormData(); formData.append('id', id);
        try {
            const response = await fetch('<?= BASEURL; ?>/index.php?url=barang/getubah', { method: 'POST', body: formData });
            const data = await response.json();
            document.getElementById('id').value = data.id;
            document.getElementById('kode').value = data.kode;
            document.getElementById('nama').value = data.nama;
            document.getElementById('harga_beli').value = data.harga_beli;
            document.getElementById('harga_jual').value = data.harga_jual;
            document.getElementById('stok').value = data.stok;
            document.getElementById('min_stok').value = data.min_stok;
            document.getElementById('modalBarang').style.display = 'flex';
        } catch (error) { alert('Ups, gagal mengambil data!'); }
    }
</script>