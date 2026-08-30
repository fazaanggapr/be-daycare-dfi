@extends('layouts.app')
@section('title', 'Dashboard Utama - DayCare')
@section('content')

<div class="space-y-6">
    <!-- Top Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
        <div>
            <h1 class="text-2xl font-bold font-heading text-slate-800">Dashboard Utama</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pemantauan aktivitas harian & perkembangan anak</p>
        </div>
        <div class="flex items-center space-x-3">
            <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-100">
                <i class="fas fa-calendar-day mr-2 text-purple-500"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </span>
            <div class="flex items-center space-x-2 bg-slate-100 px-3 py-1.5 rounded-xl">
                <div class="h-6 w-6 rounded-full bg-purple-600 text-white flex items-center justify-center text-xs font-bold">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
                <span class="text-xs font-semibold text-slate-700">{{ Auth::user()->name }}</span>
            </div>
        </div>
    </div>

    @session('success')
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm text-sm text-emerald-800 flex items-center space-x-3">
            <i class="fas fa-circle-check text-emerald-500 text-lg"></i>
            <div>{{ $value }}</div>
        </div>
    @endsession

    <!-- Welcome Hero Card -->
    <div class="relative overflow-hidden bg-gradient-to-r from-purple-700 via-purple-800 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-purple-900/10 animate-fade-in-up">
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center space-x-2 px-3 py-1 bg-white/15 backdrop-blur-md rounded-full text-xs font-medium text-purple-100 border border-white/20">
                    <i class="fas fa-sparkles text-amber-300"></i>
                    <span>Selamat Datang</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-white">
                    Halo, {{ Auth::user()->name }} 👋
                </h2>
                <p class="text-purple-100/90 text-xs sm:text-sm max-w-xl leading-relaxed">
                    Anda masuk sebagai 
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-400 text-slate-900 capitalize shadow-sm">
                        {{ Auth::user()->role }}
                    </span>. Pantau dan kelola aktivitas anak-anak Anda dengan nyaman.
                </p>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Main Content Area (8 Cols) -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Selected Child Information Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 animate-fade-in-up delay-100">
                <div class="flex items-center justify-between pb-5 mb-6 border-b border-slate-100">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center text-lg shadow-inner">
                            <i class="fas fa-child"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold font-heading text-slate-800">Informasi Anak</h3>
                            <p class="text-xs text-slate-400">Ringkasan status harian anak yang dipilih</p>
                        </div>
                    </div>
                </div>

                @if($selectedChild)
                    <div class="space-y-6">
                        <!-- Child Profile Header -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-purple-50/60 rounded-2xl border border-purple-100/80 gap-4">
                            <div class="flex items-center space-x-4">
                                <div class="h-14 w-14 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white flex items-center justify-center text-xl font-bold font-heading shadow-md shadow-purple-600/20 ring-4 ring-white">
                                    {{ strtoupper(substr($selectedChild->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold font-heading text-slate-800">{{ $selectedChild->nama }}</h4>
                                    <span class="inline-block px-2.5 py-0.5 bg-white text-slate-500 rounded-md text-xs font-medium border border-slate-200 shadow-2xs">
                                        ID Anak: #{{ $selectedChild->id }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-left sm:text-right">
                                <span class="text-xs text-slate-400 block">Status Per</span>
                                <span class="text-xs font-semibold text-purple-700 bg-white px-3 py-1 rounded-full border border-purple-100 inline-block mt-0.5">
                                    {{ \Carbon\Carbon::now()->format('d M Y') }}
                                </span>
                            </div>
                        </div>

                        <!-- Status Cards Grid (3 Columns) -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- Food Status Card -->
                            <div class="bg-slate-50/80 hover:bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs hover-lift transition-all">
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="h-9 w-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-sm">
                                        <i class="fas fa-utensils"></i>
                                    </div>
                                    <h5 class="font-bold text-sm font-heading text-slate-800">Makan</h5>
                                </div>
                                <div class="space-y-2 text-xs">
                                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                                        <span class="text-slate-500">Pagi</span>
                                        <span class="font-semibold {{ $selectedChild->makan_pagi ? 'text-emerald-600' : 'text-slate-400' }}">
                                            {{ $selectedChild->makan_pagi ?? 'Belum' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                                        <span class="text-slate-500">Siang</span>
                                        <span class="font-semibold {{ $selectedChild->makan_siang ? 'text-emerald-600' : 'text-slate-400' }}">
                                            {{ $selectedChild->makan_siang ?? 'Belum' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-1">
                                        <span class="text-slate-500">Sore</span>
                                        <span class="font-semibold {{ $selectedChild->makan_sore ? 'text-emerald-600' : 'text-slate-400' }}">
                                            {{ $selectedChild->makan_sore ?? 'Belum' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Sleep Status Card -->
                            <div class="bg-slate-50/80 hover:bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs hover-lift transition-all">
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="h-9 w-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-sm">
                                        <i class="fas fa-bed"></i>
                                    </div>
                                    <h5 class="font-bold text-sm font-heading text-slate-800">Tidur</h5>
                                </div>
                                <div class="space-y-2 text-xs">
                                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                                        <span class="text-slate-500">Pagi</span>
                                        <span class="font-semibold text-indigo-600">
                                            {{ $selectedChild->tidur_pagi ?? 0 }} kali
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                                        <span class="text-slate-500">Siang</span>
                                        <span class="font-semibold text-indigo-600">
                                            {{ $selectedChild->tidur_siang ?? 0 }} kali
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-1">
                                        <span class="text-slate-500">Total Hari Ini</span>
                                        <span class="font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md">
                                            {{ ($selectedChild->tidur_sore ?? 0) + ($selectedChild->tidur_siang ?? 0) + ($selectedChild->tidur_pagi ?? 0) }} kali
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Activity Status Card -->
                            @php
                                $todayHistory = $selectedChild->histories()->whereDate('tanggal', today())->first();
                            @endphp
                            <div class="bg-slate-50/80 hover:bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs hover-lift transition-all">
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="h-9 w-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-sm">
                                        <i class="fas fa-person-running"></i>
                                    </div>
                                    <h5 class="font-bold text-sm font-heading text-slate-800">Aktivitas</h5>
                                </div>
                                @if ($todayHistory)
                                    <div class="space-y-2 text-xs">
                                        <div class="py-1 border-b border-slate-100">
                                            <span class="text-slate-400 block text-[10px]">Outdoor</span>
                                            <span class="font-medium text-slate-700 truncate block">
                                                {{ $todayHistory->kegiatan_outdoor ? implode(', ', (array)json_decode($todayHistory->kegiatan_outdoor, true)) : 'Tidak ada' }}
                                            </span>
                                        </div>
                                        <div class="py-1">
                                            <span class="text-slate-400 block text-[10px]">Indoor</span>
                                            <span class="font-medium text-slate-700 truncate block">
                                                {{ $todayHistory->kegiatan_indoor ? implode(', ', (array)json_decode($todayHistory->kegiatan_indoor, true)) : 'Tidak ada' }}
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <div class="py-4 text-center text-xs text-slate-400">
                                        Belum ada aktivitas hari ini
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <div class="h-16 w-16 rounded-2xl bg-purple-50 text-purple-400 flex items-center justify-center text-2xl mb-3">
                            <i class="fas fa-child"></i>
                        </div>
                        <p class="font-semibold text-slate-700 text-sm">Belum Ada Anak Terpilih</p>
                        <p class="text-xs text-slate-400 mt-1">Pilih nama anak dari daftar di sebelah kanan</p>
                    </div>
                @endif
            </div>

            <!-- History Section -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 animate-fade-in-up delay-200">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-lg">
                            <i class="fas fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold font-heading text-slate-800">Riwayat Harian</h3>
                            <p class="text-xs text-slate-400">Catatan perkembangan 5 hari terakhir</p>
                        </div>
                    </div>
                </div>
                
                @if($selectedChild && isset($history) && count($history) > 0)
                    <div class="space-y-3">
                        @foreach($history as $item)
                            <div class="p-4 bg-slate-50/70 rounded-2xl border border-slate-100 hover:bg-white hover:shadow-xs transition-all">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-8 w-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-xs">
                                            <i class="fas fa-calendar-day"></i>
                                        </div>
                                        <span class="font-bold text-sm text-slate-800">{{ $item->tanggal }}</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mt-3 pt-3 border-t border-slate-200/60 text-xs">
                                    <div>
                                        <span class="text-slate-400 block text-[10px] uppercase font-semibold">Makan</span>
                                        <span class="text-slate-700 font-medium">
                                            {{ $item->makan_pagi ? 'Pagi ✓ ' : '' }}
                                            {{ $item->makan_siang ? 'Siang ✓ ' : '' }}
                                            {{ $item->makan_sore ? 'Sore ✓' : '' }}
                                            @if(!$item->makan_pagi && !$item->makan_siang && !$item->makan_sore)
                                                -
                                            @endif
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block text-[10px] uppercase font-semibold">Tidur</span>
                                        <span class="text-slate-700 font-medium">
                                            {{ $item->tidur_pagi ? $item->tidur_pagi . ' kali' : '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 bg-slate-50 rounded-2xl text-center text-slate-400 text-xs border border-dashed border-slate-200">
                        <i class="fas fa-calendar-xmark text-2xl mb-2 block opacity-50"></i>
                        Tidak ada catatan riwayat yang tersedia.
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Sidebar Area (4 Cols) -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 sticky top-6 animate-fade-in-up delay-300">
                <div class="flex items-center space-x-3 mb-5">
                    <div class="h-10 w-10 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center text-lg">
                        <i class="fas fa-users-viewfinder"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold font-heading text-slate-800">Daftar Anak Anda</h3>
                        <p class="text-xs text-slate-400">Pilih anak untuk lihat detail</p>
                    </div>
                </div>
                
                @if($children->count() > 0)
                    <div class="space-y-2">
                        @foreach($children as $child)
                            <a href="{{ route('dashboard', ['child_id' => $child->id]) }}" 
                               class="flex items-center justify-between p-3.5 rounded-2xl transition-all duration-200 border 
                               {{ $selectedChild && $selectedChild->id == $child->id 
                                  ? 'bg-purple-600 text-white border-purple-600 shadow-md shadow-purple-600/20 font-medium scale-[1.02]' 
                                  : 'bg-slate-50/80 hover:bg-purple-50/60 text-slate-700 border-slate-100 hover:border-purple-100' }}">
                                <div class="flex items-center space-x-3">
                                    <div class="h-10 w-10 rounded-xl flex items-center justify-center font-bold text-sm 
                                        {{ $selectedChild && $selectedChild->id == $child->id ? 'bg-white/20 text-white' : 'bg-purple-100 text-purple-700' }}">
                                        {{ strtoupper(substr($child->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm">{{ $child->nama }}</p>
                                        <p class="text-[11px] {{ $selectedChild && $selectedChild->id == $child->id ? 'text-purple-200' : 'text-slate-400' }}">ID: #{{ $child->id }}</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-xs opacity-60"></i>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 bg-slate-50 rounded-2xl text-center text-slate-400 text-xs border border-dashed border-slate-200">
                        Belum ada data anak terdaftar.
                    </div>
                @endif
                
                <div class="mt-6 pt-5 border-t border-slate-100">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Tindakan Cepat</h4>
                    @if (!empty($selectedChild) && !empty($selectedChild->id))
                        <a href="{{ route('children.history', ['id' => $selectedChild->id, 'type' => 'null']) }}"
                           class="flex items-center justify-center p-3.5 bg-gradient-to-r from-purple-50 to-indigo-50 hover:from-purple-100 hover:to-indigo-100 border border-purple-100 rounded-xl text-purple-700 text-xs font-bold transition-all shadow-2xs">
                            <i class="fas fa-file-invoice text-sm mr-2"></i>
                            Laporan Lengkap Anak
                        </a>
                    @else
                        <div class="text-xs text-slate-400 text-center italic py-2">
                            Pilih anak untuk melihat laporan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="mt-12 py-6 border-t border-slate-200/60 text-center text-xs text-slate-400">
    &copy; {{ date('Y') }} DayCare Portal Management. All rights reserved.
</footer>

@endsection