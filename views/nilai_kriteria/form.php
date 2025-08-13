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
                  <h4 class="mb-0">
                    <i class="mdi mdi-table-edit me-2"></i>
                    <?= isset($data['nilai_kriteria']) ? 'Edit' : 'Tambah' ?> Mapping Nilai Kriteria
                  </h4>
                </div>

                <div class="card-body">
                  <form action="index.php?controller=NilaiKriteria&action=<?= isset($data['nilai_kriteria']) ? 'update' : 'simpan' ?>" method="POST">
                    <?php if (isset($data['nilai_kriteria'])): ?>
                      <input type="hidden" name="id" value="<?= $data['nilai_kriteria']['id'] ?>">
                    <?php endif; ?>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="kriteria_id" class="form-label">
                            <i class="mdi mdi-clipboard-list me-1"></i>Pilih Kriteria
                          </label>
                          <select name="kriteria_id" id="kriteria_id" class="form-control" required onchange="updateKriteriaInfo()">
                            <option value="">-- Pilih Kriteria --</option>
                            <?php foreach ($data['kriteria_options'] as $kriteria): ?>
                              <option value="<?= $kriteria['kriteria_id'] ?>" 
                                      data-kode="<?= htmlspecialchars($kriteria['kode']) ?>"
                                      data-nama="<?= htmlspecialchars($kriteria['nama_kriteria']) ?>"
                                      data-tipe="<?= $kriteria['tipe'] ?>"
                                      <?= isset($data['nilai_kriteria']) && $data['nilai_kriteria']['kriteria_id'] == $kriteria['kriteria_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kriteria['kode']) ?> - <?= htmlspecialchars($kriteria['nama_kriteria']) ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                          <div class="form-text">Pilih kriteria yang akan dibuat mapping nilai</div>
                        </div>

                        <div class="mb-3">
                          <label for="nilai_numerik" class="form-label">
                            <i class="mdi mdi-numeric me-1"></i>Nilai Numerik
                          </label>
                          <div class="input-group">
                            <select name="nilai_numerik" id="nilai_numerik" class="form-control" required>
                              <option value="">-- Pilih Nilai --</option>
                              <option value="1" <?= isset($data['nilai_kriteria']) && $data['nilai_kriteria']['nilai_numerik'] == 1 ? 'selected' : '' ?>>1 - Sangat Rendah</option>
                              <option value="2" <?= isset($data['nilai_kriteria']) && $data['nilai_kriteria']['nilai_numerik'] == 2 ? 'selected' : '' ?>>2 - Rendah</option>
                              <option value="3" <?= isset($data['nilai_kriteria']) && $data['nilai_kriteria']['nilai_numerik'] == 3 ? 'selected' : '' ?>>3 - Sedang</option>
                              <option value="4" <?= isset($data['nilai_kriteria']) && $data['nilai_kriteria']['nilai_numerik'] == 4 ? 'selected' : '' ?>>4 - Tinggi</option>
                              <option value="5" <?= isset($data['nilai_kriteria']) && $data['nilai_kriteria']['nilai_numerik'] == 5 ? 'selected' : '' ?>>5 - Sangat Tinggi</option>
                            </select>
                            <span class="input-group-text">
                              <i class="mdi mdi-star"></i>
                            </span>
                          </div>
                          <div class="form-text">Skala 1-5 untuk konversi nilai kategorikal</div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="nilai_kategorial" class="form-label">
                            <i class="mdi mdi-format-text me-1"></i>Nilai Kategorikal
                          </label>
                          <textarea name="nilai_kategorial" id="nilai_kategorial" class="form-control" rows="3" required placeholder="Masukkan nilai kategorikal yang akan dikonversi"><?= isset($data['nilai_kriteria']) ? htmlspecialchars($data['nilai_kriteria']['nilai_kategorial']) : '' ?></textarea>
                          <div class="form-text">Contoh: "Kurang dari Rp1.000.000", "1-2 orang", "Sehat tanpa penyakit kronis"</div>
                        </div>

                        <div id="kriteria-info" class="alert alert-light" style="display: none;">
                          <h6 class="mb-2">
                            <i class="mdi mdi-information me-1"></i>Informasi Kriteria
                          </h6>
                          <div class="row">
                            <div class="col-6">
                              <small class="text-muted">Kode:</small>
                              <div id="info-kode" class="fw-bold">-</div>
                            </div>
                            <div class="col-6">
                              <small class="text-muted">Tipe:</small>
                              <div id="info-tipe" class="fw-bold">-</div>
                            </div>
                          </div>
                          <div class="mt-2">
                            <small class="text-muted">Nama:</small>
                            <div id="info-nama" class="fw-bold">-</div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-start">
                      <i class="mdi mdi-lightbulb mdi-24px me-2 mt-1"></i>
                      <div>
                        <strong>Panduan Mapping Nilai:</strong>
                        <ul class="mb-0 mt-2">
                          <li><strong>Benefit (Semakin tinggi semakin baik):</strong>
                            <ul>
                              <li>Nilai 5: Kondisi paling membutuhkan bantuan</li>
                              <li>Nilai 1: Kondisi paling tidak membutuhkan bantuan</li>
                            </ul>
                          </li>
                          <li><strong>Cost (Semakin rendah semakin baik):</strong>
                            <ul>
                              <li>Nilai 5: Kondisi paling buruk (paling membutuhkan)</li>
                              <li>Nilai 1: Kondisi paling baik (paling tidak membutuhkan)</li>
                            </ul>
                          </li>
                        </ul>
                      </div>
                    </div>

                    <div class="alert alert-warning d-flex align-items-start">
                      <i class="mdi mdi-alert mdi-24px me-2 mt-1"></i>
                      <div>
                        <strong>Contoh Mapping:</strong>
                        <ul class="mb-0 mt-2">
                          <li><strong>Pendapatan (Cost):</strong> "Kurang dari Rp1.000.000" = 5, "Di atas Rp3.000.000" = 1</li>
                          <li><strong>Tanggungan (Benefit):</strong> "5-6 orang" = 5, "1-2 orang" = 2</li>
                          <li><strong>Kesehatan (Benefit):</strong> "Ada anggota disabilitas" = 5, "Sehat" = 1</li>
                        </ul>
                      </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                      <a href="index.php?controller=NilaiKriteria&action=index" class="btn btn-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Batal
                      </a>
                      <button type="submit" class="btn btn-primary">
                        <i class="mdi mdi-content-save me-1"></i>
                        <?= isset($data['nilai_kriteria']) ? 'Update' : 'Simpan' ?>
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
    
    .alert-light {
      background-color: #f8f9fa;
      border: 1px solid #dee2e6;
    }
    
    @media (max-width: 768px) {
      .col-lg-8 {
        margin: 0;
        padding: 15px;
      }
    }
    
    textarea {
      resize: vertical;
      min-height: 80px;
    }
  </style>

  <script>
    function updateKriteriaInfo() {
      const select = document.getElementById('kriteria_id');
      const infoDiv = document.getElementById('kriteria-info');
      const infoKode = document.getElementById('info-kode');
      const infoNama = document.getElementById('info-nama');
      const infoTipe = document.getElementById('info-tipe');
      
      if (select.value) {
        const option = select.options[select.selectedIndex];
        const kode = option.getAttribute('data-kode');
        const nama = option.getAttribute('data-nama');
        const tipe = option.getAttribute('data-tipe');
        
        infoKode.textContent = kode;
        infoNama.textContent = nama;
        infoTipe.innerHTML = tipe === 'benefit' 
          ? '<span class="badge bg-success"><i class="mdi mdi-trending-up me-1"></i>Benefit</span>'
          : '<span class="badge bg-danger"><i class="mdi mdi-trending-down me-1"></i>Cost</span>';
        
        infoDiv.style.display = 'block';
      } else {
        infoDiv.style.display = 'none';
      }
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
      updateKriteriaInfo();
    });
  </script>

  <?php include 'template/script.php'; ?>
</body>
</html>