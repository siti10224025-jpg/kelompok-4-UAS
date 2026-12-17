<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Konseling Psikologi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-sm border w-full max-w-md">
        <h1 class="text-2xl font-bold text-emerald-800 mb-1">Sistem Konseling Psikologi</h1>
        <p class="text-sm text-slate-500 mb-6">Masuk sebagai Pasien, Admin Klinik, atau Psikolog</p>
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="email" required class="w-full border rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-medium mb-1">Kata Sandi</label><input type="password" name="password" required class="w-full border rounded-lg px-3 py-2"></div>
            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-2.5 rounded-lg">Masuk</button>
        </form>
        <p class="text-sm text-center text-slate-600 mt-4">Belum punya akun pasien? <a href="{{ route('register') }}" class="text-emerald-700 font-semibold underline">Daftar di sini</a></p>
        <div class="mt-6 p-3 bg-slate-50 rounded-lg text-xs text-slate-600 space-y-1">
            <p class="font-bold">Akun Uji Coba (Password: password):</p>
            <p>• Admin: admin@konseling.test</p>
            <p>• Pasien: rina@konseling.test</p>
            <p>• Psikolog: nabila@konseling.test</p>
        </div>
    </div>
</body>
</html>