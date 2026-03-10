<div class="animate-fade-in" style="animation-delay: 0.1s;">
    <h1 class="text-2xl font-bold text-slate-800">Ringkasan Koperasi</h1>
    <p class="text-slate-500 text-sm mt-1">Pantau performa simpan pinjam dan aktivitas anggota hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-fade-in mt-6" style="animation-delay: 0.2s;">
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium">Total Anggota</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1"><?= isset($data['total_anggota']) ? number_format($data['total_anggota'], 0, ',', '.') : '0'; ?></h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500"><i class="fa-solid fa-users"></i></div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium">Total Simpanan</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">Rp <?= isset($data['total_simpanan']) ? number_format($data['total_simpanan'], 0, ',', '.') : '0'; ?></h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500"><i class="fa-solid fa-vault"></i></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium">Total Pinjaman Aktif</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">Rp 1.8M</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-amber-50 flex items-center justify-center text-amber-500"><i class="fa-solid fa-hand-holding-dollar"></i></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium">Sisa Hasil Usaha (SHU)</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">Rp 350Jt</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-koperasi-50 flex items-center justify-center text-koperasi-500"><i class="fa-solid fa-chart-line"></i></div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in mt-6" style="animation-delay: 0.3s;">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-slate-800">Statistik Keuangan Tahun Ini</h2>
        </div>
        <div class="relative h-72 w-full"><canvas id="financeChart"></canvas></div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-slate-800">Transaksi Terakhir</h2>
        </div>
        <div class="flex-1 space-y-4">
            <?php if(isset($data['trx_terakhir']) && !empty($data['trx_terakhir'])) : ?>
                <?php foreach($data['trx_terakhir'] as $trx) : ?>
                <div class="flex items-center gap-4 p-3 hover:bg-slate-50 rounded-xl transition-colors">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-arrow-down"></i></div>
                    <div class="flex-1">
                        <h4 class="text-sm font-semibold text-slate-800"><?= $trx['nama_anggota']; ?></h4>
                        <p class="text-xs text-slate-500"><?= $trx['jenis_transaksi']; ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-emerald-600">+Rp <?= number_format($trx['nominal'], 0, ',', '.'); ?></p>
                        <p class="text-xs text-slate-400"><?= $trx['tanggal']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-sm text-slate-400 text-center py-4">Belum ada data transaksi.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in mt-6" style="animation-delay: 0.4s;">
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col items-center">
        <div class="w-full flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-slate-800">Pencapaian SHU</h2>
        </div>
        <div class="relative w-48 h-48 mt-2">
            <canvas id="circleChart"></canvas>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-3xl font-extrabold text-koperasi-600">78%</span>
                <span class="text-xs font-medium text-slate-400 uppercase tracking-wider mt-1">Tercapai</span>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Data Barang (Unit Usaha)</h2>
            </div>
            <a href="<?= BASEURL; ?>/index.php?url=barang" class="px-4 py-2 bg-koperasi-500 text-white rounded-lg hover:bg-koperasi-600 transition-colors shadow-sm text-sm font-medium flex items-center gap-2">
                <i class="fa-solid fa-arrow-right"></i> Kelola Data Barang
            </a>
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-100">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold">Kode</th>
                        <th class="py-3 px-4 font-semibold">Nama Barang</th>
                        <th class="py-3 px-4 font-semibold text-right">Harga Jual</th>
                        <th class="py-3 px-4 font-semibold text-center">Stok</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    <?php if(isset($data['barang']) && !empty($data['barang'])) : ?>
                        <?php foreach($data['barang'] as $brg) : ?>
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3 px-4 font-medium text-slate-800"><?= $brg['kode']; ?></td>
                                <td class="py-3 px-4"><?= $brg['nama']; ?></td>
                                <td class="py-3 px-4 text-right font-medium">Rp <?= number_format($brg['harga_jual'], 0, ',', '.'); ?></td>
                                <td class="py-3 px-4 text-center font-medium <?= ($brg['stok'] <= $brg['min_stok']) ? 'text-amber-600' : ''; ?>"><?= $brg['stok']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="4" class="py-4 px-4 text-center text-slate-400">Data barang belum tersedia.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>