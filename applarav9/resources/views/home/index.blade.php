<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Mahasiswa USM</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="container mt-2">

    <!-- Navbar -->
     <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container-fluid d-flex align-items-center">

        {{-- Logo + Title --}}
        <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{ asset('img/logo.png') }}"
           alt="SIMA Logo"
           style="height:36px; width:auto; object-fit:contain; margin-right:10px;"
           class="navbar-brand-img">
      <span class="brand-text">.: SIMA :.</span>
    </a>

        {{-- Menu --}}
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('progdi.index') }}">Data Progdi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pribadi.index') }}">Data Pribadi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a></li>
            </ul>
        </div>
    </div>
</nav>

    <div class="row mt-4">
        <!-- Bar Chart -->
        <div class="col-md-8">
            <h4 class="text-center">Jumlah Mahasiswa per Program Studi</h4>
            <canvas id="barChart"></canvas>
        </div>

        <!-- Pie Chart -->
        <div class="col-md-4">
            <h4 class="text-center">Status DU Mahasiswa</h4>
            <canvas id="pieChart"></canvas>
        </div>
    </div>

</div>

<script>
    // Bar Chart
const barCtx = document.getElementById('barChart').getContext('2d');

// Generate random color for each bar
function randomColor() {
    const r = Math.floor(Math.random() * 255);
    const g = Math.floor(Math.random() * 255);
    const b = Math.floor(Math.random() * 255);
    return `rgba(${r}, ${g}, ${b}, 0.6)`;
}

const labels = @json($barData['labels']);
const dataBar = @json($barData['data']);

// Buat warna berbeda untuk setiap prodi
const dynamicColors = labels.map(() => randomColor());

const barChart = new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Mahasiswa',
            data: dataBar,
            backgroundColor: dynamicColors,
            borderColor: dynamicColors.map(color => color.replace('0.6', '1')),
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});


    // Pie Chart
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    const pieChart = new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Belum DU', 'Sudah DU'],
            datasets: [{
                data: [@json($pieData['blm_du']), @json($pieData['sudah_du'])],
                backgroundColor: ['rgba(255, 99, 132, 0.6)', 'rgba(75, 192, 192, 0.6)'],
                borderColor: ['rgba(255, 99, 132, 1)', 'rgba(75, 192, 192, 1)'],
                borderWidth: 1
            }]
        },
        options: { responsive: true }
    });
</script>

</body>
</html>
