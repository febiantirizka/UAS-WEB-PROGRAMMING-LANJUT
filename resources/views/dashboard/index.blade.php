@extends('layouts.app')

@section('content')

<div class="row g-4">

<div class="col-md-3">

<div class="card card-dashboard bg-primary">

<div class="card-body">

<i class="bi bi-journal-check"></i>

<h2>12</h2>

<p>Total Tugas</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-dashboard bg-success">

<div class="card-body">

<i class="bi bi-check-circle"></i>

<h2>8</h2>

<p>Selesai</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-dashboard bg-warning">

<div class="card-body">

<i class="bi bi-clock-history"></i>

<h2>4</h2>

<p>Belum Selesai</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-dashboard bg-danger">

<div class="card-body">

<i class="bi bi-exclamation-triangle"></i>

<h2>2</h2>

<p>Terlambat</p>

</div>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-lg-8">

<div class="card">

<div class="card-header fw-bold">

📊 Statistik Penyelesaian Tugas

</div>

<div class="card-body">

<canvas id="chartTugas"></canvas>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card">

<div class="card-header fw-bold">

📈 Progress

</div>

<div class="card-body">

<p>Total Progress</p>

<div class="progress mb-4">

<div class="progress-bar bg-success" style="width:67%">
67%
</div>

</div>

<p>Selesai</p>

<div class="progress mb-3">

<div class="progress-bar bg-success" style="width:67%"></div>

</div>

<p>Belum</p>

<div class="progress mb-3">

<div class="progress-bar bg-warning" style="width:33%"></div>

</div>

<p>Terlambat</p>

<div class="progress">

<div class="progress-bar bg-danger" style="width:17%"></div>

</div>

</div>

</div>

</div>

</div>

<div class="card mt-4">

<div class="card-header fw-bold">

📅 Deadline Terdekat

</div>

<div class="card-body">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>Judul</th>

<th>Mata Kuliah</th>

<th>Deadline</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<tr>

<td>Flutter API</td>

<td>Mobile Programming</td>

<td>30 Juni 2026</td>

<td>

<span class="badge bg-danger">

Segera

</span>

</td>

</tr>

<tr>

<td>Use Case Diagram</td>

<td>Analisis Sistem</td>

<td>28 Juni 2026</td>

<td>

<span class="badge bg-warning">

Proses

</span>

</td>

</tr>

<tr>

<td>SRS</td>

<td>Rekayasa Perangkat Lunak</td>

<td>25 Juni 2026</td>

<td>

<span class="badge bg-success">

Selesai

</span>

</td>

</tr>

</tbody>

</table>

</div>

</div>

<script>

new Chart(document.getElementById('chartTugas'),{

type:'line',

data:{

labels:[
'Sen',
'Sel',
'Rab',
'Kam',
'Jum',
'Sab',
'Min'
],

datasets:[{

label:'Tugas Selesai',

data:[1,3,4,6,7,8,10],

fill:true,

borderWidth:3,

tension:.4

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:false

}

}

}

});

</script>

@endsection