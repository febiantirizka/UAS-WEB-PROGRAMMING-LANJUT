@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4">Profil Mahasiswa</h2>

    <div class="row">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <img src="https://ui-avatars.com/api/?name=Mahasiswa&background=0D8ABC&color=fff&size=200"
                         class="rounded-circle mb-3"
                         width="150">

                    <h4>Nama Mahasiswa</h4>

                    <p class="text-muted">
                        Sistem Informasi
                    </p>

                    <hr>

                    <p>
                        <strong>NIM:</strong><br>
                        221234567
                    </p>

                    <p>
                        <strong>Kelas:</strong><br>
                        SI 5A
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-primary text-white">
                    Informasi Pribadi
                </div>

                <div class="card-body">

                    <table class="table">

                        <tr>
                            <th width="200">Nama Lengkap</th>
                            <td>Nama Mahasiswa</td>
                        </tr>

                        <tr>
                            <th>NIM</th>
                            <td>221234567</td>
                        </tr>

                        <tr>
                            <th>Program Studi</th>
                            <td>Sistem Informasi</td>
                        </tr>

                        <tr>
                            <th>Fakultas</th>
                            <td>Fakultas Ilmu Komputer</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>mahasiswa@email.com</td>
                        </tr>

                        <tr>
                            <th>No. HP</th>
                            <td>081234567890</td>
                        </tr>

                        <tr>
                            <th>Alamat</th>
                            <td>Jakarta, Indonesia</td>
                        </tr>

                    </table>

                </div>

            </div>

            <div class="card border-0 shadow-sm mt-4">

                <div class="card-header bg-success text-white">
                    Statistik Akademik
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4 text-center">

                            <h1 class="text-primary">
                                6
                            </h1>

                            <p>Mata Kuliah</p>

                        </div>

                        <div class="col-md-4 text-center">

                            <h1 class="text-success">
                                12
                            </h1>

                            <p>Total Tugas</p>

                        </div>

                        <div class="col-md-4 text-center">

                            <h1 class="text-danger">
                                2
                            </h1>

                            <p>Terlambat</p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection