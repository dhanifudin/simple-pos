<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — POS UMKM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-sm">
        <h1 class="text-xl font-semibold text-center mb-6">Aplikasi POS/Kasir UMKM</h1>
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
            <x-flash />
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kata Sandi</label>
                    <input type="password" name="password" required
                           class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm">
                </div>
                <button type="submit"
                        class="w-full bg-slate-900 text-white rounded-md py-2 text-sm font-medium hover:bg-slate-800">
                    Masuk
                </button>
            </form>
            <p class="text-xs text-slate-400 mt-4 text-center">
                Demo: admin@pos.test / kasir@pos.test — password: <code>password</code>
            </p>
        </div>
    </div>
</body>
</html>
