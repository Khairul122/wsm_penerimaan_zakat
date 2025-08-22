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

              <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <h4 class="mb-2 mb-md-0">
                      <i class="mdi mdi-account-group me-2"></i>Data Penerima Zakat
                    </h4>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                      <a href="index.php?controller=PenerimaZakat&action=upload" class="btn btn-light btn-sm">
                        <i class="mdi mdi-file-excel me-1"></i>Upload Excel
                      </a>
                      <!-- Add this button in your header section where other buttons are -->
                      <div class="d-flex gap-2">
                          <a href="index.php?controller=PenerimaZakat&action=tambah" class="btn btn-success btn-sm">
                              <i class="mdi mdi-plus me-1"></i>Tambah Data
                          </a>
                          <a href="index.php?controller=PenerimaZakat&action=upload" class="btn btn-info btn-sm">
                              <i class="mdi mdi-upload me-1"></i>Import Excel
                          </a>
                          <?php if ($data['total_records'] > 0): ?>
                          <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#resetModal">
                              <i class="mdi mdi-delete-sweep me-1"></i>Reset Semua
                          </button>
                          <?php endif; ?>
                      </div>
                      
                      <!-- Add this modal at the end of your view file -->
                      <div class="modal fade" id="resetModal" tabindex="-1">
                          <div class="modal-dialog">
                              <div class="modal-content">
                                  <div class="modal-header">
                                      <h5 class="modal-title">Konfirmasi Reset Semua Data</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                  </div>
                                  <div class="modal-body">
                                      <div class="alert alert-warning">
                                          <i class="mdi mdi-alert-triangle me-2"></i>
                                          <strong>Peringatan!</strong> Tindakan ini akan menghapus semua data penerima zakat (<?= $data['total_records'] ?> data) dan tidak dapat dibatalkan.
                                      </div>
                                      <p>Apakah Anda yakin ingin melanjutkan?</p>
                                  </div>
                                  <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                      <form method="POST" action="index.php?controller=PenerimaZakat&action=resetAll" style="display: inline;">
                                          <input type="hidden" name="confirm_reset" value="1">
                                          <button type="submit" class="btn btn-danger">Ya, Hapus Semua</button>
                                      </form>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <div class="row mb-4">
                    <div class="col-lg-8 col-md-7">
                      <form method="GET" action="index.php" class="d-flex flex-column flex-sm-row gap-2">
                        <input type="hidden" name="controller" value="PenerimaZakat">
                        <input type="hidden" name="action" value="index">
                        <div class="input-group flex-grow-1">
                          <span class="input-group-text">
                            <i class="mdi mdi-magnify"></i>
                          </span>
                          <input type="text" name="search" class="form-control" placeholder="Cari nama, pekerjaan, pendapatan, dll..." value="<?= htmlspecialchars($data['search']) ?>">
                        </div>
                        <div class="d-flex gap-2">
                          <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-magnify me-1"></i>Cari
                          </button>
                          <?php if (!empty($data['search'])): ?>
                            <a href="index.php?controller=PenerimaZakat&action=index" class="btn btn-outline-secondary">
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
                          Menampilkan <?= count($data['penerima_zakat']) ?> dari <?= $data['total_records'] ?> data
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
                          <th style="min-width: 150px;">Nama</th>
                          <th style="min-width: 120px;">Kecamatan</th>
                          <th class="text-center" style="width: 80px;">Umur</th>
                          <th style="min-width: 120px;">Tanggungan</th>
                          <th style="min-width: 180px;">Pendapatan</th>
                          <th style="min-width: 140px;">Pekerjaan</th>
                          <th class="d-none d-lg-table-cell" style="min-width: 140px;">Status Rumah</th>
                          <th class="d-none d-xl-table-cell" style="min-width: 120px;">Kondisi Rumah</th>
                          <th class="d-none d-xl-table-cell" style="min-width: 120px;">Pendidikan</th>
                          <th class="d-none d-xxl-table-cell" style="min-width: 200px;">Kesehatan</th>
                          <th class="d-none d-xxl-table-cell" style="min-width: 160px;">Kendaraan</th>
                          <th class="d-none d-lg-table-cell" style="min-width: 140px;">No KK</th>
                          <th class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                        $no = ($data['current_page'] - 1) * 10 + 1;
                        foreach ($data['penerima_zakat'] as $p): 
                        ?>
                          <tr>
                            <td class="text-center fw-bold"><?= $no++ ?></td>
                            <td>
                              <div class="d-flex flex-column">
                                <span class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></span>
                                <small class="text-muted d-lg-none">
                                  <?= htmlspecialchars($p['status_kepemilikan_rumah']) ?> | <?= htmlspecialchars($p['kondisi_rumah']) ?>
                                </small>
                              </div>
                            </td>
                            <td>
                              <small><?= htmlspecialchars($p['kecamatan']) ?></small>
                            </td>
                            <td class="text-center">
                              <span class="badge bg-secondary"><?= $p['umur'] ?> th</span>
                            </td>
                            <td>
                              <span class="badge bg-primary"><?= htmlspecialchars($p['tanggungan']) ?></span>
                            </td>
                            <td>
                              <div class="text-truncate" style="max-width: 180px;" title="<?= htmlspecialchars($p['pendapatan']) ?>">
                                <small><?= htmlspecialchars($p['pendapatan']) ?></small>
                              </div>
                            </td>
                            <td>
                              <div class="text-truncate" style="max-width: 140px;" title="<?= htmlspecialchars($p['status_pekerjaan']) ?>">
                                <small><?= htmlspecialchars($p['status_pekerjaan']) ?></small>
                              </div>
                            </td>
                            <td class="d-none d-lg-table-cell">
                              <small><?= htmlspecialchars($p['status_kepemilikan_rumah']) ?></small>
                            </td>
                            <td class="d-none d-xl-table-cell text-center">
                              <?php if ($p['kondisi_rumah'] == 'Layak'): ?>
                                <span class="badge bg-success">Layak</span>
                              <?php else: ?>
                                <span class="badge bg-warning">Tidak Layak</span>
                              <?php endif; ?>
                            </td>
                            <td class="d-none d-xl-table-cell">
                              <small><?= htmlspecialchars($p['pendidikan']) ?></small>
                            </td>
                            <td class="d-none d-xxl-table-cell">
                              <div class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($p['kesehatan']) ?>">
                                <small><?= htmlspecialchars($p['kesehatan']) ?></small>
                              </div>
                            </td>
                            <td class="d-none d-xxl-table-cell">
                              <small><?= htmlspecialchars($p['kendaraan']) ?></small>
                            </td>
                            <td class="d-none d-lg-table-cell">
                              <small class="font-monospace"><?= htmlspecialchars($p['no_kk']) ?></small>
                            </td>
                            <td>
                              <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                  <i class="mdi mdi-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu">
                                  <li>
                                    <a class="dropdown-item" href="index.php?controller=PenerimaZakat&action=edit&id=<?= $p['id'] ?>">
                                      <i class="mdi mdi-pencil me-2"></i>Edit
                                    </a>
                                  </li>
                                  <li><hr class="dropdown-divider"></li>
                                  <li>
                                    <a class="dropdown-item text-danger" href="index.php?controller=PenerimaZakat&action=hapus&id=<?= $p['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                      <i class="mdi mdi-delete me-2"></i>Hapus
                                    </a>
                                  </li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                        <?php if (empty($data['penerima_zakat'])): ?>
                          <tr>
                            <td colspan="14" class="text-center py-5">
                              <div class="d-flex flex-column align-items-center">
                                <i class="mdi mdi-database-off mdi-48px text-muted mb-3"></i>
                                <h5 class="text-muted">
                                  <?= !empty($data['search']) ? 'Tidak ada data yang sesuai dengan pencarian' : 'Belum ada data penerima zakat' ?>
                                </h5>
                                <?php if (!empty($data['search'])): ?>
                                  <p class="text-muted">Coba gunakan kata kunci yang berbeda</p>
                                  <a href="index.php?controller=PenerimaZakat&action=index" class="btn btn-sm btn-outline-primary">
                                    <i class="mdi mdi-refresh me-1"></i>Reset Pencarian
                                  </a>
                                <?php else: ?>
                                  <p class="text-muted">Mulai dengan menambahkan data penerima zakat</p>
                                  <a href="index.php?controller=PenerimaZakat&action=tambah" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-plus me-1"></i>Tambah Data Pertama
                                  </a>
                                <?php endif; ?>
                              </div>
                            </td>
                          </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>

                  <?php if ($data['total_pages'] > 1): ?>
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
                      <div class="mb-3 mb-md-0">
                        <span class="text-muted">
                          Halaman <?= $data['current_page'] ?> dari <?= $data['total_pages'] ?> 
                          (<?= $data['total_records'] ?> total data)
                        </span>
                      </div>
                      
                      <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0">
                          <?php if ($data['current_page'] > 1): ?>
                            <li class="page-item">
                              <a class="page-link" href="index.php?controller=PenerimaZakat&action=index&page=1<?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                <i class="mdi mdi-chevron-double-left"></i>
                              </a>
                            </li>
                            <li class="page-item">
                              <a class="page-link" href="index.php?controller=PenerimaZakat&action=index&page=<?= $data['current_page'] - 1 ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                <i class="mdi mdi-chevron-left"></i>
                              </a>
                            </li>
                          <?php endif; ?>

                          <?php
                          $start = max(1, $data['current_page'] - 2);
                          $end = min($data['total_pages'], $data['current_page'] + 2);
                          
                          for ($i = $start; $i <= $end; $i++): ?>
                            <li class="page-item <?= $i == $data['current_page'] ? 'active' : '' ?>">
                              <a class="page-link" href="index.php?controller=PenerimaZakat&action=index&page=<?= $i ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>"><?= $i ?></a>
                            </li>
                          <?php endfor; ?>

                          <?php if ($data['current_page'] < $data['total_pages']): ?>
                            <li class="page-item">
                              <a class="page-link" href="index.php?controller=PenerimaZakat&action=index&page=<?= $data['current_page'] + 1 ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                <i class="mdi mdi-chevron-right"></i>
                              </a>
                            </li>
                            <li class="page-item">
                              <a class="page-link" href="index.php?controller=PenerimaZakat&action=index&page=<?= $data['total_pages'] ?><?= !empty($data['search']) ? '&search=' . urlencode($data['search']) : '' ?>">
                                <i class="mdi mdi-chevron-double-right"></i>
                              </a>
                            </li>
                          <?php endif; ?>
                        </ul>
                      </nav>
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
    
    .text-truncate {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
  </style>

  <?php include 'template/script.php'; ?>
</body>
</html>