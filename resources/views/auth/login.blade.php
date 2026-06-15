<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Arsip BPRS HIK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            900: '#1A3A5C'
                        },
                        teal: {
                            900: '#0D7A8A',
                            700: '#0a6a7a'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="h-full flex items-center justify-center p-4" style="background:linear-gradient(135deg,#1A3A5C,#0D7A8A)">
    <div class="w-full max-w-sm">

        {{-- Logo --}}
        <div class="text-center mb-8">
            {{-- <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center" style="background:rgba(255,255,255,.15)">
              <span class="text-white font-bold text-2xl">HK</span>
            </div> --}}

            <div style="display:flex;justify-content:center;margin-bottom:20px;">
                <div style="display:inline-flex;background-color:white;padding:5px;border-radius:5px;">
                    <img src="{{ asset('assets/img/hik-logo.png') }}" alt="Logo"
                        style="max-width:130px;height:auto;">
                </div>
            </div>


            <h1 class="text-2xl font-bold text-white">Sistem Arsip</h1>
            <p class="text-sm mt-1" style="color:#9ECFDA">PT BPR Syariah HIK Parahyangan</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-base font-semibold text-gray-900 mb-6">Masuk</h2>

            {{-- Error global --}}
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
                    <ul class="list-none space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Status (misal: setelah logout) --}}
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Form — action ke route('login.post') --}}
            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        autocomplete="email" placeholder="nama@hikp.co.id"
                        class="block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition
                        {{ $errors->has('email') ? 'border-red-300 bg-red-50' : 'border-gray-300' }}">
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        placeholder="••••••••"
                        class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox"
                        class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <label for="remember" class="ml-2 text-sm text-gray-600">Ingat saya</label>
                </div>

                <button type="submit"
                    class="w-full py-2.5 rounded-lg text-white font-semibold text-sm transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2"
                    style="background:#0D7A8A">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-xs mt-6" style="color:rgba(255,255,255,.4)">
            © {{ date('Y') }} PT BPR Syariah HIK Parahyangan · Kode Bank 620054
        </p>
    </div>
</body>

</html>
