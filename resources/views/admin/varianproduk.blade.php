@extends('admin.master')
@section('content')
    <div class="pagetitle">
        <h1>{{ $produk->nama_produk }}</h1>
    </div>
    <!-- End Page Title -->

    <section class="section daftarProduk">


        <!-- Button Tambah dan Cetak -->
        <div>
            <button data-bs-toggle="modal" data-bs-target="#myModal{{ $produk->id }}"
                class="btn btn-primary active md-5 mb-3">
                <i class="bi bi-plus me-1"></i>Tambah Varian
            </button>

        </div>

        <!-- Tabel Data Barang -->
        <table id="produkTable" class="table text-center table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Nama Varian</th> <!-- Kolom untuk gambar -->
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($optional as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ $item->nama_optional ?? null }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') ?? 0 }}</td>
                        <td>{{ $item->stok }}</td>
                        <td class="d-flex align-items-center justify-content-center gap-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#edit{{ $item->id }}">
                                <button class="btn btn-info btn-sm ">
                                    <i class="bi bi-pencil-square  text-white"></i>
                                </button>
                            </a>
                            <form action="{{ route('admin.deleteoptional', $item->id) }}" method="post"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus Optional ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="modal fade" id="myModal{{ $produk->id }}" tabindex="-1" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel">Input Varian {{ $produk->nama_produk }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body scrollable">
                        <form role="form" method="POST" action="{{ route('admin.simpanoptional', $produk->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control" value="{{ $produk->nama_produk }}" disabled />
                            </div>
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Nama Varian</label>
                                <input type="text" class="form-control" name="nama" placeholder="Masukkan nama varian"
                                    required />
                            </div>

                            <div class="mb-3">
                                <label>Harga Varian</label>
                                <input type="number" class="form-control input" name="harga"
                                    placeholder="Masukkan harga Varian" required />

                            </div>
                            <div class="mb-4">
                                <label for="product_stock" class="form-label">Stok </label>
                                <input type="number" class="form-control" name="stok" placeholder="Masukkan jumlah stok"
                                    required />
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        @foreach ($optional as $index => $item)
            <!-- Modal Detail Pesanan -->
            <div class="modal fade modal-borderless modal-lg" id="edit{{ $item->id }}" tabindex="-1"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog ">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="myModalLabel">Edit Varian</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body scrollable">
                            <form action="{{ route('admin.updateoptional', $item->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="product_name" class="form-label">Nama Produk</label>
                                    <input type="text" class="form-control" value="{{ $produk->nama_produk }}"
                                        disabled />
                                </div>
                                <div class="mb-3">
                                    <label for="product_name" class="form-label">Nama Varian</label>
                                    <input type="text" class="form-control" name="nama"
                                        placeholder="Masukkan nama varian" value="{{ $item->nama_optional }}" required />
                                </div>

                                <div class="mb-3">
                                    <label>Harga Varian</label>
                                    <input type="number" class="form-control input" name="harga"
                                        placeholder="Masukkan harga Varian" value="{{ $item->harga }}" required />

                                </div>
                                <div class="mb-4">
                                    <label for="product_stock" class="form-label">Stok </label>
                                    <input type="number" class="form-control" name="stok"
                                        placeholder="Masukkan jumlah stok" value="{{ $item->stok }}" required />
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Edit</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
        @push('scripts')
            <script>
                $(document).ready(function() {
                    let table = $('#produkTable').DataTable({
                        language: {
                            emptyTable: "Tidak ada data Varian"
                        }
                    });
                });


                const notyf = new Notyf({
                    duration: 3000,
                    position: {
                        x: 'right',
                        y: 'top'
                    },
                    dismissible: true
                });

                @if (session('success'))
                    notyf.success("{{ session('success') }}");
                @endif

                @if (session('error'))
                    notyf.error("{{ session('error') }}");
                @endif
            </script>
        @endpush
    </section>
@endsection
