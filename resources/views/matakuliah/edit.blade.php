@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow border-0">

        <div class="card-header bg-warning text-dark">

            <h4>
                ✏ Edit Mata Kuliah
            </h4>

        </div>

        <div class="card-body">

            <form action="{{ route('matakuliah.update',$matakuliah->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">
                        Nama Mata Kuliah
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="{{ $matakuliah->nama }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Dosen
                    </label>

                    <input
                        type="text"
                        name="dosen"
                        class="form-control"
                        value="{{ $matakuliah->dosen }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        SKS
                    </label>

                    <input
                        type="number"
                        name="sks"
                        class="form-control"
                        value="{{ $matakuliah->sks }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="Aktif"
                            {{ $matakuliah->status=='Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ $matakuliah->status=='Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                </div>

                <button class="btn btn-success">

                    💾 Update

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