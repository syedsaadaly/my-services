<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Saad Dev Services</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F9F8F5] flex items-center justify-center p-4">

    <div class="w-full max-w-sm">

        <div class="text-center mb-8">
            <div class="text-2xl font-bold text-[#111111]">Saad<span class="text-[#4F46E5]">Dev</span></div>
            <p class="text-xs text-[#888888] mt-2">Admin Panel</p>
        </div>

        <div class="bg-white border border-[#E5E4E0] rounded-2xl p-8 shadow-sm">
            <h1 class="text-lg font-bold text-[#111111] mb-6">Sign In</h1>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 mb-5 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="form-input" placeholder="admin@services.test">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#444444] mb-1.5">Password</label>
                    <input type="password" name="password" required class="form-input" placeholder="••••••••">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded">
                    <label for="remember" class="text-xs text-[#666666]">Remember me</label>
                </div>
                <button type="submit" class="btn-primary w-full justify-center py-3 mt-2">
                    Sign In
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-[#888888] mt-6">
            <a href="{{ route('home') }}" class="hover:text-[#111111]">← Back to website</a>
        </p>
    </div>

</body>
</html>
