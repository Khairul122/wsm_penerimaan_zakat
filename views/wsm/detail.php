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
                      <i class="mdi mdi-account-details me-2"></i>Detail Hasil WSM
                    </h4>
                    <a href="index.php?controller=WSM&action=index" class="btn btn-light btn-sm">
                      <i class="mdi mdi-arrow-left me-1"></i>Kembali
                    </a>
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
                            <i class="mdi mdi-calculator-variant me-2"></i>Hasil Perhitungan WSM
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
                              <div class="display-6 text-primary fw-bold"><?= number_format($penerima['total_score'], 4) ?></div>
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

              <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                  <h5 class="mb-0">
                    <i class="mdi mdi-clipboard-list me-2"></i>Detail Penilaian Per Kriteria
                  </h5>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead class="table-dark">
                        <tr>
                          <th style="width: 80px;">Kode</th>
                          <th>Nama Kriteria</th>
                          <th class="text-center" style="width: 100px;">Bobot</th>
                          <th class="text-center" style="width: 80px;">Tipe</th>
                          <th>Nilai Kategorial</th>
                          <th class="text-center" style="width: 100px;">Nilai Numerik</th>
                          <th class="text-center" style="width: 120px;">Score (Bobot × Nilai)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                        $totalScore = 0;
                        foreach ($data['detail'] as $d): 
                          if (empty($d['kode'])) continue;
                          $score = $d['bobot'] * $d['nilai_numerik'];
                          $totalScore += $score;
                        ?>
                          <tr>
                            <td>
                              <span class="badge bg-primary px-3 py-2 font-monospace"><?= $d['kode'] ?></span>
                            </td>
                            <td>
                              <div class="fw-semibold"><?= htmlspecialchars($d['nama_kriteria']) ?></div>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-primary"><?= $d['bobot'] ?></span>
                              <div class="progress mt-1" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: <?= ($d['bobot'] * 100) ?>%"></div>
                              </div>
                            </td>
                            <td class="text-center">
                              <?php if ($d['tipe'] == 'benefit'): ?>
                                <span class="badge bg-success">
                                  <i class="mdi mdi-trending-up me-1"></i>Benefit
                                </span>
                              <?php else: ?>
                                <span class="badge bg-danger">
                                  <i class="mdi mdi-trending-down me-1"></i>Cost
                                </span>
                              <?php endif; ?>
                            </td>
                            <td>
                              <span class="text-wrap"><?= htmlspecialchars($d['nilai_kategorial']) ?></span>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-info px-3 py-2 fs-6"><?= $d['nilai_numerik'] ?></span>
                            </td>
                            <td class="text-center">
                              <span class="fw-bold text-primary"><?= number_format($score, 4) ?></span>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                      <tfoot class="table-light">
                        <tr>
                          <th colspan="6" class="text-end">Total Score WSM:</th>
                          <th class="text-center">
                            <span class="badge bg-success px-3 py-2 fs-5"><?= number_format($totalScore, 4) ?></span>
                          </th>
                        </tr>
                      </tfoot>
                    </table>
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
    }
    
    .table td {
      vertical-align: middle;
      font-size: 0.875rem;
    }
    
    .display-6 {
      font-size: 2.5rem;
    }
    
    @media (max-width: 768px) {
      .display-6 {
        font-size: 2rem;
      }
      
      .table-responsive {
        font-size: 0.8rem;
      }
    }
  </style>

  <?php include 'template/script.php'; ?>
</body>
</html>