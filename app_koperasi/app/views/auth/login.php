<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { colors: { koperasi: { 50: '#f0fdfa', 500: '#14b8a6', 600: '#0d9488', 900: '#134e4a', } } } } }
    </script>
</head>
<body class="bg-slate-50 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-100 w-full max-w-md animate-fade-in transform transition-all hover:scale-[1.01]">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-koperasi-50 text-koperasi-500 mb-4 shadow-sm">
                <i class="fa-solid fa-leaf text-3xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Masuk ke Kopita</h2>
            <p class="text-sm text-slate-500 mt-1">Sistem Informasi Koperasi Digital</p>
        </div>

        <form action="<?= BASEURL; ?>/index.php?url=auth/proses_login" method="post" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <input type="text" name="username" class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:border-koperasi-500 focus:ring-1 focus:ring-koperasi-500 transition-all text-slate-700 font-medium bg-slate-50/50" placeholder="Masukkan username" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input type="password" id="passwordInput" name="password" class="w-full pl-10 pr-12 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:border-koperasi-500 focus:ring-1 focus:ring-koperasi-500 transition-all text-slate-700 font-medium bg-slate-50/50" placeholder="••••••••" required>
                    
                    <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-koperasi-500 transition-colors">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full py-3 mt-4 bg-koperasi-500 text-white rounded-xl hover:bg-koperasi-600 transition-all font-bold shadow-lg shadow-koperasi-500/30 flex items-center justify-center gap-2">
                Masuk Sistem <i class="fa-solid fa-arrow-right text-sm"></i>
            </button>
        </form>

        <div class="mt-8 text-center text-xs text-slate-400 font-medium">
            &copy; 2026 Aplikasi Koperasi Kopita
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>