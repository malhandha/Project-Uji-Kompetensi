<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pegawai CRUD</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 font-['Roboto'] min-h-screen">
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- HEADER + NAVIGASI SECTION -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Sistem Informasi Pegawai</h1>
            <p class="text-gray-500 mb-5">Data Pegawai Perusahaan</p>

            <!-- TAB NAVIGASI -->
            <div class="inline-flex rounded-xl border border-gray-200 overflow-hidden bg-gray-100">
                <button onclick="showSection('dashboard')" id="tab-dashboard"
                    class="px-6 py-2.5 text-sm font-medium transition">
                    📊 Dashboard
                </button>
                <button onclick="showSection('table')" id="tab-table"
                    class="px-6 py-2.5 text-sm font-medium transition">
                    🗂️ Data Pegawai
                </button>
            </div>
        </div>

        <!-- SECTION 1: DASHBOARD -->
        <div id="section-dashboard">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                    <h2 class="text-xl font-bold mb-5">Perbandingan Gender</h2>
                    <canvas id="genderChart"></canvas>
                </div>
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                    <h2 class="text-xl font-bold mb-5">Pendidikan Pegawai</h2>
                    <canvas id="pendidikanChart"></canvas>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                <h2 class="text-xl font-bold mb-5">Distribusi Usia Pegawai</h2>
                <canvas id="usiaChart"></canvas>
            </div>
        </div>

        <!-- SECTION 2: TABEL -->
        <div id="section-table" class="hidden">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold text-gray-700">Data Pegawai</h2>
                    <button onclick="openCreateModal()"
                        class="bg-blue-600 hover:bg-blue-700 transition text-white px-5 py-3 rounded-xl font-medium shadow">
                        + Tambah Pegawai
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-200 rounded-xl overflow-hidden">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-5 py-4 text-center font-semibold border-b">No</th>
                                <th class="px-5 py-4 text-left font-semibold border-b">Nama</th>
                                <th class="px-5 py-4 text-center font-semibold border-b">Usia</th>
                                <th class="px-5 py-4 text-center font-semibold border-b">Pendidikan</th>
                                <th class="px-5 py-4 text-center font-semibold border-b">Jenis Kelamin</th>
                                <th class="px-5 py-4 text-center font-semibold border-b">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($pegawais as $index => $pegawai)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 text-center text-gray-600">
                                    {{-- Nomor urut dari 1 tanpa peduli halaman --}}
                                    {{ ($pegawais->currentPage() - 1) * $pegawais->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-5 py-4 font-medium text-gray-800">{{ $pegawai->name }}</td>
                                <td class="px-5 py-4 text-center text-gray-700">
                                    {{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->age }} Tahun
                                </td>
                                <td class="px-5 py-4 text-center text-gray-700">{{ $pegawai->pendidikan }}</td>
                                <td class="px-5 py-4 text-center text-gray-700">{{ $pegawai->kelamin }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-center gap-2">
                                        <button onclick="openShowModal(
                                                '{{ $pegawai->name }}',
                                                '{{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->age }} Tahun',
                                                '{{ $pegawai->pendidikan }}',
                                                '{{ $pegawai->kelamin }}')"
                                            class="bg-gray-800 hover:bg-gray-900 transition text-white px-4 py-2 rounded-lg text-sm font-medium">
                                            Show
                                        </button>
                                        <button onclick="openEditModal(
                                                '{{ $pegawai->id }}',
                                                '{{ $pegawai->name }}',
                                                '{{ $pegawai->tanggal_lahir }}',
                                                '{{ $pegawai->pendidikan }}',
                                                '{{ $pegawai->kelamin }}')"
                                            class="bg-blue-600 hover:bg-blue-700 transition text-white px-4 py-2 rounded-lg text-sm font-medium">
                                            Edit
                                        </button>
                                        <form action="{{ route('pegawai.destroy', $pegawai->id) }}"
                                            method="POST" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 transition text-white px-4 py-2 rounded-lg text-sm font-medium">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl py-4 px-5">
                                        Data pegawai belum tersedia.
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $pegawais->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CREATE, SHOW, EDIT (sama seperti sebelumnya) -->
    <!-- CREATE MODAL -->
<div id="createModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl p-8 relative">
        <button onclick="closeCreateModal()" class="absolute top-4 right-4 text-2xl text-gray-500 hover:text-red-500">&times;</button>
        <h2 class="text-2xl font-bold mb-6">Tambah Pegawai</h2>
        <form action="{{ route('pegawai.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block mb-2 font-medium">Nama Pegawai</label>
                <input type="text" name="name" required class="w-full border border-gray-300 rounded-xl px-4 py-3">
            </div>
            <div>
                <label class="block mb-2 font-medium">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="w-full border border-gray-300 rounded-xl px-4 py-3">
            </div>
            <div>
                <label class="block mb-2 font-medium">Pendidikan</label>
                <select name="pendidikan" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    <option value="SD">SD</option>
                    <option value="SMP">SMP</option>
                    <option value="SMA">SMA</option>
                    <option value="D3">D3</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                </select>
            </div>
            <div>
                <label class="block mb-2 font-medium">Jenis Kelamin</label>
                <div class="flex gap-5">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="kelamin" value="Laki-laki"> Laki-laki
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="kelamin" value="Perempuan"> Perempuan
                    </label>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeCreateModal()" class="px-5 py-3 rounded-xl bg-gray-300 hover:bg-gray-400">Batal</button>
                <button type="submit" class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- SHOW MODAL -->
<div id="showModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-8 relative">
        <button onclick="closeShowModal()" class="absolute top-4 right-4 text-2xl text-gray-500 hover:text-red-500">&times;</button>
        <h2 class="text-2xl font-bold mb-6">Detail Pegawai</h2>
        <div class="space-y-5">
            <div>
                <p class="text-sm text-gray-500">Nama</p>
                <h3 id="show_name" class="text-lg font-semibold text-gray-800"></h3>
            </div>
            <div>
                <p class="text-sm text-gray-500">Usia</p>
                <h3 id="show_usia" class="text-lg font-semibold text-gray-800"></h3>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pendidikan</p>
                <h3 id="show_pendidikan" class="text-lg font-semibold text-gray-800"></h3>
            </div>
            <div>
                <p class="text-sm text-gray-500">Jenis Kelamin</p>
                <h3 id="show_kelamin" class="text-lg font-semibold text-gray-800"></h3>
            </div>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-8 relative">
        <button onclick="closeEditModal()" class="absolute top-4 right-4 text-2xl text-gray-500 hover:text-red-500">&times;</button>
        <h2 class="text-2xl font-bold mb-6">Edit Pegawai</h2>
        <form id="editForm" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block mb-2 font-medium">Nama Pegawai</label>
                <input type="text" id="edit_name" name="name" class="w-full border border-gray-300 rounded-xl px-4 py-3">
            </div>
            <div>
                <label class="block mb-2 font-medium">Tanggal Lahir</label>
                <input type="date" id="edit_tanggal_lahir" name="tanggal_lahir" class="w-full border border-gray-300 rounded-xl px-4 py-3">
            </div>
            <div>
                <label class="block mb-2 font-medium">Pendidikan</label>
                <select id="edit_pendidikan" name="pendidikan" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    <option value="SD">SD</option>
                    <option value="SMP">SMP</option>
                    <option value="SMA">SMA</option>
                    <option value="D3">D3</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                </select>
            </div>
            <div>
                <label class="block mb-2 font-medium">Jenis Kelamin</label>
                <select id="edit_kelamin" name="kelamin" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeEditModal()" class="px-5 py-3 rounded-xl bg-gray-300 hover:bg-gray-400">Batal</button>
                <button type="submit" class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700">Update</button>
            </div>
        </form>
    </div>
</div>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif

    <script>
        // NAVIGASI SECTION
        function showSection(sec) {
            const sections = ['dashboard', 'table'];
            sections.forEach(s => {
                document.getElementById('section-' + s).classList.toggle('hidden', s !== sec);
                const tab = document.getElementById('tab-' + s);
                if (s === sec) {
                    tab.classList.add('bg-white', 'text-gray-800', 'shadow-sm');
                    tab.classList.remove('text-gray-500');
                } else {
                    tab.classList.remove('bg-white', 'text-gray-800', 'shadow-sm');
                    tab.classList.add('text-gray-500');
                }
            });
        }
        showSection('dashboard');

        // MODAL FUNCTIONS
        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
            document.getElementById('createModal').classList.add('flex');
        }
        function closeCreateModal() {
            document.getElementById('createModal').classList.remove('flex');
            document.getElementById('createModal').classList.add('hidden');
        }
        function openShowModal(name, usia, pendidikan, kelamin) {
            document.getElementById('show_name').innerText = name;
            document.getElementById('show_usia').innerText = usia;
            document.getElementById('show_pendidikan').innerText = pendidikan;
            document.getElementById('show_kelamin').innerText = kelamin;
            document.getElementById('showModal').classList.remove('hidden');
            document.getElementById('showModal').classList.add('flex');
        }
        function closeShowModal() {
            document.getElementById('showModal').classList.remove('flex');
            document.getElementById('showModal').classList.add('hidden');
        }
        function openEditModal(id, name, tanggal_lahir, pendidikan, kelamin) {
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_tanggal_lahir').value = tanggal_lahir;
            document.getElementById('edit_pendidikan').value = pendidikan;
            document.getElementById('edit_kelamin').value = kelamin;
            document.getElementById('editForm').action = `/pegawai/${id}`;
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('flex');
            document.getElementById('editModal').classList.add('hidden');
        }

        // DELETE CONFIRMATION
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data yang dihapus tidak bisa dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });

        // GENDER CHART
        new Chart(document.getElementById('genderChart'), {
            type: 'bar',
            data: {
                labels: [@foreach($genderData as $item)'{{ $item->kelamin }}',@endforeach],
                datasets: [{
                    label: 'Jumlah Pegawai',
                    data: [@foreach($genderData as $item){{ $item->total }},@endforeach],
                    backgroundColor: ['#3b82f6', '#ec4899'],
                    borderColor: ['#2563eb', '#db2777'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // PENDIDIKAN CHART
        new Chart(document.getElementById('pendidikanChart'), {
            type: 'bar',
            data: {
                labels: [@foreach($pendidikanData as $item)'{{ $item->pendidikan }}',@endforeach],
                datasets: [{
                    label: 'Jumlah Pegawai',
                    data: [@foreach($pendidikanData as $item){{ $item->total }},@endforeach],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // USIA CHART
        new Chart(document.getElementById('usiaChart'), {
            type: 'bar',
            data: {
                labels: ['17-20', '21-25', '26-30', '31+'],
                datasets: [{
                    label: 'Jumlah Pegawai',
                    data: [
                        {{ $usiaGroups['17-20'] }},
                        {{ $usiaGroups['21-25'] }},
                        {{ $usiaGroups['26-30'] }},
                        {{ $usiaGroups['31+'] }}
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    </script>
</body>
</html>