<?php include('template/header.php'); ?>

<body class="with-welcome-text">
  <div class="container-scroller">
    <?php include 'template/navbar.php'; ?>
    <div class="container-fluid page-body-wrapper">
      <?php include 'template/setting_panel.php'; ?>
      <?php include 'template/sidebar.php'; ?>
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

              <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                  <h4 class="mb-0">
                    <i class="mdi mdi-clipboard-edit me-2"></i>
                    <?= isset($data['kriteria']) ? 'Edit' : 'Tambah' ?> Kriteria
                  </h4>
                </div>

                <div class="card-body">
                  <form action="index.php?controller=Kriteria&action=<?= isset($data['kriteria']) ? 'update' : 'simpan' ?>" method="POST">
                    <?php if (isset($data['kriteria'])): ?>
                      <input type="hidden" name="kriteria_id" value="<?= $data['kriteria']['kriteria_id'] ?>">
                    <?php endif; ?>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="kode" class="form-label">
                            <i class="mdi mdi-barcode me-1"></i>Kode Kriteria
                          </label>
                          <input type="text" name="kode" id="kode" class="form-control" required maxlength="5" placeholder="Contoh: C1"
                                 value="<?= isset($data['kriteria']) ? htmlspecialchars($data['kriteria']['kode']) : '' ?>">
                          <div class="form-text">Masukkan kode unik untuk kriteria (maksimal 5 karakter)</div>
                        </div>

                        <div class="mb-3">
                          <label for="bobot" class="form-label">
                            <i class="mdi mdi-weight me-1"></i>Bobot
                          </label>
                          <div class="input-group">
                            <input type="number" step="0.01" min="0" max="1" name="bobot" id="bobot" class="form-control" required placeholder="0.00"
                                   value="<?= isset($data['kriteria']) ? $data['kriteria']['bobot'] : '' ?>">
                            <span class="input-group-text">%</span>
                          </div>
                          <div class="form-text">Nilai bobot antara 0.01 - 1.00 (contoh: 0.25 = 25%)</div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="nama_kriteria" class="form-label">
                            <i class="mdi mdi-format-title me-1"></i>Nama Kriteria
                          </label>
                          <input type="text" name="nama_kriteria" id="nama_kriteria" class="form-control" required placeholder="Masukkan nama kriteria"
                                 value="<?= isset($data['kriteria']) ? htmlspecialchars($data['kriteria']['nama_kriteria']) : '' ?>">
                          <div class="form-text">Nama lengkap kriteria penilaian</div>
                        </div>

                        <div class="mb-3">
                          <label for="tipe" class="form-label">
                            <i class="mdi mdi-chart-line me-1"></i>Tipe Kriteria
                          </label>
                          <select name="tipe" id="tipe" class="form-control" required>
                            <option value="">Pilih Tipe Kriteria</option>
                            <option value="benefit" <?= isset($data['kriteria']) && $data['kriteria']['tipe'] == 'benefit' ? 'selected' : '' ?>>
                              <i class="mdi mdi-trending-up"></i> Benefit (Semakin tinggi semakin baik)
                            </option>
                            <option value="cost" <?= isset($data['kriteria']) && $data['kriteria']['tipe'] == 'cost' ? 'selected' : '' ?>>
                              <i class="mdi mdi-trending-down"></i> Cost (Semakin rendah semakin baik)
                            </option>
                          </select>
                          <div class="form-text">
                            <strong>Benefit:</strong> Nilai tinggi = prioritas tinggi (contoh: jumlah tanggungan)<br>
                            <strong>Cost:</strong> Nilai rendah = prioritas tinggi (contoh: pendapatan)
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-start">
                      <i class="mdi mdi-information mdi-24px me-2 mt-1"></i>
                      <div>
                        <strong>Panduan Tipe Kriteria:</strong>
                        <ul class="mb-0 mt-2">
                          <li><strong>Benefit:</strong> Digunakan untuk kriteria dimana nilai yang lebih tinggi menunjukkan kebutuhan yang lebih besar (contoh: jumlah tanggungan, tingkat kesehatan yang buruk)</li>
                          <li><strong>Cost:</strong> Digunakan untuk kriteria dimana nilai yang lebih rendah menunjukkan kebutuhan yang lebih besar (contoh: pendapatan, kondisi rumah yang baik)</li>
                        </ul>
                      </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                      <a href="index.php?controller=Kriteria&action=index" class="btn btn-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Batal
                      </a>
                      <button type="submit" class="btn btn-primary">
                        <i class="mdi mdi-content-save me-1"></i>
                        <?= isset($data['kriteria']) ? 'Update' : 'Simpan' ?>
                      </button>
                    </div>
                  </form>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <style>
    .card {
      border: none;
      border-radius: 12px;
    }
    
    .card-header {
      border-radius: 12px 12px 0 0 !important;
      border-bottom: none;
    }
    
    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
    
    .alert {
      border: none;
      border-radius: 8px;
    }
    
    @media (max-width: 768px) {
      .col-lg-8 {
        margin: 0;
        padding: 15px;
      }
    }
  </style>

  <?php include 'template/script.php'; ?>
</body>
</html>