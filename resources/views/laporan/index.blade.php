<h1>Laporan Penyewaan</h1>

<h3>Total Pendapatan:
Rp {{ number_format($pendapatan) }}</h3>

<canvas id="chart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($bulan) !!},
        datasets: [{
            label: 'Jumlah Penyewaan',
            data: {!! json_encode($data) !!},
            backgroundColor: '#16a34a'
        }]
    }
});
</script>