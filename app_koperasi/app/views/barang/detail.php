<div class="animate-fade-in max-w-2xl mt-4">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        
        <div class="bg-koperasi-50 px-6 py-4 border-b border-koperasi-100 flex justify-between items-center">
            <div class="flex items-center gap-3 text-koperasi-900">
                <i class="fa-solid fa-box text-xl"></i>
                <h2 class="text-lg font-bold">Detail Info Barang</h2>
            </div>
            <a href="<?= BASEURL; ?>/barang" class="text-sm px-4 py-2 bg-white text-slate-600 rounded-lg border border-slate-200 hover:bg-slate-50 transition-colors font-medium">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
        
        <div class="p-6 md:p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                <div>
                    <p class="text-sm text-slate-400 font-medium mb-1">Kode Barang</p>
                    <p class="text-lg font-bold text-slate-800"><?= $data['brg']['kode']; ?></p>
                </div>
                <div>
                    <p class="text-sm text-slate-400 font-medium mb-1">Nama Barang</p>
                    <p class="text-lg font-bold text-slate-800"><?= $data['brg']['nama']; ?></p>
                </div>
                
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-sm text-slate-400 font-medium mb-1">Harga Beli (Modal)</p>
                    <p class="text-base font-semibold text-slate-700">Rp <?= number_format($data['brg']['harga_beli'], 0, ',', '.'); ?></p>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-sm text-slate-400 font-medium mb-1">Harga Jual (Konsumen)</p>
                    <p class="text-base font-bold text-emerald-600">Rp <?= number_format($data['brg']['harga_jual'], 0, ',', '.'); ?></p>
                </div>
                
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-sm text-slate-400 font-medium mb-1">Stok Tersedia</p>
                    <p class="text-base font-semibold text-slate-800">
                        <?= $data['brg']['stok']; ?> Unit
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-sm text-slate-400 font-medium mb-1">Batas Peringatan Stok (Min)</p>
                    <p class="text-base font-semibold text-slate-800"><?= $data['brg']['min_stok']; ?> Unit</p>
                </div>
            </div>
        </div>

    </div>
</div>