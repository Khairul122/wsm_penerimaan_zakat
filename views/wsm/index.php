<?php include('template/header.php'); ?>

<body class="with-welcome-text">
  <div class="container-scroller">
    <?php include 'template/navbar.php'; ?>
    <div class="container-fluid page-body-wrapper">
      <?php include 'template/setting_panel.php'; ?>
      <?php include 'template/sidebar.php'; ?>
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-12">

              <?php if (isset($_SESSION['alert'])): ?>
                <div class="alert alert-<?= $_SESSION['alert']['type'] == 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                  <i class="mdi mdi-<?= $_SESSION['alert']['type'] == 'success' ? 'check-circle' : 'alert-circle' ?> me-2"></i>
                  <?= $_SESSION['alert']['message'] ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['alert']); ?>
              <?php endif; ?>

              <div class="card shadow-sm mb-4">
                <div class="card-header bg-gradient-primary text-white">
                  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <div>
                      <h4 class="mb-1">
                        <i class="mdi mdi-calculator-variant me-2"></i>Weighted Sum Model (WSM) - Min-Max Normalization
                      </h4>
                      <p class="mb-0 opacity-75">Sistem Pendukung Keputusan Prioritas Penerima Zakat</p>
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-2 mt-3 mt-md-0">
                      <a href="index.php?controller=WSM&action=hitung" class="btn btn-warning btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghitung ulang WSM dengan Min-Max Normalization? Data sebelumnya akan dihapus.')">
                        <i class="mdi mdi-refresh me-1"></i>Hitung WSM
                      </a>
                      <?php if ($data['statistik']['total_penerima'] > 0): ?>
                        <a href="index.php?controller=WSM&action=normalization" class="btn btn-info btn-sm">
                          <i class="mdi mdi-chart-line me-1"></i>Detail Normalisasi
                        </a>
                        <a href="index.php?controller=WSM&action=reset" class="btn btn-danger btn-sm" onclick="return confirm('⚠️ PERINGATAN ⚠️\n\nApakah Anda yakin ingin mereset SEMUA data WSM?\n\n✓ Semua hasil perhitungan akan dihapus\n✓ Semua penilaian akan dihapus\n✓ Ranking akan direset\n\nData penerima zakat dan kriteria TIDAK akan terhapus.\n\nKlik OK untuk melanjutkan reset.')">
                          <i class="mdi mdi-delete-sweep me-1"></i>Reset Semua
                        </a>
                      <?php endif; ?>
                      <a href="index.php?controller=WSM&action=cetak" class="btn btn-light btn-sm" target="_blank">
                        <i class="mdi mdi-printer me-1"></i>Cetak Laporan
                      </a>
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <?php if ($data['statistik']['total_penerima'] > 0): ?>
                    <div class="alert alert-info mb-4">
                      <i class="mdi mdi-information me-2"></i>
                      <strong>Min-Max Normalization:</strong> Sistem menggunakan teknik normalisasi Min-Max untuk mengubah semua nilai kriteria ke rentang 0-1, sehingga kriteria dengan skala berbeda dapat dibandingkan secara adil.
                    </div>

                    <div class="row mb-4">
                      <div class="col-lg-2 col-md-4 col-6">
                        <div class="card bg-primary text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-account-group mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['total_penerima'] ?></h5>
                            <small>Total Penerima</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-6">
                        <div class="card bg-success text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-star mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['sangat_layak'] ?></h5>
                            <small>Sangat Layak</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-6">
                        <div class="card bg-info text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-thumb-up mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['layak'] ?></h5>
                            <small>Layak</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-6">
                        <div class="card bg-warning text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-minus-circle mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['cukup_layak'] ?></h5>
                            <small>Cukup Layak</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-6">
                        <div class="card bg-secondary text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-thumb-down mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['kurang_layak'] ?></h5>
                            <small>Kurang Layak</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4 col-6">
                        <div class="card bg-danger text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-close-circle mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['tidak_layak'] ?></h5>
                            <small>Tidak Layak</small>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row mb-4">
                      <div class="col-lg-8 col-md-7">
                        <form method="GET" action="index.php" class="d-flex flex-column flex-sm-row gap-2">
                          <input type="hidden" name="controller" value="WSM">
                          <input type="hidden" name="action" value="index">
                          <div class="input-group flex-grow-1">
                            <span class="input-group-text">
                              <i class="mdi mdi-magnify"></i>
                            </span>
                            <input type="text" name="search" class="form-control" placeholder="Cari nama penerima, status kelayakan, atau ranking..." value="<?= htmlspecialchars($data['search']) ?>">
                          </div>
                          <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                              <i class="mdi mdi-magnify me-1"></i>Cari
                            </button>
                            <?php if (!empty($data['search'])): ?>
                              <a href="index.php?controller=WSM&action=index" class="btn btn-outline-secondary">
                                <i class="mdi mdi-refresh me-1"></i>Reset
                              </a>
                            <?php endif; ?>
                          </div>
                        </form>
                      </div>
                      <div class="col-lg-4 col-md-5 text-end">
                        <div class="mt-2 mt-md-0">
                          <span class="badge bg-info">
                            <i class="mdi mdi-information me-1"></i>
                            Menampilkan <?= count($data['hasil_wsm']) ?> dari <?= $data['total_records'] ?> data
                          </span>
                        </div>
                      </div>
                    </div>

                    <?php if (!empty($data['search'])): ?>
                      <div class="alert alert-info d-flex align-items-center mb-3">
                        <i class="mdi mdi-information me-2"></i>
                        <span>Hasil pencarian untuk: <strong>"<?= htmlspecialchars($data['search']) ?>"</strong></span>
                      </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                      <table class="table table-hover table-striped">
                        <thead class="table-dark">
                          <tr>
                            <th class="text-center" style="width: 60px;">
                              <i class="mdi mdi-trophy me-1"></i>Rank
                            </th>
                            <th style="min-width: 180px;">
                              <i class="mdi mdi-account me-1"></i>Nama Penerima
                            </th>
                            <th class="text-center d-none d-md-table-cell" style="width: 80px;">
                              <i class="mdi mdi-calendar me-1"></i>Umur
                            </th>
                            <th class="d-none d-lg-table-cell" style="min-width: 120px;">
                              <i class="mdi mdi-account-group me-1"></i>Tanggungan
                            </th>
                            <th class="d-none d-xl-table-cell" style="min-width: 180px;">
                              <i class="mdi mdi-cash me-1"></i>Pendapatan
                            </th>
                            <th class="text-center" style="min-width: 100px;">
                              <i class="mdi mdi-calculator me-1"></i>Score WSM
                            </th>
                            <th class="text-center" style="min-width: 120px;">
                              <i class="mdi mdi-check-circle me-1"></i>Status
                            </th>
                            <th class="text-center" style="width: 100px;">
                              <i class="mdi mdi-cog me-1"></i>Aksi
                            </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($data['hasil_wsm'] as $h): ?>
                            <tr>
                              <td class="text-center">
                                <?php if ($h['ranking'] <= 3): ?>
                                  <span class="badge bg-warning px-3 py-2">
                                    <i class="mdi mdi-trophy me-1"></i><?= $h['ranking'] ?>
                                  </span>
                                <?php elseif ($h['ranking'] <= 10): ?>
                                  <span class="badge bg-success px-3 py-2">
                                    <i class="mdi mdi-medal me-1"></i><?= $h['ranking'] ?>
                                  </span>
                                <?php else: ?>
                                  <span class="badge bg-secondary px-3 py-2"><?= $h['ranking'] ?></span>
                                <?php endif; ?>
                              </td>
                              <td>
                                <div class="d-flex flex-column">
                                  <span class="fw-semibold"><?= htmlspecialchars($h['nama']) ?></span>
                                  <small class="text-muted d-md-none">
                                    <?= $h['umur'] ?> tahun | <?= htmlspecialchars($h['tanggungan']) ?>
                                  </small>
                                  <small class="text-muted d-xl-none">
                                    <?= htmlspecialchars($h['pendapatan']) ?>
                                  </small>
                                </div>
                              </td>
                              <td class="text-center d-none d-md-table-cell">
                                <span class="badge bg-info"><?= $h['umur'] ?> th</span>
                              </td>
                              <td class="d-none d-lg-table-cell">
                                <span class="badge bg-primary"><?= htmlspecialchars($h['tanggungan']) ?></span>
                              </td>
                              <td class="d-none d-xl-table-cell">
                                <small><?= htmlspecialchars($h['pendapatan']) ?></small>
                              </td>
                              <td class="text-center">
                                <div class="d-flex flex-column align-items-center">
                                  <span class="fw-bold text-primary"><?= number_format($h['total_score'], 6) ?></span>
                                  <div class="progress mt-1" style="width: 80px; height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: <?= min(100, ($h['total_score'] / 1) * 100) ?>%"></div>
                                  </div>
                                </div>
                              </td>
                              <td class="text-center">
                                <?php
                                $statusClass = [
                                  'Sangat Layak' => 'success',
                                  'Layak' => 'info', 
                                  'Cukup Layak' => 'warning',
                                  'Kurang Layak' => 'secondary',
                                  'Tidak Layak' => 'danger'
                                ];
                                $statusIcon = [
                                  'Sangat Layak' => 'star',
                                  'Layak' => 'thumb-up',
                                  'Cukup Layak' => 'minus-circle',
                                  'Kurang Layak' => 'thumb-down',
                                  'Tidak Layak' => 'close-circle'
                                ];
                                ?>
                                <span class="badge bg-<?= $statusClass[$h['status_kelayakan']] ?> px-3 py-2">
                                  <i class="mdi mdi-<?= $statusIcon[$h['status_kelayakan']] ?> me-1"></i>
                                  <span class="d-none d-lg-inline"><?= $h['status_kelayakan'] ?></span>
                                  <span class="d-lg-none"><?= substr($h['status_kelayakan'], 0, 1) ?></span>
                                </span>
                              </td>
                              <td class="text-center">
                                <a href="index.php?controller=WSM&action=detail&id=<?= $h['penerima_id'] ?>" class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                  <i class="mdi mdi-eye"></i>
                                </a>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>

                    <?php if ($data['total_pages'] > 1): ?>
                      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
                        <div class="mb-3 mb-md-0">
                          <span class="text-muted">
                            Halaman <?= $data['current_page'] ?> dari <?= $data['total_pages'] ?> 
                            (<?= $data['total_records'] ?> total hasil)
                          </span>
                        </div>
                        
                        <nav aria-label="Page navigation">
                          <ul class="pagination pagination-sm mb-0">
                            <?php if ($data['current_page'] > 1): ?>
                              <li class="page-item">
                                <a class="page-link" href="index.php?controller=WSM&action=index&page=1<?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                  <i class="mdi mdi-chevron-double-left"></i>
                                </a>
                              </li>
                              <li class="page-item">
                                <a class="page-link" href="index.php?controller=WSM&action=index&page=<?= $data['current_page'] - 1 ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                  <i class="mdi mdi-chevron-left"></i>
                                </a>
                              </li>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $data['current_page'] - 2);
                            $end = min($data['total_pages'], $data['current_page'] + 2);
                            
                            for ($i = $start; $i <= $end; $i++): ?>
                              <li class="page-item <?= $i == $data['current_page'] ? 'active' : '' ?>">
                                <a class="page-link" href="index.php?controller=WSM&action=index&page=<?= $i ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>"><?= $i ?></a>
                              </li>
                            <?php endfor; ?>

                            <?php if ($data['current_page'] < $data['total_pages']): ?>
                              <li class="page-item">
                                <a class="page-link" href="index.php?controller=WSM&action=index&page=<?= $data['current_page'] + 1 ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                  <i class="mdi mdi-chevron-right"></i>
                                </a>
                              </li>
                              <li class="page-item">
                                <a class="page-link" href="index.php?controller=WSM&action=index&page=<?= $data['total_pages'] ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                  <i class="mdi mdi-chevron-double-right"></i>
                                </a>
                              </li>
                            <?php endif; ?>
                          </ul>
                        </nav>
                      </div>
                    <?php endif; ?>

                  <?php else: ?>
                    <div class="text-center py-5">
                      <i class="mdi mdi-calculator-variant mdi-48px text-muted mb-3"></i>
                      <h5 class="text-muted">Belum Ada Hasil Perhitungan WSM</h5>
                      <p class="text-muted">Klik tombol "Hitung WSM" untuk memulai perhitungan dengan Min-Max Normalization prioritas penerima zakat.</p>
                      <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                        <a href="index.php?controller=WSM&action=hitung" class="btn btn-primary">
                          <i class="mdi mdi-calculator-variant me-1"></i>Mulai Hitung WSM
                        </a>
                        <a href="index.php?controller=WSM&action=reset" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin mereset semua data WSM yang tersimpan?')">
                          <i class="mdi mdi-delete-sweep me-1"></i>Reset Data
                        </a>
                      </div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <style>
    .bg-gradient-primary {
      background: linear-gradient(135deg, #007bff, #0056b3);
    }
    
    @media (max-width: 768px) {
      .table-responsive {
        font-size: 0.875rem;
      }
      
      .card-header h4 {
        font-size: 1.1rem;
      }
      
      .pagination {
        justify-content: center;
      }
      
      .badge {
        font-size: 0.75rem;
      }
    }
    
    .table th {
      border-top: none;
      font-weight: 600;
      font-size: 0.875rem;
    }
    
    .table td {
      vertical-align: middle;
      font-size: 0.875rem;
    }
    
    .progress {
      border-radius: 10px;
    }
    
    .progress-bar {
      border-radius: 10px;
    }
    
    .card.h-100 {
      transition: transform 0.2s;
    }
    
    .card.h-100:hover {
      transform: translateY(-2px);
    }
  </style>

  <?php include 'template/script.php'; ?>
</body>
</html>