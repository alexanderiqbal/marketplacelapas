@extends('header')

@section('content')
    <section class="section profile">
        <div class="container">
            <div class="row">
                <!-- Profile Card -->
                <div class="col-xl-4">
                    <div class="card mt-4" style="padding-top: 20px;">
                        <div class="card-body profile-card d-flex flex-column align-items-center">
                            <img src="{{ $user->profile_picture ? asset('storage/profil/' . $user->profile_picture) : asset('assets/img/profile-img.jpg') }}"
                                alt="Profile" class="rounded-circle img-thumbnail" style="width: 150px;">
                            <h2 class="mt-3">{{ $user->name }}</h2>
                        </div>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="col-xl-8">
                    <div class="card mt-4" style="padding-top: 20px;">
                        <div class="card-body">
                            <!-- Tabs Navigation -->
                            <ul class="nav nav-tabs nav-justified">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab"
                                        data-bs-target="#profile-overview">Overview</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit
                                        Profile</button>
                                </li>
                            </ul>

                            <!-- Tabs Content -->
                            <div class="tab-content mt-3">
                                <!-- Overview Tab -->
                                <!-- Overview Tab -->
                                <div class="tab-pane fade show active" id="profile-overview">
                                    <h5 class="card-title">Profile Details</h5>
                                    <ul class="list-group">
                                        <li class="list-group-item"><strong>Email:</strong> {{ $user->email }}</li>
                                        <li class="list-group-item"><strong>Nomor Hp:</strong>
                                            {{ $user->phone_number ?? 'Not Set' }}</li>
                                        <li class="list-group-item"><strong>Alamat:</strong>
                                            {{ $user->address ?? 'Not Set' }}</li>
                                        <li class="list-group-item"><strong>Provinsi:</strong>
                                            {{ $user->provinsi ?? 'Not Set' }}</li>
                                    </ul>
                                </div>

                                <!-- Edit Profile Tab -->
                                <div class="tab-pane fade" id="profile-edit">
                                    <form action="{{ route('user.profile.update') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label for="photo" class="form-label">Foto Profil</label>
                                            <input type="file" name="photo" id="photo" class="form-control"
                                                accept="image/*">
                                            <small class="text-muted">
                                                Kosongkan jika tidak ingin mengganti foto.
                                            </small>
                                        </div>
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nama</label>
                                            <input name="name" type="text" class="form-control" id="name"
                                                value="{{ $user->name }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="phone_number" class="form-label">Nomor HP</label>
                                            <input name="phone_number" type="number" class="form-control" id="phone_number"
                                                value="{{ $user->phone_number }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Alamat</label>
                                            <textarea name="address" rows="5" class="form-control" id="address">{{ $user->address }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Provinsi</label>
                                            <select name="provinsi" class="form-control" id="address">
                                                <option value="">--Pilih Provinsi--</option>
                                                @foreach ($provinces as $province)
                                                    <option value="{{ $province->name }}"
                                                        {{ $user->provinsi == $province->name ? 'selected' : '' }}>
                                                        {{ $province->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input name="email" type="email" class="form-control" id="email"
                                                value="{{ $user->email }}">
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                                    </form>
                                </div>
                            </div><!-- End Tabs Content -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#province').change(function() {
            let id = $(this).val();

            $('#city').html('<option value="">-- Pilih Kabupaten / Kota --</option>');
            $('#district').html('<option value="">-- Pilih Kecamatan --</option>');
            $('#village').html('<option value="">-- Pilih Kelurahan / Desa --</option>');

            $.get('/get-cities/' + id, function(data) {
                $.each(data, function(key, value) {
                    $('#city').append(
                        `<option value="${value.code}">
                        ${value.name}
                    </option>`
                    );
                });
            });
        });
    </script>
@endsection
