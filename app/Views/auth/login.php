<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staf - Kecamatan Sematu Jaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-lg shadow-sm border border-slate-200 w-full max-w-md">
        <div class="mb-6 text-center">
            <h1 class="text-xl font-bold text-blue-900">Portal Administrasi Staf</h1>
            <p class="text-xs text-slate-500 mt-1">Kecamatan Sematu Jaya & Pemerintah Desa</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border border-red-300 text-red-700 p-3 rounded text-xs mb-4">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('sukses')): ?>
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-700 p-3 rounded text-xs mb-4">
                <?= esc(session()->getFlashdata('sukses')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                <input type="text" name="username" required autofocus class="w-full border border-slate-300 rounded p-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded p-2 text-sm">
            </div>
            <button type="submit" class="w-full bg-blue-900 text-white py-2 rounded text-sm font-semibold hover:bg-blue-800">
                Masuk ke Sistem
            </button>
        </form>
    </div>
</body>

</html>