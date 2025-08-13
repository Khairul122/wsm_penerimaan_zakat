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
            <div class="col-sm-12">

              <?php if (isset($_SESSION['alert'])): ?>
                <div class="alert alert-<?= $_SESSION['alert']['type'] == 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                  <i class="mdi mdi-<?= $_SESSION['alert']['type'] == 'success' ? 'check-circle' : 'alert-circle' ?> me-2"></i>
                  <?= $_SESSION['alert']['message'] ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['alert']); ?>
              <?php endif; ?>

              <div class="home-tab">
                <div class="row">
                  <div class="col-12 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <div class="d-sm-flex justify-content-between align-items-start">
                          <div>
                            <h4 class="card-title card-title-dash">Dashboard Sistem Penerima Zakat</h4>
                            <p class="card-subtitle card-subtitle-dash">Sistem Pendukung Keputusan Menggunakan Metode Weighted Sum Model (WSM)</p>
                            <p class="text-muted">Selamat datang, <strong><?= htmlspecialchars($data['nama']) ?></strong> (<?= ucfirst($data['role']) ?>)</p>
                          </div>
                          <?php if ($data['role'] == 'admin'): ?>
                          <div>
                            <a href="index.php?controller=Dashboard&action=hitungWSM" class="btn btn-primary btn-lg text-white mb-0 me-0" onclick="return confirm('Apakah Anda yakin ingin menghitung ulang WSM?')">
                              <i class="mdi mdi-calculator me-2"></i>Hitung WSM
                            </a>
                          </div>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Statistik Utama -->
                <div class="row">
                  <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                          <h4 class="card-title card-title-dash">Total Penerima</h4>
                          <i class="mdi mdi-account-group icon-lg text-primary"></i>
                        </div>
                        <div class="row">
                          <div class="col-8">
                            <h2 class="mb-0"><?= $data['statistik_penerima']['total_penerima'] ?></h2>
                            <p class="text-muted small">Calon penerima zakat</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                          <h4 class="card-title card-title-dash">Total Kriteria</h4>
                          <i class="mdi mdi-clipboard-list icon-lg text-success"></i>
                        </div>
                        <div class="row">
                          <div class="col-8">
                            <h2 class="mb-0"><?= count($data['statistik_kriteria']) ?></h2>
                            <p class="text-muted small">Kriteria penilaian</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                          <h4 class="card-title card-title-dash">Total Mapping</h4>
                          <i class="mdi mdi-table-edit icon-lg text-warning"></i>
                        </div>
                        <div class="row">
                          <div class="col-8">
                            <h2 class="mb-0"><?= $data['statistik_mapping']['total_mapping'] ?></h2>
                            <p class="text-muted small">Nilai kriteria mapping</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                          <h4 class="card-title card-title-dash">Hasil WSM</h4>
                          <i class="mdi mdi-calculator-variant icon-lg text-info"></i>
                        </div>
                        <div class="row">
                          <div class="col-8">
                            <h2 class="mb-0"><?= $data['statistik_wsm']['total_penerima'] ?? 0 ?></h2>
                            <p class="text-muted small">Penerima terkalkulasi</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Statistik WSM -->
                <?php if (isset($data['statistik_wsm']) && $data['statistik_wsm']['total_penerima'] > 0): ?>
                <div class="row">
                  <div class="col-12">
                    <div class="card card-rounded">
                      <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                          <i class="mdi mdi-chart-pie me-2"></i>Distribusi Status Kelayakan Penerima Zakat
                        </h5>
                      </div>
                      <div class="card-body">
                        <div class="row">
                          <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <div class="card bg-success text-white h-100">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-star mdi-24px mb-2"></i>
                                <h4><?= $data['statistik_wsm']['sangat_layak'] ?></h4>
                                <small>Sangat Layak</small>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <div class="card bg-info text-white h-100">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-thumb-up mdi-24px mb-2"></i>
                                <h4><?= $data['statistik_wsm']['layak'] ?></h4>
                                <small>Layak</small>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <div class="card bg-warning text-white h-100">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-minus-circle mdi-24px mb-2"></i>
                                <h4><?= $data['statistik_wsm']['cukup_layak'] ?></h4>
                                <small>Cukup Layak</small>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <div class="card bg-secondary text-white h-100">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-thumb-down mdi-24px mb-2"></i>
                                <h4><?= $data['statistik_wsm']['kurang_layak'] ?></h4>
                                <small>Kurang Layak</small>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <div class="card bg-danger text-white h-100">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-close-circle mdi-24px mb-2"></i>
                                <h4><?= $data['statistik_wsm']['tidak_layak'] ?></h4>
                                <small>Tidak Layak</small>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <div class="card bg-dark text-white h-100">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-calculator mdi-24px mb-2"></i>
                                <h4><?= number_format($data['statistik_wsm']['rata_rata_score'], 2) ?></h4>
                                <small>Rata-rata Score</small>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php endif; ?>

                <!-- Charts Section -->
                <div class="row">
                  <?php if (isset($data['distribusi_status']) && !empty($data['distribusi_status'])): ?>
                  <div class="col-lg-6 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <h4 class="card-title">Distribusi Status Kelayakan</h4>
                        <div class="chart-container" style="height: 300px;">
                          <canvas id="statusChart"></canvas>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php endif; ?>

                  <div class="col-lg-6 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <h4 class="card-title">Statistik Penerima</h4>
                        <div class="chart-container" style="height: 300px;">
                          <canvas id="penerimaChart"></canvas>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Top Penerima -->
                <?php if (isset($data['top_penerima']) && !empty($data['top_penerima'])): ?>
                <div class="row">
                  <div class="col-12 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                          <h4 class="card-title">🏆 Top 5 Penerima Prioritas Tertinggi</h4>
                          <a href="index.php?controller=WSM&action=index" class="btn btn-outline-primary btn-sm">
                            <i class="mdi mdi-eye me-1"></i>Lihat Semua
                          </a>
                        </div>
                        <div class="table-responsive">
                          <table class="table table-hover">
                            <thead class="table-light">
                              <tr>
                                <th class="text-center">Ranking</th>
                                <th>Nama Penerima</th>
                                <th class="text-center">Umur</th>
                                <th>Tanggungan</th>
                                <th>Pendapatan</th>
                                <th class="text-center">Score WSM</th>
                                <th class="text-center">Status</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php foreach ($data['top_penerima'] as $index => $penerima): ?>
                                <tr>
                                  <td class="text-center">
                                    <?php if ($index == 0): ?>
                                      <span class="badge bg-warning px-3 py-2">🥇 <?= $penerima['ranking'] ?></span>
                                    <?php elseif ($index == 1): ?>
                                      <span class="badge bg-secondary px-3 py-2">🥈 <?= $penerima['ranking'] ?></span>
                                    <?php elseif ($index == 2): ?>
                                      <span class="badge bg-dark px-3 py-2">🥉 <?= $penerima['ranking'] ?></span>
                                    <?php else: ?>
                                      <span class="badge bg-primary px-3 py-2"><?= $penerima['ranking'] ?></span>
                                    <?php endif; ?>
                                  </td>
                                  <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($penerima['nama']) ?></div>
                                  </td>
                                  <td class="text-center">
                                    <span class="badge bg-info"><?= $penerima['umur'] ?> th</span>
                                  </td>
                                  <td><?= htmlspecialchars($penerima['tanggungan']) ?></td>
                                  <td>
                                    <small><?= htmlspecialchars($penerima['pendapatan']) ?></small>
                                  </td>
                                  <td class="text-center">
                                    <span class="fw-bold text-primary"><?= number_format($penerima['total_score'], 4) ?></span>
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
                                    ?>
                                    <span class="badge bg-<?= $statusClass[$penerima['status_kelayakan']] ?>">
                                      <?= $penerima['status_kelayakan'] ?>
                                    </span>
                                  </td>
                                </tr>
                              <?php endforeach; ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php endif; ?>

                <!-- Tabel Kriteria -->
                <div class="row">
                  <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                          <h4 class="card-title">📊 Kriteria Penilaian & Bobot</h4>
                          <a href="index.php?controller=Kriteria&action=index" class="btn btn-outline-primary btn-sm">
                            <i class="mdi mdi-pencil me-1"></i>Kelola Kriteria
                          </a>
                        </div>
                        <div class="table-responsive mt-3">
                          <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                              <tr>
                                <th class="text-center">Kode</th>
                                <th>Nama Kriteria</th>
                                <th class="text-center">Bobot</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-center">Progress Bobot</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php if (!empty($data['statistik_kriteria'])): ?>
                                <?php foreach ($data['statistik_kriteria'] as $kriteria): ?>
                                <tr>
                                  <td class="text-center">
                                    <span class="badge bg-secondary px-3 py-2 font-monospace"><?= $kriteria['kode'] ?></span>
                                  </td>
                                  <td><?= htmlspecialchars($kriteria['nama_kriteria']) ?></td>
                                  <td class="text-center">
                                    <span class="fw-bold"><?= $kriteria['bobot'] ?></span>
                                  </td>
                                  <td class="text-center">
                                    <?php if ($kriteria['tipe'] == 'benefit'): ?>
                                      <span class="badge bg-success">
                                        <i class="mdi mdi-trending-up me-1"></i>Benefit
                                      </span>
                                    <?php else: ?>
                                      <span class="badge bg-danger">
                                        <i class="mdi mdi-trending-down me-1"></i>Cost
                                      </span>
                                    <?php endif; ?>
                                  </td>
                                  <td class="text-center">
                                    <div class="progress" style="height: 8px;">
                                      <div class="progress-bar bg-primary" style="width: <?= ($kriteria['bobot'] * 100) ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?= ($kriteria['bobot'] * 100) ?>%</small>
                                  </td>
                                </tr>
                                <?php endforeach; ?>
                              <?php else: ?>
                                <tr>
                                  <td colspan="5" class="text-center text-muted">Belum ada data kriteria</td>
                                </tr>
                              <?php endif; ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                  <div class="col-12">
                    <div class="card card-rounded">
                      <div class="card-body">
                        <h4 class="card-title mb-3">🚀 Quick Actions</h4>
                        <div class="row">
                          <div class="col-lg-3 col-md-6 mb-3">
                            <a href="index.php?controller=PenerimaZakat&action=index" class="card bg-light text-decoration-none">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-account-group mdi-36px text-primary mb-2"></i>
                                <h6 class="mb-0">Kelola Penerima</h6>
                                <small class="text-muted">Data penerima zakat</small>
                              </div>
                            </a>
                          </div>
                          <div class="col-lg-3 col-md-6 mb-3">
                            <a href="index.php?controller=Kriteria&action=index" class="card bg-light text-decoration-none">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-clipboard-list mdi-36px text-success mb-2"></i>
                                <h6 class="mb-0">Kelola Kriteria</h6>
                                <small class="text-muted">Setup kriteria & bobot</small>
                              </div>
                            </a>
                          </div>
                          <div class="col-lg-3 col-md-6 mb-3">
                            <a href="index.php?controller=NilaiKriteria&action=index" class="card bg-light text-decoration-none">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-table-edit mdi-36px text-warning mb-2"></i>
                                <h6 class="mb-0">Nilai Mapping</h6>
                                <small class="text-muted">Konversi kategorikal</small>
                              </div>
                            </a>
                          </div>
                          <div class="col-lg-3 col-md-6 mb-3">
                            <a href="index.php?controller=WSM&action=index" class="card bg-light text-decoration-none">
                              <div class="card-body text-center p-3">
                                <i class="mdi mdi-calculator-variant mdi-36px text-info mb-2"></i>
                                <h6 class="mb-0">Hasil WSM</h6>
                                <small class="text-muted">Ranking & analisis</small>
                              </div>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include 'template/script.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <script>
    $(document).ready(function() {
      // Status Chart
      <?php if (isset($data['distribusi_status']) && !empty($data['distribusi_status'])): ?>
      var ctx = document.getElementById('statusChart');
      if (ctx) {
        ctx = ctx.getContext('2d');
        var statusChart = new Chart(ctx, {
          type: 'doughnut',
          data: {
            labels: [
              <?php foreach ($data['distribusi_status'] as $status): ?>
                '<?= $status['status_kelayakan'] ?>',
              <?php endforeach; ?>
            ],
            datasets: [{
              data: [
                <?php foreach ($data['distribusi_status'] as $status): ?>
                  <?= $status['jumlah'] ?>,
                <?php endforeach; ?>
              ],
              backgroundColor: [
                'rgba(40, 167, 69, 0.8)',
                'rgba(23, 162, 184, 0.8)', 
                'rgba(255, 193, 7, 0.8)',
                'rgba(108, 117, 125, 0.8)',
                'rgba(220, 53, 69, 0.8)'
              ],
              borderWidth: 2
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                position: 'bottom'
              }
            }
          }
        });
      }
      <?php endif; ?>

      // Penerima Chart
      var penerimaCtx = document.getElementById('penerimaChart');
      if (penerimaCtx) {
        penerimaCtx = penerimaCtx.getContext('2d');
        var penerimaChart = new Chart(penerimaCtx, {
          type: 'bar',
          data: {
            labels: ['Usia Muda (<30)', 'Usia Produktif (30-50)', 'Usia Tua (>50)', 'Tanggungan Besar', 'Pendapatan Rendah'],
            datasets: [{
              label: 'Jumlah Penerima',
              data: [
                <?= $data['statistik_penerima']['usia_muda'] ?>,
                <?= $data['statistik_penerima']['usia_produktif'] ?>,
                <?= $data['statistik_penerima']['usia_tua'] ?>,
                <?= $data['statistik_penerima']['tanggungan_besar'] ?>,
                <?= $data['statistik_penerima']['pendapatan_rendah'] ?>
              ],
              backgroundColor: [
                'rgba(54, 162, 235, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(153, 102, 255, 0.7)',
                'rgba(255, 99, 132, 0.7)'
              ],
              borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 99, 132, 1)'
              ],
              borderWidth: 1
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              y: {
                beginAtZero: true
              }
            },
            plugins: {
              legend: {
                display: false
              }
            }
          }
        });
      }
    });
  </script>

  <style>
    .card.bg-light:hover {
      transform: translateY(-2px);
      transition: transform 0.2s;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .chart-container {
      position: relative;
    }
    
    .progress {
      border-radius: 10px;
    }
    
    .progress-bar {
      border-radius: 10px;
    }
    
    @media (max-width: 768px) {
      .card-title-dash {
        font-size: 1.1rem;
      }
      
      .icon-lg {
        font-size: 1.5rem !important;
      }
    }
  </style>
</body>
</html>