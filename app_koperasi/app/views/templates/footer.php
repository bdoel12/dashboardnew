</div> </main> </div> <script>
        // --- 1. Konfigurasi Line Chart (Keuangan) ---
        const financeCanvas = document.getElementById('financeChart');
        if (financeCanvas) {
            const lineCtx = financeCanvas.getContext('2d');
            
            const gradientSimpanan = lineCtx.createLinearGradient(0, 0, 0, 300);
            gradientSimpanan.addColorStop(0, 'rgba(20, 184, 166, 0.4)'); // Teal
            gradientSimpanan.addColorStop(1, 'rgba(20, 184, 166, 0)');

            const gradientPinjaman = lineCtx.createLinearGradient(0, 0, 0, 300);
            gradientPinjaman.addColorStop(0, 'rgba(245, 158, 11, 0.4)'); // Amber
            gradientPinjaman.addColorStop(1, 'rgba(245, 158, 11, 0)');

            new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'],
                    datasets: [
                        {
                            label: 'Pemasukan (Simpanan & Angsuran)',
                            data: [65, 78, 90, 81, 105, 120, 135],
                            borderColor: '#14b8a6',
                            backgroundColor: gradientSimpanan,
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#14b8a6',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Pengeluaran (Pinjaman & Penarikan)',
                            data: [40, 55, 60, 45, 70, 65, 80],
                            borderColor: '#f59e0b',
                            backgroundColor: gradientPinjaman,
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#f59e0b',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true, boxWidth: 8, padding: 20, font: { family: "'Inter', sans-serif", size: 12 } }
                        },
                        tooltip: {
                            backgroundColor: '#1e293b', padding: 12, titleFont: { size: 13 }, bodyFont: { size: 13 }, displayColors: true, cornerRadius: 8
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9', drawBorder: false },
                            ticks: { font: { size: 11, color: '#64748b' }, callback: function(value) { return 'Rp ' + value + 'Jt'; } }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { font: { size: 11, color: '#64748b' } }
                        }
                    },
                    interaction: { intersect: false, mode: 'index' },
                }
            });
        }

        // --- 2. Konfigurasi Doughnut Chart (Persentase Lingkaran) ---
        const circleCanvas = document.getElementById('circleChart');
        if (circleCanvas) {
            const circleCtx = circleCanvas.getContext('2d');
            
            new Chart(circleCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Tercapai', 'Sisa Target'],
                    datasets: [{
                        data: [78, 22],
                        backgroundColor: ['#14b8a6', '#f1f5f9'],
                        borderWidth: 0,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '80%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: true, backgroundColor: '#1e293b', padding: 10,
                            callbacks: { label: function(context) { return ' ' + context.label + ': ' + context.raw + '%'; } }
                        }
                    },
                    animation: { animateScale: true, animateRotate: true }
                }
            });
        }
    </script>
</body>
</html>