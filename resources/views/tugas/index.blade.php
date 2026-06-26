@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">
            <i class="bi bi-journal-text"></i>
            Daftar Tugas
        </h3>

        <small class="text-muted">
            Kelola seluruh tugas kuliah Anda
        </small>
    </div>

    <a href="{{ route('tugas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Tugas
    </a>

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button class="btn-close" data-bs-dismiss="alert"></button>

</div>

@endif

<div class="card shadow border-0">

    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-4">

                <input
                    type="text"
                    id="search"
                    class="form-control"
                    placeholder="Cari tugas...">

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle" id="tableTugas">

                <thead class="table-primary">

                    <tr>

                        <th>No</th>
                        <th>Judul</th>
                        <th>Mata Kuliah</th>
                        <th>Deadline</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($tugas as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $item->judul }}</strong>
                        </td>

                        <td>{{ $item->mata_kuliah }}</td>

                        <td>{{ date('d M Y', strtotime($item->deadline)) }}</td>

                        <td>

                            @if($item->prioritas=='Tinggi')

                                <span class="badge bg-danger">
                                    Tinggi
                                </span>

                            @elseif($item->prioritas=='Sedang')

                                <span class="badge bg-warning text-dark">
                                    Sedang
                                </span>

                            @else

                                <span class="badge bg-success">
                                    Rendah
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($item->status=='Selesai')

                                <span class="badge bg-success">
                                    Selesai
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Belum Selesai
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('tugas.show',$item->id) }}"
                               class="btn btn-info btn-sm">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a href="{{ route('tugas.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            <form
                                action="{{ route('tugas.destroy',$item->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="text-center py-4">

                            Belum ada data tugas.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

document.getElementById('search').addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    let rows = document.querySelectorAll('#tableTugas tbody tr');

    rows.forEach(function(row){

        row.style.display = row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});

</script>

@endsection