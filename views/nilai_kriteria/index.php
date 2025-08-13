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

              <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <div>
                      <h4 class="mb-1">
                        <i class="mdi mdi-table-edit me-2"></i>Nilai Kriteria Mapping
                      </h4>
                      <p class="mb-0 opacity-75">Konversi Data Kategorikal ke Numerik (1-5)</p>
                    </div>
                    <div>
                      <a href="index.php?controller=NilaiKriteria&action=tambah" class="btn btn-success btn-sm">
                        <i class="mdi mdi-plus me-1"></i>Tambah Mapping
                      </a>
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <?php if ($data['statistik']['total_mapping'] > 0): ?>
                    <div class="row mb-4">
                      <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card bg-primary text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-table-edit mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['total_mapping'] ?></h5>
                            <small>Total Mapping</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card bg-success text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-clipboard-list mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['total_kriteria_mapped'] ?></h5>
                            <small>Kriteria Mapped</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card bg-info text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-chart-line mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= number_format($data['statistik']['rata_rata_nilai'], 1) ?></h5>
                            <small>Rata-rata Nilai</small>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="card bg-warning text-white h-100">
                          <div class="card-body p-3 text-center">
                            <i class="mdi mdi-speedometer mdi-24px mb-2"></i>
                            <h5 class="mb-1"><?= $data['statistik']['nilai_terendah'] ?> - <?= $data['statistik']['nilai_tertinggi'] ?></h5>
                            <small>Range Nilai</small>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row mb-4">
                      <div class="col-lg-8 col-md-7">
                        <form method="GET" action="index.php" class="d-flex flex-column flex-sm-row gap-2">
                          <input type="hidden" name="controller" value="NilaiKriteria">
                          <input type="hidden" name="action" value="index">
                          <div class="input-group flex-grow-1">
                            <span class="input-group-text">
                              <i class="mdi mdi-magnify"></i>
                            </span>
                            <input type="text" name="search" class="form-control" placeholder="Cari kode, nama kriteria, atau nilai..." value="<?= htmlspecialchars($data['search']) ?>">
                          </div>
                          <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                              <i class="mdi mdi-magnify me-1"></i>Cari
                            </button>
                            <?php if (!empty($data['search'])): ?>
                              <a href="index.php?controller=NilaiKriteria&action=index" class="btn btn-outline-secondary">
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
                            Menampilkan <?= count($data['nilai_kriteria']) ?> dari <?= $data['total_records'] ?> data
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
                            <th class="text-center" style="width: 50px;">No</th>
                            <th style="min-width: 100px;">
                              <i class="mdi mdi-barcode me-1"></i>Kode
                            </th>
                            <th style="min-width: 200px;">
                              <i class="mdi mdi-clipboard-list me-1"></i>Nama Kriteria
                            </th>
                            <th class="text-center" style="min-width: 80px;">
                              <i class="mdi mdi-chart-line me-1"></i>Tipe
                            </th>
                            <th style="min-width: 250px;">
                              <i class="mdi mdi-format-text me-1"></i>Nilai Kategorial
                            </th>
                            <th class="text-center" style="min-width: 100px;">
                              <i class="mdi mdi-numeric me-1"></i>Nilai Numerik
                            </th>
                            <th class="text-center" style="width: 120px;">
                              <i class="mdi mdi-cog me-1"></i>Aksi
                            </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php 
                          $no = ($data['current_page'] - 1) * 15 + 1;
                          foreach ($data['nilai_kriteria'] as $nk): 
                          ?>
                            <tr>
                              <td class="text-center fw-bold"><?= $no++ ?></td>
                              <td>
                                <span class="badge bg-secondary px-3 py-2 font-monospace">
                                  <?= htmlspecialchars($nk['kode']) ?>
                                </span>
                              </td>
                              <td>
                                <div class="d-flex flex-column">
                                  <span class="fw-semibold"><?= htmlspecialchars($nk['nama_kriteria']) ?></span>
                                  <small class="text-muted d-lg-none">
                                    <?= ucfirst($nk['tipe']) ?> | Nilai: <?= $nk['nilai_numerik'] ?>
                                  </small>
                                </div>
                              </td>
                              <td class="text-center d-none d-lg-table-cell">
                                <?php if ($nk['tipe'] == 'benefit'): ?>
                                  <span class="badge bg-success px-3 py-2">
                                    <i class="mdi mdi-trending-up me-1"></i>Benefit
                                  </span>
                                <?php else: ?>
                                  <span class="badge bg-danger px-3 py-2">
                                    <i class="mdi mdi-trending-down me-1"></i>Cost
                                  </span>
                                <?php endif; ?>
                              </td>
                              <td>
                                <div class="text-wrap">
                                  <span class="fw-medium"><?= htmlspecialchars($nk['nilai_kategorial']) ?></span>
                                </div>
                              </td>
                              <td class="text-center">
                                <div class="d-flex flex-column align-items-center">
                                  <span class="badge bg-primary px-3 py-2 fs-6"><?= $nk['nilai_numerik'] ?></span>
                                  <div class="progress mt-1" style="width: 60px; height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: <?= ($nk['nilai_numerik'] / 5) * 100 ?>%"></div>
                                  </div>
                                  <small class="text-muted"><?= ($nk['nilai_numerik'] / 5) * 100 ?>%</small>
                                </div>
                              </td>
                              <td>
                                <div class="btn-group" role="group">
                                  <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="mdi mdi-dots-vertical"></i>
                                  </button>
                                  <ul class="dropdown-menu">
                                    <li>
                                      <a class="dropdown-item" href="index.php?controller=NilaiKriteria&action=edit&id=<?= $nk['id'] ?>">
                                        <i class="mdi mdi-pencil me-2 text-warning"></i>Edit
                                      </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                      <a class="dropdown-item text-danger" href="index.php?controller=NilaiKriteria&action=hapus&id=<?= $nk['id'] ?>" onclick="return confirm('Yakin ingin menghapus mapping ini?')">
                                        <i class="mdi mdi-delete me-2"></i>Hapus
                                      </a>
                                    </li>
                                  </ul>
                                </div>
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
                            (<?= $data['total_records'] ?> total mapping)
                          </span>
                        </div>
                        
                        <nav aria-label="Page navigation">
                          <ul class="pagination pagination-sm mb-0">
                            <?php if ($data['current_page'] > 1): ?>
                              <li class="page-item">
                                <a class="page-link" href="index.php?controller=NilaiKriteria&action=index&page=1<?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                  <i class="mdi mdi-chevron-double-left"></i>
                                </a>
                              </li>
                              <li class="page-item">
                                <a class="page-link" href="index.php?controller=NilaiKriteria&action=index&page=<?= $data['current_page'] - 1 ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                  <i class="mdi mdi-chevron-left"></i>
                                </a>
                              </li>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $data['current_page'] - 2);
                            $end = min($data['total_pages'], $data['current_page'] + 2);
                            
                            for ($i = $start; $i <= $end; $i++): ?>
                              <li class="page-item <?= $i == $data['current_page'] ? 'active' : '' ?>">
                                <a class="page-link" href="index.php?controller=NilaiKriteria&action=index&page=<?= $i ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>"><?= $i ?></a>
                              </li>
                            <?php endfor; ?>

                            <?php if ($data['current_page'] < $data['total_pages']): ?>
                              <li class="page-item">
                                <a class="page-link" href="index.php?controller=NilaiKriteria&action=index&page=<?= $data['current_page'] + 1 ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                  <i class="mdi mdi-chevron-right"></i>
                                </a>
                              </li>
                              <li class="page-item">
                                <a class="page-link" href="index.php?controller=NilaiKriteria&action=index&page=<?= $data['total_pages'] ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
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
                      <i class="mdi mdi-table-edit mdi-48px text-muted mb-3"></i>
                      <h5 class="text-muted">Belum Ada Mapping Nilai Kriteria</h5>
                      <p class="text-muted">Mulai dengan menambahkan mapping nilai kategorikal ke numerik untuk setiap kriteria.</p>
                      <a href="index.php?controller=NilaiKriteria&action=tambah" class="btn btn-primary">
                        <i class="mdi mdi-plus me-1"></i>Tambah Mapping Pertama
                      </a>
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
    
    .font-monospace {
      font-family: 'Courier New', monospace;
    }
    
    .card.h-100 {
      transition: transform 0.2s;
    }
    
    .card.h-100:hover {
      transform: translateY(-2px);
    }
    
    .text-wrap {
      word-wrap: break-word;
      white-space: normal;
    }
  </style>

  <?php include 'template/script.php'; ?>
</body>
</html>