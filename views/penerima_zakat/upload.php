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

              <div class="mb-4">
                <h4 class="text-primary">Upload Data Excel Penerima Zakat</h4>
              </div>

              <div class="card">
                <div class="card-body">
                  <form action="index.php?controller=PenerimaZakat&action=upload" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                      <label for="excel_file" class="form-label">Pilih File Excel</label>
                      <input type="file" name="excel_file" id="excel_file" class="form-control" required accept=".xlsx,.xls">
                      <div class="form-text">Format file yang didukung: .xlsx, .xls</div>
                    </div>

                    <div class="mb-4">
                      <h6>Format Excel yang Diperlukan:</h6>
                      <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                          <thead class="table-light">
                            <tr>
                              <th>Kolom A</th>
                              <th>Kolom B</th>
                              <th>Kolom C</th>
                              <th>Kolom D</th>
                              <th>Kolom E</th>
                              <th>Kolom F</th>
                              <th>Kolom G</th>
                              <th>Kolom H</th>
                              <th>Kolom I</th>
                              <th>Kolom J</th>
                              <th>Kolom K</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>Nama</td>
                              <td>Umur</td>
                              <td>Tanggungan</td>
                              <td>Pendapatan</td>
                              <td>Pekerjaan</td>
                              <td>Status Rumah</td>
                              <td>Kondisi Rumah</td>
                              <td>Pendidikan</td>
                              <td>Kesehatan</td>
                              <td>Kendaraan</td>
                              <td>No KK</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                      <small class="text-muted">
                        Pastikan data dimulai dari baris kedua (baris pertama untuk header).
                      </small>
                    </div>

                    <button type="submit" class="btn btn-primary">Upload Data</button>
                    <a href="index.php?controller=PenerimaZakat&action=index" class="btn btn-secondary">Batal</a>
                  </form>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include 'template/script.php'; ?>
</body>
</html>