@extends('layouts.app')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                📚 Daftar Mata Kuliah
            </h2>

            <small class="text-muted">
                Kelola seluruh mata kuliah Anda
            </small>

        </div>

        <a href="{{ route('matakuliah.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Tambah Mata Kuliah

        </a>

    </div>

    <div class="row">

        @forelse($matakuliah as $item)

        <div class="col-lg-4 col-md-6 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">

                        {{ $item->nama }}

                    </h5>

                </div>

                <div class="card-body">

                    <p>

                        <strong>Dosen :</strong>

                        {{ $item->dosen }}

                    </p>

                    <p>

                        <strong>SKS :</strong>

                        {{ $item->sks }}

                    </p>

                    <p>

                        <strong>Status :</strong>

                        @if($item->status=="Aktif")

                            <span class="badge bg-success">

                                Aktif

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Tidak Aktif

                            </span>

                        @endif

                    </p>

                </div>

                <div class="card-footer bg-white">

                    <a href="{{ route('matakuliah.show',$item->id) }}"
                       class="btn btn-info btn-sm">

                        <i class="bi bi-eye"></i>

                        Detail

                    </a>

                    <a href="{{ route('matakuliah.edit',$item->id) }}"
                       class="btn btn-warning btn-sm">

                        <i class="bi bi-pencil-square"></i>

                        Edit

                    </a>

                    <form
                        action="{{ route('matakuliah.destroy',$item->id) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger btn-sm">

                            <i class="bi bi-trash"></i>

                            Hapus

                        </button>

                    </form>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-info text-center">

                <h5>

                    Belum ada data mata kuliah.

                </h5>

                <a href="{{ route('matakuliah.create') }}"
                   class="btn btn-primary mt-3">

                    Tambah Mata Kuliah

                </a>

            </div>

        </div>

        @endforelse

    </div>

</div>

@endsection