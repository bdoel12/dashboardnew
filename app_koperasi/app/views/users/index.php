<div class="animate-fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Pengguna</h1>
            <p class="text-slate-500 text-sm">Kelola akun Admin, Staff, dan User koperasi.</p>
        </div>
        <button type="button" onclick="openModalUserTambah()" class="px-5 py-2.5 bg-koperasi-500 text-white rounded-xl hover:bg-koperasi-600 transition-all shadow-lg font-medium flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-user-plus"></i> Tambah User
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-100">
                    <th class="py-4 px-6 font-semibold">Nama Lengkap</th>
                    <th class="py-4 px-6 font-semibold">Username</th>
                    <th class="py-4 px-6 font-semibold text-center">Role Akses</th>
                    <th class="py-4 px-6 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php if(isset($data['users']) && is_array($data['users'])) : ?>
                    <?php foreach($data['users'] as $usr) : ?>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-6 font-medium text-slate-700"><?= htmlspecialchars($usr['nama']); ?></td>
                        <td class="py-4 px-6 text-slate-600 font-mono text-sm"><?= htmlspecialchars($usr['username']); ?></td>
                        <td class="py-4 px-6 text-center">
                            <?php 
                                $bg = 'bg-slate-100 text-slate-600';
                                if($usr['role'] == 'Admin') $bg = 'bg-purple-100 text-purple-700 border border-purple-200';
                                if($usr['role'] == 'Staff') $bg = 'bg-blue-100 text-blue-700 border border-blue-200';
                                if($usr['role'] == 'User') $bg = 'bg-emerald-100 text-emerald-700 border border-emerald-200';
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?= $bg; ?>"><?= $usr['role']; ?></span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                <button type="button" onclick="openModalUserUbah(<?= $usr['id']; ?>)" class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors cursor-pointer" title="Edit Akun"><i class="fa-solid fa-pen text-sm"></i></button>
                                
                                <?php if($usr['id'] != $_SESSION['user_id']) : ?>
                                <a href="<?= BASEURL; ?>/index.php?url=users/hapus/<?= $usr['id']; ?>" onclick="return confirm('Yakin ingin menghapus akun <?= $usr['username']; ?>?');" class="w-9 h-9 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus Akun"><i class="fa-solid fa-trash text-sm"></i></a>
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

<div id="modalUser" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm items-center justify-center transition-opacity" style="display: none;">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl transform scale-95 transition-transform" id="modalUserContent">
        <div class="flex justify-between items-center mb-5 border-b border-slate-100 pb-4">
            <h3 class="text-lg font-bold text-slate-800" id="modalUserTitle">Tambah User Baru</h3>
            <button type="button" onclick="closeModalUser()" class="text-slate-400 hover:text-red-500 transition-colors"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>
        
        <form action="<?= BASEURL; ?>/index.php?url=users/tambah" method="post" id="formUser">
            <input type="hidden" name="id" id="user_id">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama_user" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username Login</label>
                    <input type="text" name="username" id="username_user" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password <span class="text-xs text-red-500 font-normal italic" id="passHelp"></span></label>
                    <input type="password" name="password" id="password_user" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500" required placeholder="Minimal 6 karakter">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Role (Hak Akses)</label>
                    <select name="role" id="role_user" class="w-full border border-slate-200 rounded-lg px-4 py-2 focus:outline-none focus:border-koperasi-500 bg-white" required>
                        <option value="Admin">Admin (Bisa Semua)</option>
                        <option value="Staff">Staff (Hanya Edit & Lihat)</option>
                        <option value="User">User (Anggota Biasa)</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end gap-3">
                <button type="button" onclick="closeModalUser()" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition-colors font-medium">Batal</button>
                <button type="submit" class="px-4 py-2 bg-koperasi-500 text-white rounded-lg hover:bg-koperasi-600 transition-colors shadow-sm font-medium">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalUserTambah() {
        document.getElementById('modalUserTitle').innerText = 'Tambah User Baru';
        document.getElementById('formUser').action = '<?= BASEURL; ?>/index.php?url=users/tambah';
        
        // Bersihkan input
        document.getElementById('user_id').value = '';
        document.getElementById('nama_user').value = '';
        document.getElementById('username_user').value = '';
        document.getElementById('password_user').value = '';
        document.getElementById('role_user').value = 'User'; // Default
        
        // Wajib isi password untuk user baru
        document.getElementById('password_user').required = true;
        document.getElementById('passHelp').innerText = '';
        
        document.getElementById('modalUser').style.display = 'flex';
    }

    function closeModalUser() {
        document.getElementById('modalUser').style.display = 'none';
    }

    async function openModalUserUbah(id) {
        document.getElementById('modalUserTitle').innerText = 'Edit Akun User';
        document.getElementById('formUser').action = '<?= BASEURL; ?>/index.php?url=users/ubah';
        
        const formData = new FormData();
        formData.append('id', id);
        
        try {
            const response = await fetch('<?= BASEURL; ?>/index.php?url=users/getubah', { method: 'POST', body: formData });
            const data = await response.json();
            
            document.getElementById('user_id').value = data.id;
            document.getElementById('nama_user').value = data.nama;
            document.getElementById('username_user').value = data.username;
            document.getElementById('role_user').value = data.role;
            
            // Password kosongkan, tidak diwajibkan isi
            document.getElementById('password_user').value = '';
            document.getElementById('password_user').required = false;
            document.getElementById('passHelp').innerText = '(Kosongkan jika tidak mau ganti password)';
            
            document.getElementById('modalUser').style.display = 'flex';
        } catch (error) {
            alert('Gagal tarik data! Cek koneksi.');
        }
    }
</script>