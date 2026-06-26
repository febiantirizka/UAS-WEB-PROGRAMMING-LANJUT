@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<h2 class="mb-4">Dashboard</h2>

<div class="row">

    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white shadow">
            <div class="card-body text-center">
                <h1>12</h1>
                <p>Total Tugas</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white shadow">
            <div class="card-body text-center">
                <h1>8</h1>
                <p>Selesai</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark shadow">
            <div class="card-body text-center">
                <h1>4</h1>
                <p>Belum Selesai</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white shadow">
            <div class="card-body text-center">
                <h1>2</h1>
                <p>Terlambat</p>
            </div>
        </div>
    </div>

</div>

<div class="card shadow mb-4">

    <div class="card-header bg-info text-white">
        Progress Penyelesaian Tugas
    </div>

    <div class="card-body">

        <h5>67% Tugas Selesai</h5>

        <div class="progress" style="height: 25px;">
            <div class="progress-bar bg-success"
                 role="progressbar"
                 style="width: 67%;">
                67%
            </div>
        </div>

    </div>

</div>

<div class="row">

    <div class="col-md-8">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                Deadline Terdekat
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <thead class="table-dark">
                        <tr>
                            <th>Judul Tugas</th>
                            <th>Mata Kuliah</th>
                            <th>Deadline</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>SRS Sistem Informasi</td>
                            <td>Mobile Programming</td>
                            <td>25 Juni 2026</td>
                        </tr>

                        <tr>
                            <td>Use Case Diagram</td>
                            <td>Analisis Sistem</td>
                            <td>27 Juni 2026</td>
                        </tr>

                        <tr>
                            <td>Flutter API</td>
                            <td>Mobile Programming</td>
                            <td>30 Juni 2026</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow">

            <div class="card-header bg-success text-white">
                Informasi
            </div>

            <div class="card-body">

                <p>Total Mata Kuliah : 6</p>
                <p>Total Tugas : 12</p>
                <p>Selesai : 8</p>
                <p>Belum Selesai : 4</p>
                <p>Terlambat : 2</p>

            </div>

        </div>

    </div>

</div>
```

</div>

@endsection
