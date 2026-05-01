@extends('admin.master')
@section('content')
    <div class="pagetitle">
        <h1>Daftar Produk</h1>
    </div>
    <!-- End Page Title -->

    <section class="section daftarProduk">
        <!-- Alert Success -->
        <div id="alert-success" class="alert alert-success" style="display: none;">
            <!-- Pesan sukses akan ditampilkan di sini -->
        </div>

        <!-- Button Tambah dan Cetak -->
        <div>
            <button data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-primary active md-5 mb-3">
                <i class="bi bi-plus me-1"></i>Tambah Data
            </button>
            <a href="#" class="btn btn-success active md-5 mb-3">
                <i class="bi bi-printer me-1"></i>Cetak PDF
            </a>
        </div>

        <!-- Tabel Data Barang -->
        <table id="produkTable" class="table text-center table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Gambar</th> <!-- Kolom untuk gambar -->
                    <th>Nama Produk</th>
                    <th>Penjualan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Variasi</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produk as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <img src="{{ asset('storage/produk/' . $item->fotoproduk) }}"
                                alt="Gambar {{ $item->nama_produk }}" style="width: 50px; height: 50px; object-fit: cover;">
                        </td>
                        <td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->penjualan ?? 0 }}</td> <!-- Ganti dengan data penjualan yang sesuai -->
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->stok }}</td>
                        <td><a href="{{ route('admin.optional', $item->id) }}">Detail</a></td>
                        <td class="d-flex align-items-center justify-content-center gap-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#detail{{ $item->id }}">
                                <button class="btn btn-info btn-sm ">
                                    <i class="bi bi-pencil-square  text-white"></i>
                                </button>
                            </a>

                            <form action="{{ route('admin.deleteProduk', $item->id) }}" method="post"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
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

        <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel">Input Data Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body scrollable">
                        <form role="form" method="POST" action="{{ route('admin.storeProduk') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label>Upload Foto Produk <span>*</span> </label>
                                <input type="file" class="form-control" required name="product_img" id="product_img">
                                @error('product_img')
                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Nama Produk <span>*</span></label>
                                <input type="text" class="form-control" name="product_name" id="product_name"
                                    placeholder="Masukkan nama produk" required />
                            </div>
                            <div class="mb-3">
                                <label>Kategori Produk <span>*</span> </label>
                                <select class="form-select" name="category" id="category" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($kategori as $kategoris)
                                        <option value="{{ $kategoris->id }}">
                                            {{ $kategoris->nama_kategori }}</option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label>Harga Produk <span>*</span> </label>
                                <input type="number" class="form-control input" name="product_price" id="product_price"
                                    placeholder="Masukkan harga produk" required />
                                @error('product_name')
                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="product_stock" class="form-label">Stok Produk <span>*</span></label>
                                <input type="number" class="form-control" name="product_stock" id="product_stock"
                                    placeholder="Masukkan jumlah stok" required />
                            </div>
                            <div class="mb-4">
                                <label for="product_desc" class="form-label">Deskripsi Produk <span>*</span></label>
                                <textarea class="form-control" name="product_desc" id="product_desc" rows="5"
                                    placeholder="Masukkan deskripsi produk" required></textarea>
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

        @foreach ($produk as $index => $item)
            <!-- Modal Detail Pesanan -->
            <div class="modal fade modal-borderless modal-lg" id="detail{{ $item->id }}" tabindex="-1"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog ">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="myModalLabel">Edit Data Produk</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body scrollable">
                            <form action="{{ route('admin.updateProduk', $item->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-4">
                                    <label for="product_img" class="form-label">Upload Foto Produk</label>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <input type="file" class="form-control" name="product_img"
                                                id="product_img" accept="image/*" onchange="validateFileSize(this)" />
                                        </div>
                                        @if ($item->fotoproduk)
                                            <div class="col-lg-6">
                                                <img src="{{ asset('storage/produk/' . $item->fotoproduk) }}"
                                                    class="mt-2" style="width:100px; height:90px; object-fit:cover; ">
                                            </div>
                                        @endif
                                    </div>
                                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                                </div>
                                <div class="mb-4">
                                    <label for="product_name" class="form-label">Nama Produk <span>*</span></label>
                                    <input type="text" class="form-control input" name="product_name"
                                        id="product_name" placeholder="Masukkan nama produk"
                                        value="{{ $item->nama_produk }}" required />
                                </div>
                                <div class="mb-4">
                                    <label for="category" class="form-label">Kategori Produk <span>*</span></label>
                                    <select class="form-select" name="category" id="category" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($kategori as $kategoris)
                                            <option value="{{ $kategoris->id }}"
                                                {{ $item->kategori == $kategoris->id ? 'selected' : '' }}>
                                                {{ $kategoris->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="product_price" class="form-label">Harga Produk <span>*</span></label>
                                    <input type="number" class="form-control input" name="product_price"
                                        id="product_price" placeholder="Masukkan harga produk"
                                        value="{{ $item->harga }}" required />
                                </div>
                                <div class="mb-4">
                                    <label for="product_stock" class="form-label">Stok Produk <span>*</span></label>
                                    <input type="number" class="form-control input" name="product_stock"
                                        id="product_stock" placeholder="Masukkan jumlah stok"
                                        value="{{ $item->stok }}" required />
                                </div>
                                <div class="mb-4">
                                    <label for="product_desc" class="form-label">Deskripsi Produk <span>*</span></label>
                                    <textarea class="form-control" name="product_desc" id="product_desc" rows="3"
                                        placeholder="Masukkan deskripsi produk" required>{{ $item->deskripsi }}</textarea>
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
                            emptyTable: "Tidak ada data produk"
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
