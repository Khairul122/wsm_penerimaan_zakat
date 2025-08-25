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

              <?php 
              $penerima = $data['detail'][0];
              $calculationSteps = $data['calculation_steps'];
              $statusClass = [
                'Sangat Layak' => 'success',
                'Layak' => 'info', 
                'Cukup Layak' => 'warning',
                'Kurang Layak' => 'secondary',
                'Tidak Layak' => 'danger'
              ];
              ?>

              <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                  <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                      <i class="mdi mdi-account-details me-2"></i>Detail WSM & Min-Max Normalization
                    </h4>
                    <div class="d-flex gap-2">
                      <a href="index.php?controller=WSM&action=index" class="btn btn-light btn-sm">
                        <i class="mdi mdi-arrow-left me-1"></i>Kembali
                      </a>
                      <button onclick="window.print()" class="btn btn-warning btn-sm">
                        <i class="mdi mdi-printer me-1"></i>Cetak
                      </button>
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="card bg-light h-100">
                        <div class="card-body">
                          <h5 class="card-title text-primary">
                            <i class="mdi mdi-account-circle me-2"></i>Informasi Penerima
                          </h5>
                          <hr>
                          <div class="mb-3">
                            <label class="text-muted small">Nama Lengkap</label>
                            <div class="fw-semibold"><?= htmlspecialchars($penerima['nama']) ?></div>
                          </div>
                          <div class="mb-3">
                            <label class="text-muted small">No. Kartu Keluarga</label>
                            <div class="font-monospace"><?= htmlspecialchars($penerima['no_kk']) ?></div>
                          </div>
                          <div class="row">
                            <div class="col-6">
                              <label class="text-muted small">Umur</label>
                              <div class="fw-semibold"><?= $penerima['umur'] ?> tahun</div>
                            </div>
                            <div class="col-6">
                              <label class="text-muted small">Tanggungan</label>
                              <div class="fw-semibold"><?= htmlspecialchars($penerima['tanggungan']) ?></div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-4">
                      <div class="card bg-light h-100">
                        <div class="card-body">
                          <h5 class="card-title text-success">
                            <i class="mdi mdi-calculator-variant me-2"></i>Hasil WSM
                          </h5>
                          <hr>
                          <div class="text-center">
                            <div class="mb-3">
                              <span class="badge bg-warning px-4 py-2 fs-5">
                                <i class="mdi mdi-trophy me-1"></i>Peringkat <?= $penerima['ranking'] ?>
                              </span>
                            </div>
                            <div class="mb-3">
                              <label class="text-muted small">Total Score WSM</label>
                              <div class="display-6 text-primary fw-bold"><?= number_format($penerima['total_score'], 6) ?></div>
                              <small class="text-muted">Rentang: 0.000000 - 1.000000</small>
                            </div>
                            <div>
                              <span class="badge bg-<?= $statusClass[$penerima['status_kelayakan']] ?> px-4 py-2 fs-6">
                                <?= $penerima['status_kelayakan'] ?>
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-4">
                      <div class="card bg-light h-100">
                        <div class="card-body">
                          <h5 class="card-title text-info">
                            <i class="mdi mdi-information me-2"></i>Data Tambahan
                          </h5>
                          <hr>
                          <div class="mb-3">
                            <label class="text-muted small">Pendapatan</label>
                            <div class="fw-semibold"><?= htmlspecialchars($penerima['pendapatan']) ?></div>
                          </div>
                          <div class="mb-3">
                            <label class="text-muted small">Pekerjaan</label>
                            <div><?= htmlspecialchars($penerima['status_pekerjaan']) ?></div>
                          </div>
                          <div class="mb-3">
                            <label class="text-muted small">Status Rumah</label>
                            <div><?= htmlspecialchars($penerima['status_kepemilikan_rumah']) ?></div>
                          </div>
                          <div>
                            <label class="text-muted small">Tanggal Perhitungan</label>
                            <div><?= date('d-m-Y H:i', strtotime($penerima['tanggal_perhitungan'])) ?></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                  <h5 class="mb-0">
                    <i class="mdi mdi-formula me-2"></i>Rumus Weighted Sum Model (WSM) & Min-Max Normalization
                  </h5>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="alert alert-info">
                        <h6><i class="mdi mdi-calculator me-2"></i>Weighted Sum Model (WSM)</h6>
                        <div class="bg-white p-3 rounded border mt-2">
                          <strong class="text-info">WSM = Σ(Wi × Ri)</strong><br>
                          <small class="text-muted">
                            Wi = Bobot kriteria ke-i<br>
                            Ri = Rating normalized kriteria ke-i<br>
                            Σ = Penjumlahan dari semua kriteria
                          </small>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="alert alert-success">
                        <h6><i class="mdi mdi-trending-up me-2"></i>Min-Max Normalization</h6>
                        <div class="bg-white p-3 rounded border mt-2">
                          <strong class="text-success">Benefit: Ri = (X - Min) / (Max - Min)</strong><br>
                          <strong class="text-warning">Cost: Ri = (Max - X) / (Max - Min)</strong><br>
                          <small class="text-muted">
                            X = Nilai asli<br>
                            Min = Nilai minimum<br>
                            Max = Nilai maksimum
                          </small>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="alert alert-primary mt-3">
                    <h6><i class="mdi mdi-lightbulb-on me-2"></i>Proses Perhitungan Lengkap:</h6>
                    <ol class="mb-0">
                      <li><strong>Langkah 1:</strong> Tentukan nilai asli (X) setiap kriteria</li>
                      <li><strong>Langkah 2:</strong> Normalisasi menggunakan Min-Max (Ri)</li>
                      <li><strong>Langkah 3:</strong> Kalikan dengan bobot (Wi × Ri)</li>
                      <li><strong>Langkah 4:</strong> Jumlahkan semua hasil (Total WSM)</li>
                      <li><strong>Langkah 5:</strong> Ranking berdasarkan total score tertinggi</li>
                    </ol>
                  </div>
                </div>
              </div>

              <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                  <h5 class="mb-0">
                    <i class="mdi mdi-clipboard-list me-2"></i>Detail Perhitungan WSM per Kriteria
                  </h5>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead class="table-dark">
                        <tr>
                          <th rowspan="2" class="text-center" style="width: 80px;">Kode</th>
                          <th rowspan="2">Kriteria</th>
                          <th rowspan="2" class="text-center" style="width: 80px;">Tipe</th>
                          <th rowspan="2" class="text-center" style="width: 100px;">Bobot (Wi)</th>
                          <th rowspan="2">Nilai Kategorial</th>
                          <th colspan="3" class="text-center">Min-Max Normalization</th>
                          <th colspan="2" class="text-center">WSM Calculation</th>
                        </tr>
                        <tr class="table-secondary">
                          <th class="text-center" style="width: 100px;">X (Asli)</th>
                          <th class="text-center" style="width: 120px;">Range Data</th>
                          <th class="text-center" style="width: 120px;">Ri (Normalized)</th>
                          <th class="text-center" style="width: 120px;">Wi × Ri</th>
                          <th style="min-width: 250px;">Formula Lengkap</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($calculationSteps['steps'] as $step): 
                          $kriteria = $step['kriteria'];
                          $minMaxInfo = $step['min_max_info'];
                        ?>
                          <tr>
                            <td class="text-center">
                              <span class="badge bg-primary px-3 py-2 font-monospace"><?= $kriteria['kode'] ?></span>
                            </td>
                            <td>
                              <div class="fw-semibold"><?= htmlspecialchars($kriteria['nama_kriteria']) ?></div>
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
                              <span class="badge bg-primary px-2 py-2"><strong><?= $kriteria['bobot'] ?></strong></span>
                              <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: <?= ($kriteria['bobot'] * 100) ?>%"></div>
                              </div>
                            </td>
                            <td><?= htmlspecialchars($kriteria['nilai_kategorial']) ?></td>
                            <td class="text-center">
                              <span class="badge bg-secondary px-3 py-2 fs-6"><?= $kriteria['nilai_numerik'] ?></span>
                            </td>
                            <td class="text-center">
                              <small class="text-muted">
                                <strong>Min:</strong> <?= $minMaxInfo['min_value'] ?><br>
                                <strong>Max:</strong> <?= $minMaxInfo['max_value'] ?><br>
                                <strong>Range:</strong> <?= $minMaxInfo['range_value'] ?>
                              </small>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-info px-3 py-2 fs-6"><?= number_format($kriteria['nilai_normalized'], 6) ?></span>
                              <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: <?= ($kriteria['nilai_normalized'] * 100) ?>%"></div>
                              </div>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-success px-3 py-2 fs-6"><?= number_format($kriteria['weighted_score'], 6) ?></span>
                            </td>
                            <td>
                              <div class="mb-2">
                                <small class="text-primary font-monospace">
                                  <strong>Min-Max:</strong><br>
                                  <?= $step['normalization_formula'] ?>
                                </small>
                              </div>
                              <div>
                                <small class="text-success font-monospace">
                                  <strong>WSM:</strong><br>
                                  <?= $step['wsm_calculation'] ?>
                                </small>
                              </div>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                      <tfoot class="table-light">
                        <tr>
                          <td colspan="8" class="text-end">
                            <strong class="fs-5">Total WSM Score = Σ(Wi × Ri) =</strong>
                          </td>
                          <td class="text-center">
                            <span class="badge bg-warning text-dark px-4 py-3 fs-4">
                              <?= number_format($calculationSteps['total_weighted_score'], 6) ?>
                            </span>
                          </td>
                          <td>
                            <small class="text-muted font-monospace">
                              <?php 
                              $formulas = [];
                              foreach ($calculationSteps['steps'] as $step) {
                                $formulas[] = number_format($step['kriteria']['weighted_score'], 6);
                              }
                              echo implode(' + ', $formulas);
                              ?>
                            </small>
                          </td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>

                  <div class="row mt-4">
                    <div class="col-md-6">
                      <div class="alert alert-success">
                        <h6><i class="mdi mdi-check-circle me-2"></i>Kesimpulan Perhitungan:</h6>
                        <ul class="mb-0">
                          <li><strong>Nama:</strong> <?= htmlspecialchars($penerima['nama']) ?></li>
                          <li><strong>Total Score WSM:</strong> <?= number_format($calculationSteps['total_weighted_score'], 6) ?></li>
                          <li><strong>Ranking:</strong> <?= $penerima['ranking'] ?></li>
                          <li><strong>Status:</strong> <?= $penerima['status_kelayakan'] ?></li>
                        </ul>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="alert alert-info">
                        <h6><i class="mdi mdi-information me-2"></i>Interpretasi Hasil:</h6>
                        <ul class="mb-0">
                          <li><strong>Score Range:</strong> 0.000000 - 1.000000</li>
                          <li><strong>Score Tinggi:</strong> Prioritas lebih tinggi</li>
                          <li><strong>Normalisasi:</strong> Semua kriteria setara (0-1)</li>
                          <li><strong>Pembobotan:</strong> Sesuai kepentingan kriteria</li>
                        </ul>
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

  <style>
    .font-monospace {
      font-family: 'Courier New', monospace;
    }
    
    .progress {
      border-radius: 10px;
    }
    
    .progress-bar {
      border-radius: 10px;
    }
    
    .table th {
      border-top: none;
      font-weight: 600;
      font-size: 0.875rem;
      vertical-align: middle;
    }
    
    .table td {
      vertical-align: middle;
      font-size: 0.875rem;
    }
    
    .display-6 {
      font-size: 2.5rem;
    }
    
    .alert h6 {
      margin-bottom: 0.5rem;
    }
    
    @media print {
      .btn-group, .no-print { display: none !important; }
      .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    }
    
    @media (max-width: 768px) {
      .display-6 {
        font-size: 2rem;
      }
      
      .table-responsive {
        font-size: 0.8rem;
      }
      
      .badge {
        font-size: 0.7rem;
      }
    }
  </style>

  <?php include 'template/script.php'; ?>
</body>
</html>