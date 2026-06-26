@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4>Tambah Mata Kuliah</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('matakuliah.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label>Nama Mata Kuliah</label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Dosen</label>

                    <input
                        type="text"
                        name="dosen"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>SKS</label>

                    <input
                        type="number"
                        name="sks"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Status</label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="Aktif">Aktif</option>

                        <option value="Tidak Aktif">Tidak Aktif</option>

                    </select>

                </div>

                <button class="btn btn-success">

                    Simpan

                </button>

                <a href="{{ route('matakuliah.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection