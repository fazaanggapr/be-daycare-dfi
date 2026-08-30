@extends('layouts.app')
@section('title', 'Dashboard Anak')
@section('content')
<div class="space-y-6">
    <!-- Welcome Header Card -->
    <div class="bg-gradient-to-r from-purple-700 via-purple-800 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-purple-900/10 animate-fade-in-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 bg-white/15 backdrop-blur-md rounded-full text-xs font-medium text-purple-100 border border-white/20 mb-3">
                    <i class="fas fa-child text-purple-300"></i>
                    <span>Manajemen Data Anak</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-heading font-extrabold text-white">Selamat Datang, {{ Auth::user()->name }}</h2>
                <p class="text-purple-200 text-xs sm:text-sm mt-1">Kelola data dan status harian anak-anak di daycare Anda secara terpadu.</p>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-3.5 py-1.5 bg-white/10 backdrop-blur-md rounded-xl text-xs font-semibold text-purple-100 border border-white/15">
                    <i class="fas fa-users-check mr-1.5 text-purple-300"></i> {{ $children->count() }} Anak Terdaftar
                </span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-center animate-fade-in-up delay-200">
        <form method="GET" action="{{ route('dashboardanak') }}" class="w-full sm:w-auto">
            <div class="relative w-full sm:w-80">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Cari nama anak..." 
                    class="w-full pl-10 pr-10 py-3 rounded-2xl border border-slate-200 bg-white shadow-xs focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent text-sm text-slate-800 placeholder-slate-400"
                    value="{{ request('search') }}"
                >
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fas fa-magnifying-glass text-xs"></i>
                </div>
                @if(request('search'))
                    <a href="{{ route('dashboardanak') }}" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-rose-500 transition-colors">
                        <i class="fas fa-xmark text-sm"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table View Container -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-fade-in-up delay-300">
        <!-- Table Header Banner -->
        <div class="bg-gradient-to-r from-purple-800 to-indigo-900 px-6 py-4 flex items-center justify-between text-white">
            <div class="flex items-center space-x-3">
                <div class="h-9 w-9 rounded-xl bg-white/15 backdrop-blur-md flex items-center justify-center text-white">
                    <i class="fas fa-list-check"></i>
                </div>
                <h3 class="font-heading font-bold text-base">Daftar Anak & Status Pengisian</h3>
            </div>
        </div>

        <table class="w-full hidden md:table">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Anak</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Orang Tua</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status Pengisian</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
            @foreach ($children as $child)
            <tr class="hover:bg-purple-50/30 transition-colors">
                <td class="px-6 py-4 font-semibold text-slate-800">
                    <div class="flex items-center space-x-3">
                        <div class="h-8 w-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-xs font-bold font-heading">
                            {{ strtoupper(substr($child->nama, 0, 1)) }}
                        </div>
                        <span>{{ $child->nama }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-slate-600">{{ $child->user->name ?? '-' }}</td>
                <td class="px-6 py-4 text-slate-500 text-xs">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 font-medium">
                        {{ \Carbon\Carbon::parse($child->tanggal)->format('d-m-Y') }}
                    </span>
                </td>
                <td class="px-6 py-4">
                @php
                    $childHistory = $child->histories()->latest()->first();
                    $isComplete = !empty($childHistory) || !empty($child->makan_pagi) || !empty($child->kondisi) || !empty($child->nama_pendamping);
                @endphp

                    @if($isComplete)
                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <i class="fas fa-circle-check mr-1.5 text-xs text-emerald-600"></i> Lengkap
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-rose-100 text-rose-700 border border-rose-200">
                            <i class="fas fa-circle-xmark mr-1.5 text-xs text-rose-500"></i> Belum Lengkap
                        </span>
                    @endif
                </td>

                <td class="px-6 py-4 text-center">
                    <div class="flex items-center justify-center space-x-1.5">
                        <a href="{{ route('children.editStatus', ['id' => $child->id, 'type' => 'null']) }}" class="px-3 py-1.5 bg-purple-50 text-purple-700 hover:bg-purple-600 hover:text-white rounded-xl font-medium text-xs transition-all flex items-center space-x-1 shadow-2xs border border-purple-100">
                            <i class="fas fa-pen-to-square"></i>
                            <span>Update</span>
                        </a>
                        <button type="button" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white rounded-xl font-medium text-xs transition-all flex items-center space-x-1 shadow-2xs border border-indigo-100" 
                                onclick="openInfoModal({{ $child->id }})" 
                                data-id="{{ $child->id }}" data-nama="{{ $child->nama }}">
                            <i class="fas fa-circle-info"></i>
                            <span>Info</span>
                        </button>
                        <a href="{{ route('children.history', ['id' => $child->id, 'type' => 'null']) }}" class="px-3 py-1.5 bg-slate-100 text-slate-700 hover:bg-slate-800 hover:text-white rounded-xl font-medium text-xs transition-all flex items-center space-x-1 shadow-2xs border border-slate-200">
                            <i class="fas fa-clock-rotate-left"></i>
                            <span>Riwayat</span>
                        </a>
                        <button onclick="openDeleteModal({{ $child->id }}, '{{ $child->nama }}')" class="px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white rounded-xl font-medium text-xs transition-all flex items-center space-x-1 shadow-2xs border border-rose-100">
                            <i class="fas fa-trash-can"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>     



        <!-- Card view (visible on mobile, hidden on md screens and up) -->
        <div class="md:hidden space-y-2">
            @foreach ($children as $child)
            <div class="bg-white rounded-lg shadow p-4"> 
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-medium text-lg">{{ $child->nama }}</h3>
                    @php
                        $childHistory = $child->histories()->latest()->first();
                        $isComplete = !empty($childHistory) || !empty($child->makan_pagi) || !empty($child->kondisi) || !empty($child->nama_pendamping);
                    @endphp
                    
                    @if ($isComplete)
                        <span class="bg-emerald-100 text-emerald-800 font-bold px-2.5 py-1 rounded-full text-xs border border-emerald-200">Lengkap</span>
                    @else
                        <span class="bg-rose-100 text-rose-700 font-bold px-2.5 py-1 rounded-full text-xs border border-rose-200">Belum Lengkap</span>
                    @endif
                </div>
                
                <div class="space-y-2 mb-4">
                    <div class="flex items-start">
                        <span class="text-gray-500 w-32">Orang Tua:</span>
                        <span>{{ $child->user->name ?? '-' }}</span>
                    </div>
                    <div class="flex items-start">
                        <span class="text-gray-500 w-32">Tanggal:</span>
                        <span>{{ \Carbon\Carbon::parse($child->tanggal)->format('d-m-Y') }}</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-2">
        <a href="{{ route('children.editStatus', $child->id) }}" 
        class="text-sm px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors">
            <i class="fas fa-edit"></i> Update
        </a>

              
        <button type="button" class="text-sm px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors" 
                onclick="openInfoModal({{ $child->id }})" 
                data-id="{{ $child->id }}" data-nama="{{ $child->nama }}">
                <i class="fas fa-info-circle"></i> Info
            </button>

    <a href="{{ route('children.history', $child->id) }}" class="text-sm px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition-colors edit-btn" 
    data-id="{{ $child->id }}" data-nama="{{ $child->nama }}">
    <i class="fas fa-sync"></i> Riwayat
</a>

        <button class="text-sm px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors delete-btn"
                data-id="{{ $child->id }}" 
                data-url="{{ route('children.destroy', $child->id,$child->name) }}">
            <i class="fas fa-trash"></i> Hapus
        </button>


                </div>
            </div>
            @endforeach
        </div>

        

        
                        <!-- Modal for displaying dashboardanak/info/{id} -->
<div id="infoIframeModal" class="fixed inset-0 hidden bg-black bg-opacity-50 z-50 items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-lg w-11/12 max-w-4xl h-5/6 flex flex-col relative">
        <!-- Modal Header -->
        <div class="flex justify-between items-center p-4 border-b">
            <h3 class="text-lg font-semibold">Informasi Anak: <span id="childNameIframe"></span></h3>
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        
        <!-- Modal Body (iframe container) -->
        <div class="flex-grow p-1 overflow-hidden">
            <div class="w-full h-full relative">
                <!-- Loading indicator -->
                <div id="iframeLoader" class="absolute inset-0 flex items-center justify-center bg-white">
                    <div class="flex flex-col items-center">
                        <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-purple-500"></div>
                        <p class="mt-4 text-gray-600">Memuat informasi...</p>
                    </div>
                </div>
                
                <!-- iframe to load the external page -->
                <iframe id="childInfoIframe" class="w-full h-full" frameborder="0"></iframe>
            </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="p-4 border-t">
            <button type="button" onclick="closeIframeModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium rounded-md">
                Tutup
            </button>
        </div>
    </div>
</div>



        <!-- Modal Edit -->
        <div id="editModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white p-5 w-11/12 max-w-lg shadow-lg rounded-lg text-left relative max-h-[80vh] overflow-y-auto">
        <button class="absolute top-2 right-3 text-xl cursor-pointer bg-red-500 text-white w-8 h-8 rounded-full flex items-center justify-center" onclick="closeEditModal()">×</button>
        <h2 class="text-lg font-bold mb-3">Edit Data Anak</h2>
        @if($children->count() > 0)
        <form id="editForm" class="flex flex-col gap-4" method="POST" action="{{ route('children.update', $child->id) }}">
            @csrf
            @method('PUT')
            <div>
                <label class="block mb-2">Nama Anak:</label>
                <input type="text" id="edit_nama" name="nama" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label class="block mb-2">Nama Orang Tua:</label>
                <select id="edit_user_id" name="user_id" class="w-full p-2 border rounded" required>
                    <option value="">Pilih orang tua...</option>
                    @foreach($users as $user)
                        @if($user->role === 'user')
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <!-- Simpan tombol ke kanan -->
            <div class="flex justify-end mt-4">
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Simpan</button>
            </div>
        </form>
        @else
    <div class="text-gray-500">No children found weodjajw</div>
    @endif
    </div>
</div>

        

 
<!-- Modal for information -->
<div id="infoModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50 p-4">
    <div class="bg-white rounded-lg shadow-2xl w-full max-w-xs sm:max-w-md md:max-w-lg lg:max-w-3xl max-h-[90vh] flex flex-col transform transition-transform duration-200 scale-95 mx-4">
        <!-- Header Modal -->
        <div class="flex justify-between items-center p-3 sm:p-4 md:p-5 border-b border-gray-200">
            <h2 class="text-base sm:text-lg font-bold text-purple-700">Informasi Tentang Anak</h2>
            <button onclick="closeModal()" class="text-gray-500 hover:text-red-500 transition-colors">
                <i class="fas fa-times text-lg sm:text-xl"></i>
            </button>
        </div>

        <!-- Body Modal -->
        <div id="modalContent" class="p-3 sm:p-4 md:p-5 overflow-auto max-h-[50vh] sm:max-h-[60vh] md:max-h-[65vh]">
            <!-- Modal content will be loaded here -->
            <div class="flex items-center justify-center">
                <div class="animate-spin rounded-full h-8 w-8 sm:h-10 sm:w-10 md:h-12 md:w-12 border-b-2 border-purple-700"></div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="p-3 sm:p-4 md:p-5 border-t border-gray-200 flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
            <button type="button" class="bg-purple-600 text-white px-3 py-2 rounded hover:bg-purple-700 transition duration-300 text-sm sm:text-base w-full sm:w-auto mb-2 sm:mb-0">
                Download Data
            </button>
            <button onclick="closeModal()" class="px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors text-sm sm:text-base w-full sm:w-auto">
                Tutup
            </button>
        </div>
    </div>
</div>


    {{-- FOOTER --}}
    @include('footer.footer')
<!-- Include Notiflx -->
<script src="https://cdn.jsdelivr.net/npm/notiflix@3.2.6/dist/notiflix-aio-3.2.6.min.js"></script>
        <script>
            
            window.openDeleteModal = function(id, name) {
    if (typeof Notiflix !== 'undefined') {
        Notiflix.Confirm.show(
            'Konfirmasi Hapus',
            `Apakah Anda yakin ingin menghapus <strong>${name}</strong>?`,
            'Ya, Hapus',
            'Batal',
            function okCb() {
                performDelete(id);
            },
            function cancelCb() {
                Notiflix.Notify.info('Penghapusan dibatalkan.');
            }
        );
    } else {
        if (confirm(`Apakah Anda yakin ingin menghapus ${name}?`)) {
            performDelete(id);
        }
    }
};

function performDelete(id) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    const formData = new FormData();
    formData.append('_method', 'DELETE');
    formData.append('_token', token);

    fetch(`/children/${id}`, {
        method: "POST", // Spoof DELETE
        body: formData,
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => {
                throw new Error(err.message || "Gagal menghapus data.");
            });
        }
        return response.json();
    })
    .then(data => {
        Notiflix.Notify.success(data.message || "Data berhasil dihapus!");
        setTimeout(() => {
            location.reload();
        }, 800);
    })
    .catch(error => {
        Notiflix.Notify.failure(error.message);
    });
}

    
    function fetchChildInfo(id) {
        // Show loading indicator
        document.getElementById("childInfoContent").innerHTML = `
            <div class="flex justify-center">
                <div class="animate-spin rounded-full h-10 w-10 border-t-2 border-b-2 border-purple-500"></div>
            </div>
            <p class="text-center text-gray-500">Memuat informasi...</p>
        `;
        
        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Fetch child data
        fetch(`/children/${id}/info`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Populate modal with data
                document.getElementById("childInfoContent").innerHTML = renderChildInfo(data.child);
            } else {
                document.getElementById("childInfoContent").innerHTML = `
                    <p class="text-center text-red-500">Gagal memuat informasi.</p>
                `;
            }
        })
        .catch(error => {
            document.getElementById("childInfoContent").innerHTML = `
                <p class="text-center text-red-500">Terjadi kesalahan saat memuat data.</p>
            `;
            console.error('Error:', error);
        });
    }
    
    function renderChildInfo(child) {
        // Create HTML to display child info
        return `
            <div class="space-y-3">
                <div class="flex items-start">
                    <span class="text-gray-500 w-32">Nama:</span>
                    <span class="font-medium">${child.nama}</span>
                </div>
                <div class="flex items-start">
                    <span class="text-gray-500 w-32">Orang Tua:</span>
                    <span>${child.user ? child.user.name : '-'}</span>
                </div>
                <div class="flex items-start">
                    <span class="text-gray-500 w-32">Tanggal:</span>
                    <span>${formatDate(child.tanggal)}</span>
                </div>
                <!-- Add more child info as needed -->
            </div>
        `;
    }
    
    function formatDate(dateString) {
        const date = new Date(dateString);
        return `${date.getDate().toString().padStart(2, '0')}-${(date.getMonth() + 1).toString().padStart(2, '0')}-${date.getFullYear()}`;
    }

    // Set up form submission
    const editForm = document.getElementById("editForm");
    if (editForm) {
        editForm.addEventListener("submit", function (event) {
            event.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Data berhasil diperbarui!');
                    window.closeEditModal();
                    location.reload();
                } else {
                    alert('Gagal memperbarui data.');
                }
            })
            .catch(error => {
                alert('Terjadi kesalahan. Silakan coba lagi.');
                console.error('Error:', error);
            });
        });
    }


    document.querySelectorAll('.info-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            window.openModal(id, nama);
        });
    });

    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const userId = this.getAttribute('data-user_id');
            window.openEditModal(id, nama, userId);
        });
    });

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name') || this.getAttribute('data-nama');
            window.openDeleteModal(id, name);
        });
    });

    
function openIframeModal(id) {
    
    const modal = document.getElementById("infoIframeModal");
    if (!modal) {
        console.error("Modal element not found. Make sure to add the modal HTML to your page.");
        return;
    }
    
    // Set the child name in the modal title if the element exists
    const childNameElement = document.getElementById("childNameIframe");
    if (childNameElement) {
        childNameElement.textContent = nama;
    }
    
    // Show the loading indicator if it exists
    const loaderElement = document.getElementById("iframeLoader");
    if (loaderElement) {
        loaderElement.style.display = "flex";
    }
    
    // Set the iframe source if it exists   
    const iframe = document.getElementById("childInfoIframe");
    if (iframe) {
        iframe.src = `/children/{id}/`;
        
        iframe.onload = function() {
            if (loaderElement) {
                loaderElement.style.display = "none";
            }
        };
    }
    
    modal.classList.remove("hidden");
    modal.classList.add("flex");
}

function closeIframeModal() {
    const modal = document.getElementById("infoIframeModal");
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    
    document.getElementById("childInfoIframe").src = "";
}

// Add event listeners for your existing buttons
document.addEventListener("DOMContentLoaded", function() {
    // For table view buttons
    document.querySelectorAll('button[onclick*="openModal("]').forEach(button => {
        button.onclick = function() {
            const onclickAttr = this.getAttribute('onclick');
            const matches = onclickAttr.match(/openModal\(\s*(\d+)\s*,\s*['"]([^'"]+)['"]\s*\)/);
            
            if (matches && matches.length >= 3) {
                const id = matches[1];
                const nama = matches[2];
                openIframeModal(id, nama);
                return false; // Prevent the original onclick from firing
            }
        };
    });
    
    // For mobile view buttons
    document.querySelectorAll('.info-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            openIframeModal(id, nama);
        });
    });
});
function openInfoModal(childId) {
    fetch(`dashboardanak/info/${childId}`)
        .then(response => response.text())
        .then(data => {
            // Create modal container if it doesn't exist
            let modalContainer = document.getElementById('modalContainer');
            if (!modalContainer) {
                modalContainer = document.createElement('div');
                modalContainer.id = 'modalContainer';
                modalContainer.classList.add(
                    'fixed', 'inset-0', 'z-50', 'overflow-y-auto',
                    'bg-black', 'bg-opacity-50', 
                    'flex', 'items-center', 'justify-center',
                    'w-full', 'h-full', 'min-h-screen', 
                    'p-4', 'sm:p-6', 'md:p-0'
                );
                document.body.appendChild(modalContainer);
                
                // Prevent scrolling on the body when modal is open
                document.body.classList.add('overflow-hidden');
            }

            // Create modal content wrapper
            const modalWrapper = document.createElement('div');
            modalWrapper.id = 'modalContent';
            modalWrapper.classList.add(
                'relative', 'bg-white', 'rounded-lg', 'shadow-xl',
                'w-full', 'mx-4', 'sm:mx-6', 'md:mx-8',
                'max-w-xs', 'sm:max-w-md', 'md:max-w-lg', 'lg:max-w-4xl', 
                'max-h-[80vh]', 'sm:max-h-[85vh]', 'md:max-h-[90vh]', 
                'overflow-y-auto', 'transform', 'transition-all',
                'duration-300', 'ease-in-out',
                'scale-95', 'opacity-0'
            );

            // Create close button - make it more touch-friendly on mobile
            const closeButton = document.createElement('button');
            closeButton.innerHTML = '&times;';
            closeButton.classList.add(
                'absolute', 'top-2', 'right-2', 'sm:top-3', 'sm:right-3', 'z-60',
                'text-gray-500', 'hover:text-gray-700',
                'text-2xl', 'sm:text-3xl', 'font-bold', 'bg-transparent',
                'border-none', 'cursor-pointer',
                'w-8', 'h-8', 'sm:w-10', 'sm:h-10',
                'flex', 'items-center', 'justify-center',
                'rounded-full', 'hover:bg-gray-100'
            );
            closeButton.addEventListener('click', closeInfoModal);

            // Populate modal content with responsive padding
            modalWrapper.innerHTML = `
                <div class="p-4 sm:p-6 md:p-8">
                    ${data}
                </div>
            `;
            modalWrapper.insertBefore(closeButton, modalWrapper.firstChild);

            // Clear previous content and add new modal
            modalContainer.innerHTML = '';
            modalContainer.appendChild(modalWrapper);

            // Trigger reflow to enable transition
            modalWrapper.offsetWidth;

            // Show modal with animation
            modalWrapper.classList.remove('scale-95', 'opacity-0');
            modalWrapper.classList.add('scale-100', 'opacity-100');

            // Add event listener to close modal when clicking outside
            modalContainer.addEventListener('click', (e) => {
                if (e.target === modalContainer) {
                    closeInfoModal();
                }
            });
            
            // Add keyboard accessibility - close on Escape key
            document.addEventListener('keydown', handleEscapeKey);
        })
        .catch(error => {
            console.error("Error fetching modal content:", error);
            // Show error message in a mini modal
            showErrorNotification("Gagal memuat data. Silakan coba lagi.");
        });
}

function closeInfoModal() {
    const modalContainer = document.getElementById('modalContainer');
    const modalContent = document.getElementById('modalContent');
    
    if (modalContainer && modalContent) {
        // Animate closing
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        // Remove modal after animation completes
        setTimeout(() => {
            modalContainer.remove();
            // Re-enable scrolling on the body
            document.body.classList.remove('overflow-hidden');
            // Remove keyboard event listener
            document.removeEventListener('keydown', handleEscapeKey);
        }, 300);
    }
}

function handleEscapeKey(e) {
    if (e.key === 'Escape') {
        closeInfoModal();
    }
}

function showErrorNotification(message) {
    // Create a simple notification for errors
    const notification = document.createElement('div');
    notification.classList.add(
        'fixed', 'bottom-4', 'left-4', 'right-4', 'sm:left-auto', 'sm:right-4',
        'bg-red-100', 'border-l-4', 'border-red-500', 'text-red-700',
        'p-4', 'rounded', 'shadow-md', 'z-50',
        'transform', 'transition-all', 'duration-300',
        'translate-y-full', 'opacity-0'
    );
    
    notification.innerHTML = `
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm">${message}</p>
            </div>
            <div class="ml-auto pl-3">
                <button class="inline-flex text-gray-400 focus:outline-none">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Trigger transition
    setTimeout(() => {
        notification.classList.remove('translate-y-full', 'opacity-0');
    }, 10);
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        notification.classList.add('translate-y-full', 'opacity-0');
        setTimeout(() => notification.remove(), 300);
    }, 5000);
    
    // Close on click
    notification.querySelector('button').addEventListener('click', () => {
        notification.classList.add('translate-y-full', 'opacity-0');
        setTimeout(() => notification.remove(), 300);
    });
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeInfoModal();
    }
});


// <script src="https://cdn.jsdelivr.net/npm/notiflix@3.2.6/dist/notiflix-aio-3.2.6.min.js"></script>
        </script>
        @endsection
