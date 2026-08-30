<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - DayCare System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/e16c014aae.js" crossorigin="anonymous"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-purple-950 to-indigo-950 p-4 font-sans antialiased">
    <div class="w-full max-w-4xl bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden flex flex-col lg:flex-row border border-white/20">
        <!-- Brand Side -->
        <div class="hidden lg:flex w-1/2 relative bg-cover bg-center min-h-[520px]" style="background-image: url('https://images.pexels.com/photos/3661351/pexels-photo-3661351.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2');">
            <div class="absolute inset-0 bg-gradient-to-t from-purple-950/90 via-purple-900/60 to-black/30 p-10 flex flex-col justify-between">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white border border-white/30">
                        <i class="fas fa-child text-xl"></i>
                    </div>
                    <span class="text-white font-heading font-bold text-lg">DayCare Management</span>
                </div>
                <div>
                    <h1 class="text-white text-3xl font-heading font-extrabold leading-tight mb-3">Buat Akun Baru</h1>
                    <p class="text-purple-200 text-sm leading-relaxed">Daftarkan pengguna atau pengasuh baru untuk mengelola aktivitas anak.</p>
                </div>
            </div>
        </div>
        
        <!-- Form Side -->
        <div class="w-full lg:w-1/2 p-8 sm:p-12 flex flex-col justify-center">
            <div class="text-center mb-6">
                <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-purple-100 text-purple-700 mb-3 shadow-inner ring-4 ring-purple-50">
                    <i class="fas fa-user-plus text-xl"></i>
                </div>
                <h2 class="text-2xl font-heading font-bold text-slate-800">Form Pendaftaran</h2>
                <p class="text-sm text-slate-500 mt-1">Lengkapi data pengguna di bawah ini</p>
            </div>
            
            <!-- Error Alert -->
            @if ($errors->any())
                <div class="mb-5 p-3.5 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl text-rose-700 text-xs sm:text-sm space-y-1">
                    <div class="flex items-center font-semibold mb-1">
                        <i class="fas fa-circle-exclamation mr-2"></i> Periksa kembali data input:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fas fa-user text-sm"></i>
                        </span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all text-sm text-slate-800 placeholder-slate-400" placeholder="Nama pengasuh / pengguna" required autofocus>
                    </div>
                </div>
                
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fas fa-envelope text-sm"></i>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all text-sm text-slate-800 placeholder-slate-400" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Peran (Role)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fas fa-user-shield text-sm"></i>
                        </span>
                        <select id="role" name="role" required class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all text-sm text-slate-800">
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User (Pengasuh / Orang Tua)</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Password</label>
                        <input type="password" id="password" name="password" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all text-sm text-slate-800" placeholder="••••••••" required>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all text-sm text-slate-800" placeholder="••••••••" required>
                    </div>
                </div>
                
                <button type="submit" class="w-full py-3 px-6 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-heading font-semibold rounded-xl shadow-lg shadow-purple-600/30 hover:shadow-purple-600/50 transition-all duration-200 transform hover:-translate-y-0.5 mt-2">
                    Daftar Akun
                </button>
                
                <p class="text-center text-xs text-slate-500 pt-2">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline">Masuk disini</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>