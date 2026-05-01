@extends('admin.master')

@section('content')
    <div class="pagetitle">
        <h1>Data Kategori</h1>
    </div>
    <!-- End Page Title -->

    <section class="section daftarPesanan">

        <div>
            <button data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-primary active md-5 mb-3">
                <i class="bi bi-plus me-1"></i>Tambah Data
            </button>
        </div>

        <!-- Tabel Data Pesanan -->
        <table id="tableKategori" class="table  table-bordered text-center">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategori as $detail => $data)
                    <tr>
                        <td>{{ $detail + 1 }}</td>
                        <td>
                            {{ $data->nama_kategori }}
                        </td>
                        <td class="d-flex align-items-center justify-content-center gap-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#detail{{ $data->id }}">
                                <button class="btn btn-info btn-sm me-1">
                                    <i class="bi bi-pencil-square text-white"></i>
                                </button>
                            </a>
                            <form action="{{ route('admin.hapuskategori', $data->id) }}" method="post"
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
                        <h5 class="modal-title" id="myModalLabel">Input Data Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body scrollable">
                        <form role="form" method="POST" action="{{ route('admin.simpankategori') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label>Nama Kategori</label>
                                <input type="text" class="form-control" placeholder="Masukan Nama Kategori" required
                                    name="nama" id="nama">
                                @error('nama')
                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                @enderror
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

        @foreach ($kategori as $detail => $data)
            <!-- Modal Detail Pesanan -->
            <div class="modal fade modal-borderless modal-lg" id="detail{{ $data->id }}" tabindex="-1"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content p-3">

                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Kategori</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form role="form" method="POST" action="{{ route('admin.editkategori', $data->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="card rounded-md card-information-user">
                                    <input type="text" name="kategori" class="form-control input"
                                        value="{{ $data->nama_kategori }}" />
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
                    let table = $('#tableKategori').DataTable({
                        language: {
                            emptyTable: "Tidak ada data Kategori"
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
