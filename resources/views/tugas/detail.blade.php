@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>

        Detail Tugas

    </h3>

    <a href="{{ route('tugas.index') }}"
        class="btn btn-secondary">

        Kembali

    </a>

</div>

<div class="card shadow">

    <div class="card-body">

        <table class="table">

            <tr>

                <th width="200">

                    Judul

                </th>

                <td>

                    {{ $tugas->judul }}

                </td>

            </tr>

            <tr>

                <th>

                    Mata Kuliah

                </th>

                <td>

                    {{ $tugas->mata_kuliah }}

                </td>

            </tr>

            <tr>

                <th>

                    Deskripsi

                </th>

                <td>

                    {{ $tugas->deskripsi }}

                </td>

            </tr>

            <tr>

                <th>

                    Deadline

                </th>

                <td>

                    {{ $tugas->deadline }}

                </td>

            </tr>

            <tr>

                <th>

                    Prioritas

                </th>

                <td>

                    {{ $tugas->prioritas }}

                </td>

            </tr>

            <tr>

                <th>

                    Status

                </th>

                <td>

                    {{ $tugas->status }}

                </td>

            </tr>

        </table>

    </div>

</div>

@endsection