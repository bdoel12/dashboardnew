<aside class="w-64 bg-white border-r border-slate-100 flex flex-col justify-between h-screen fixed left-0 top-0 z-40">
    <div>
        <div class="h-16 flex items-center px-6 border-b border-slate-100">
            <i class="fa-solid fa-leaf text-koperasi-500 text-xl mr-2"></i>
            <span class="text-xl font-bold text-slate-800 tracking-tight">Kopita</span>
        </div>

        <div class="px-6 py-4 border-b border-slate-50 bg-slate-50/50">
            <p class="text-sm font-bold text-slate-800 truncate"><?= isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pengguna'; ?></p>
            <p class="text-xs text-koperasi-600 font-medium mt-0.5"><i class="fa-solid fa-shield-halved mr-1"></i> <?= isset($_SESSION['role']) ? $_SESSION['role'] : 'Guest'; ?></p>
        </div>

        <nav class="p-4 space-y-1">
            <a href="<?= BASEURL; ?>/index.php?url=home" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors text-slate-600 hover:bg-slate-50 hover:text-koperasi-600">
                <i class="fa-solid fa-gauge-high w-5 text-center"></i> Dashboard
            </a>
            <a href="<?= BASEURL; ?>/index.php?url=barang" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors text-slate-600 hover:bg-slate-50 hover:text-koperasi-600">
                <i class="fa-solid fa-box w-5 text-center"></i> Data Barang
            </a>
            
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'Admin') : ?>
            <a href="<?= BASEURL; ?>/index.php?url=users" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors text-slate-600 hover:bg-slate-50 hover:text-koperasi-600">
                <i class="fa-solid fa-users-gear w-5 text-center"></i> Manajemen User
            </a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="p-4 border-t border-slate-100">
        <a href="<?= BASEURL; ?>/index.php?url=auth/logout" onclick="return confirm('Yakin ingin keluar dari sistem?');" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition-colors text-red-500 hover:bg-red-50 hover:text-red-600">
            <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i> Keluar (Logout)
        </a>
    </div>
</aside>

<div class="ml-64 w-full h-screen overflow-y-auto bg-slate-50/50 pb-10">
    <main class="p-6 md:p-8">