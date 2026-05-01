@extends('admin.master')

@section('content')
    <div class="pagetitle">
        <h1>Ongkos Kirim</h1>
    </div>
    <!-- End Page Title -->

    <section class="section daftarPesanan">

        <table id="tableOngkir" class="table text-center table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Jenis Ongkir</th>
                    <th>Biaya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ongkir as $detail => $data)
                    <tr>
                        <td>{{ $detail + 1 }}</td>
                        <td>
                            {{ $data->nama_ongkir }}
                        </td>
                        <td>Rp {{ number_format($data->ongkir, 0, ',', '.') }}</td>

                        <td class="d-flex align-items-center justify-content-center gap-2">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#detail{{ $data->id }}">
                                <button class="btn btn-info btn-sm me-1">
                                    <i class="bi bi-pencil-square text-white"></i>
                                </button>
                            </a>
                        </td>
                    </tr>
                @endforeach



            </tbody>
        </table>


        @foreach ($ongkir as $detail => $data)
            <!-- Modal Detail Pesanan -->
            <div class="modal fade modal-borderless modal-lg" id="detail{{ $data->id }}" tabindex="-1"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content p-3">

                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Harga Ongkos Kirim</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form role="form" method="POST" action="{{ route('admin.editongkir', $data->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label>Nominal Ongkos Kirim</label>
                                    <input type="number" class="form-control" placeholder="Masukan Ongkos Kirim" required
                                        name="ongkir" value="{{ $data->ongkir }}" id="nama">
                                    @error('nama')
                                        <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                    @enderror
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
                    let table = $('#tableOngkir').DataTable({
                        language: {
                            emptyTable: "Tidak ada data produk terlaris"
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
