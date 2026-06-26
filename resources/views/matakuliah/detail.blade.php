@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow border-0">

        <div class="card-header bg-info text-white">

            <h4>

                📖 Detail Mata Kuliah

            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="200">
                        Nama Mata Kuliah
                    </th>

                    <td>

                        {{ $matakuliah->nama }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Dosen

                    </th>

                    <td>

                        {{ $matakuliah->dosen }}

                    </td>

                </tr>

                <tr>

                    <th>

                        SKS

                    </th>

                    <td>

                        {{ $matakuliah->sks }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Status

                    </th>

                    <td>

                        @if($matakuliah->status=="Aktif")

                            <span class="badge bg-success">

                                Aktif

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Tidak Aktif

                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>

                        Dibuat

                    </th>

                    <td>

                        {{ $matakuliah->created_at }}

                    </td>

                </tr>

            </table>

            <a href="{{ route('matakuliah.index') }}"
               class="btn btn-secondary">

                ← Kembali

            </a>

            <a href="{{ route('matakuliah.edit',$matakuliah->id) }}"
               class="btn btn-warning">

                ✏ Edit

            </a>

        </div>

    </div>

</div>

@endsection