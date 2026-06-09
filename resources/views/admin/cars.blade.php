<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'RentCar') }}</title>
    {{-- jquery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- sweet alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- flatpickr JS --}}
    {{--@include('flatpickr::components.style')--}}
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-sec-400">
    {{-- 
        Kondisi Sebelumnya: Kode navbar admin ditulis berulang (duplikasi) di setiap halaman admin.
        Perbaikan: Menggunakan komponen Navbar Admin (<x-admin-navbar />).
        Manfaat: Mencegah duplikasi kode (DRY) dan memudahkan pemeliharaan.
        Jika ada perubahan menu, cukup ubah di resources/views/components/admin-navbar.blade.php
    --}}
    <x-admin-navbar />

    <div class="my-20 flex flex-col justify-center items-center mx-auto max-w-screen-xl">
        <div class="w-full flex justify-between items-center mb-6">
            <a href="/admin/cars/create">
                <button
                    class="bg-orange-500 p-2 text-white drop-shadow-lg hover:bg-orange-600 hover:cursor-pointer rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-8 h-8 inline">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Tambah Mobil
                </button>
            </a>
            <a href="{{ route('admin.reports.cars') }}" target="_blank">
                <button
                    class="bg-blue-600 p-2 text-white drop-shadow-lg hover:bg-blue-700 hover:cursor-pointer rounded-md flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2 inline">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                    </svg>
                    Cetak Laporan PDF
                </button>
            </a>
        </div>
        <div class=" relative overflow-x-auto shadow-md sm:rounded-lg w-full  ">
            <table class="w-full text-sm text-left text-gray-500 mx-2">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Gambar
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Merek
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Model
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Mesin
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Harga per Hari
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Nomor Polisi
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Tahun
                        </th>

                        <th scope="col" class="px-6 py-3">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cars as $car)
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="w-16 h-16 rounded-lg border-2 border-orange-500 overflow-hidden">
                                    @if ($car->image)
                                        <img loading="lazy" src="{{ asset($car->image) }}"
                                            alt="{{ $car->brand }} {{ $car->model }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-400 text-xs">No Image</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $car->brand }}
                            </th>
                            <td class="px-6 py-4">
                                {{ $car->model }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $car->engine ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                Rp {{ number_format($car->price_per_day ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-blue-600">
                                {{ $car->police_number ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $car->year ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($car->status === 'tersedia')
                                    <span
                                        class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                        Tersedia
                                    </span>
                                @elseif($car->status === 'disewa')
                                    <span class="px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">
                                        Disewa
                                    </span>
                                @else
                                    <span
                                        class="px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-100 rounded-full">
                                        {{ ucfirst($car->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="flex my-4 py-3 px-6 space-x-3">
                                <a href="/admin/cars/{{ $car->id }}/edit"
                                    class="font-medium text-blue-600 hover:underline">Edit</a>
                                <button
                                    onclick="hapusMobil({{ $car->id }}, '{{ $car->brand }} {{ $car->model }}')"
                                    class="font-medium text-red-600 hover:underline">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    <p class="text-lg font-semibold">Belum ada data mobil</p>
                                    <p class="text-sm text-gray-400 mt-2">Klik tombol "Tambah Mobil" untuk menambahkan
                                        data baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        @if ($cars->hasPages())
            <div class="mt-6">
                {{ $cars->links() }}
            </div>
        @endif
    </div>

    <script>
        // Fungsi hapus mobil dengan konfirmasi
        function hapusMobil(id, namaMobil) {
            Swal.fire({
                title: 'Hapus Mobil?',
                text: 'Apakah Anda yakin ingin menghapus ' + namaMobil + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Mohon tunggu',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Kirim request delete ke server
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                    fetch('/admin/cars/' + id, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: 'Data ' + namaMobil + ' berhasil dihapus',
                                    showConfirmButton: false,
                                    timer: 2000
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: data.message || 'Gagal menghapus data mobil'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Terjadi kesalahan: ' + error.message
                            });
                        });
                }
            });
        }
    </script>
</body>

</html>
