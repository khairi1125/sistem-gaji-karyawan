@extends('template.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Dashboard Admin</h4>
        <p class="text-muted">Selamat datang di sistem gaji karyawan!</p>
    </div>
</div>

{{-- Kartu Ringkasan --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                
                <div>
                    <p class="text-muted mb-0">Total Karyawan</p>
                    <h3 class="fw-bold mb-0">{{ $totalKaryawan }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                
                <div>
                    <p class="text-muted mb-0">Total Gaji Bulan Ini</p>
                    <h3 class="fw-bold mb-0">
                        Rp {{ number_format($totalGajiBulanIni, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                
                <div>
                    <p class="text-muted mb-0">Menunggu Approval</p>
                    <h3 class="fw-bold mb-0">{{ $totalPending }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Gaji Per Bulan --}}
<div class="row">
    <div class="col-12">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Grafik Pengeluaran Gaji Tahun {{ date('Y') }}</h5>
            <canvas id="grafikGaji"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('grafikGaji').getContext('2d');
    const grafikGaji = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Total Gaji (Rp)',
                data: @json($dataGrafik), // Blade directive - aman untuk memasukkan array PHP ke JavaScript
                backgroundColor: '#1a237e',
                borderRadius: 5,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
