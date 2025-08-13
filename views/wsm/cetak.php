<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil WSM - Sistem Pendukung Keputusan Penerima Zakat</title>
    <style>
        @media print {
            .no-print { display: none; }
            @page { margin: 1cm; }
        }
        
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: bold;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        
        .info-box {
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .info-row:last-child {
            margin-bottom: 0;
        }
        
        .statistik {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
        }
        
        .stat-card h3 {
            margin: 0 0 5px 0;
            font-size: 24px;
            color: #007bff;
        }
        
        .stat-card p {
            margin: 0;
            font-size: 12px;
            font-weight: bold;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            text-align: center;
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .ranking-1, .ranking-2, .ranking-3 {
            font-weight: bold;
        }
        
        .ranking-1 { background-color: #fff3cd; }
        .ranking-2 { background-color: #f8f9fa; }
        .ranking-3 { background-color: #f1f3f4; }
        
        .status-sangat-layak { background-color: #d1f2eb; color: #0f5132; }
        .status-layak { background-color: #cce7f0; color: #055160; }
        .status-cukup-layak { background-color: #fff3cd; color: #664d03; }
        .status-kurang-layak { background-color: #f8d7da; color: #721c24; }
        .status-tidak-layak { background-color: #f5c6cb; color: #721c24; }
        
        .footer {
            margin-top: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }
        
        .signature {
            text-align: center;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
        }
        
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .print-btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">
        🖨️ Cetak Laporan
    </button>

    <div class="header">
        <h1>Laporan Hasil Perhitungan</h1>
        <h2>Weighted Sum Model (WSM)</h2>
        <p>Sistem Pendukung Keputusan Untuk Menentukan Prioritas Penerima Program Sosial Berbasis Zakat</p>
        <p>Baitumal Lhokseumawe</p>
    </div>

    <div class="info-box">
        <div class="info-row">
            <strong>Tanggal Cetak:</strong>
            <span><?= $data['tanggal'] ?></span>
        </div>
        <div class="info-row">
            <strong>Dicetak Oleh:</strong>
            <span><?= htmlspecialchars($data['user']) ?></span>
        </div>
        <div class="info-row">
            <strong>Total Data:</strong>
            <span><?= $data['statistik']['total_penerima'] ?> Penerima Zakat</span>
        </div>
    </div>

    <h3>📊 Statistik Hasil Penilaian</h3>
    <div class="statistik">
        <div class="stat-card">
            <h3><?= $data['statistik']['sangat_layak'] ?></h3>
            <p>Sangat Layak</p>
        </div>
        <div class="stat-card">
            <h3><?= $data['statistik']['layak'] ?></h3>
            <p>Layak</p>
        </div>
        <div class="stat-card">
            <h3><?= $data['statistik']['cukup_layak'] ?></h3>
            <p>Cukup Layak</p>
        </div>
        <div class="stat-card">
            <h3><?= $data['statistik']['kurang_layak'] ?></h3>
            <p>Kurang Layak</p>
        </div>
        <div class="stat-card">
            <h3><?= $data['statistik']['tidak_layak'] ?></h3>
            <p>Tidak Layak</p>
        </div>
    </div>

    <h3>🏆 Daftar Peringkat Penerima Zakat</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">Rank</th>
                <th style="width: 200px;">Nama Penerima</th>
                <th style="width: 60px;">Umur</th>
                <th style="width: 100px;">Tanggungan</th>
                <th style="width: 150px;">Pendapatan</th>
                <th style="width: 100px;">Score WSM</th>
                <th style="width: 120px;">Status Kelayakan</th>
                <th>No. KK</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['hasil_wsm'] as $h): ?>
                <tr class="<?= $h['ranking'] <= 3 ? 'ranking-' . $h['ranking'] : '' ?>">
                    <td class="text-center">
                        <?php if ($h['ranking'] <= 3): ?>
                            🏆 <?= $h['ranking'] ?>
                        <?php else: ?>
                            <?= $h['ranking'] ?>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($h['nama']) ?></td>
                    <td class="text-center"><?= $h['umur'] ?></td>
                    <td><?= htmlspecialchars($h['tanggungan']) ?></td>
                    <td><?= htmlspecialchars($h['pendapatan']) ?></td>
                    <td class="text-center"><?= number_format($h['total_score'], 4) ?></td>
                    <td class="text-center status-<?= strtolower(str_replace(' ', '-', $h['status_kelayakan'])) ?>">
                        <?= $h['status_kelayakan'] ?>
                    </td>
                    <td><?= htmlspecialchars($h['no_kk']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="info-box">
        <h4>📋 Keterangan Metode WSM:</h4>
        <p><strong>Weighted Sum Model (WSM)</strong> adalah metode pengambilan keputusan multi-kriteria yang menghitung total skor berdasarkan bobot dan nilai setiap kriteria.</p>
        <p><strong>Formula:</strong> Score = Σ(Bobot × Nilai) untuk setiap kriteria</p>
        <p><strong>Kriteria Penilaian:</strong> Pendapatan (31%), Tanggungan (20%), Kesehatan (15%), Kondisi Rumah (11%), Pekerjaan (8%), Status Rumah (6%), Usia (4%), Pendidikan (3%), Kendaraan (1%)</p>
        <p><strong>Kategori Status:</strong></p>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li><strong>Sangat Layak:</strong> Peringkat 1-10 (Prioritas Utama)</li>
            <li><strong>Layak:</strong> Peringkat 11-25 (Prioritas Tinggi)</li>
            <li><strong>Cukup Layak:</strong> Peringkat 26-50 (Prioritas Sedang)</li>
            <li><strong>Kurang Layak:</strong> Peringkat 51-75 (Prioritas Rendah)</li>
            <li><strong>Tidak Layak:</strong> Peringkat >75 (Tidak Prioritas)</li>
        </ul>
    </div>

    <div class="footer">
        <div class="signature">
            <p><strong>Mengetahui,</strong></p>
            <p><strong>Kepala Baitumal Lhokseumawe</strong></p>
            <div class="signature-line">
                <p>(...................................)</p>
            </div>
        </div>
        <div class="signature">
            <p><strong>Lhokseumawe, <?= $data['tanggal'] ?></strong></p>
            <p><strong>Petugas Data</strong></p>
            <div class="signature-line">
                <p><?= htmlspecialchars($data['user']) ?></p>
            </div>
        </div>
    </div>

    <script>
        // Auto print saat halaman dimuat (opsional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>