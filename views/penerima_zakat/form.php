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
                <h4 class="text-primary"><?= isset($data['penerima_zakat']) ? 'Edit' : 'Tambah' ?> Data Penerima Zakat</h4>
              </div>

              <form action="index.php?controller=PenerimaZakat&action=<?= isset($data['penerima_zakat']) ? 'update' : 'simpan' ?>" method="POST">
                <?php if (isset($data['penerima_zakat'])): ?>
                  <input type="hidden" name="id" value="<?= $data['penerima_zakat']['id'] ?>">
                <?php endif; ?>

                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="nama" class="form-label">Nama</label>
                      <input type="text" name="nama" id="nama" class="form-control" required
                             value="<?= isset($data['penerima_zakat']) ? htmlspecialchars($data['penerima_zakat']['nama']) : '' ?>">
                    </div>

                    <div class="mb-3">
                      <label for="kecamatan" class="form-label">Kecamatan</label>
                      <input type="text" name="kecamatan" id="kecamatan" class="form-control" required
                             value="<?= isset($data['penerima_zakat']) ? htmlspecialchars($data['penerima_zakat']['kecamatan']) : '' ?>">
                    </div>
                    
                    <div class="mb-3">
                      <label for="umur" class="form-label">Umur</label>
                      <input type="number" name="umur" id="umur" class="form-control" required min="1"
                             value="<?= isset($data['penerima_zakat']) ? $data['penerima_zakat']['umur'] : '' ?>">
                    </div>

                    <div class="mb-3">
                      <label for="tanggungan" class="form-label">Jumlah Tanggungan</label>
                      <select name="tanggungan" id="tanggungan" class="form-control" required>
                        <option value="">Pilih Tanggungan</option>
                        <option value="1-2 orang" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['tanggungan'] == '1-2 orang' ? 'selected' : '' ?>>1-2 orang</option>
                        <option value="3-4 orang" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['tanggungan'] == '3-4 orang' ? 'selected' : '' ?>>3-4 orang</option>
                        <option value="5-6 orang" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['tanggungan'] == '5-6 orang' ? 'selected' : '' ?>>5-6 orang</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="pendapatan" class="form-label">Pendapatan</label>
                      <select name="pendapatan" id="pendapatan" class="form-control" required>
                        <option value="">Pilih Pendapatan</option>
                        <option value="Kurang dari Rp1.000.000" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendapatan'] == 'Kurang dari Rp1.000.000' ? 'selected' : '' ?>>Kurang dari Rp1.000.000</option>
                        <option value="Rp1.000.000 – Rp1.999.999" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendapatan'] == 'Rp1.000.000 – Rp1.999.999' ? 'selected' : '' ?>>Rp1.000.000 – Rp1.999.999</option>
                        <option value="Rp1.000.000 – Rp2.000.000" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendapatan'] == 'Rp1.000.000 – Rp2.000.000' ? 'selected' : '' ?>>Rp1.000.000 – Rp2.000.000</option>
                        <option value="Rp2.000.000 – Rp3.000.000" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendapatan'] == 'Rp2.000.000 – Rp3.000.000' ? 'selected' : '' ?>>Rp2.000.000 – Rp3.000.000</option>
                        <option value="Di atas Rp3.000.000" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendapatan'] == 'Di atas Rp3.000.000' ? 'selected' : '' ?>>Di atas Rp3.000.000</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="status_pekerjaan" class="form-label">Status Pekerjaan</label>
                      <select name="status_pekerjaan" id="status_pekerjaan" class="form-control" required>
                        <option value="">Pilih Pekerjaan</option>
                        <option value="Nelayan" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Nelayan' ? 'selected' : '' ?>>Nelayan</option>
                        <option value="Ibu Rumah Tangga" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Ibu Rumah Tangga' ? 'selected' : '' ?>>Ibu Rumah Tangga</option>
                        <option value="Wiraswasta" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Wiraswasta' ? 'selected' : '' ?>>Wiraswasta</option>
                        <option value="Buruh Harian / Serabutan" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Buruh Harian / Serabutan' ? 'selected' : '' ?>>Buruh Harian / Serabutan</option>
                        <option value="Petani" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Petani' ? 'selected' : '' ?>>Petani</option>
                        <option value="Sopir" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Sopir' ? 'selected' : '' ?>>Sopir</option>
                        <option value="Pedagang" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Pedagang' ? 'selected' : '' ?>>Pedagang</option>
                        <option value="Transportasi" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Transportasi' ? 'selected' : '' ?>>Transportasi</option>
                        <option value="Tukang Kayu" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Tukang Kayu' ? 'selected' : '' ?>>Tukang Kayu</option>
                        <option value="Karyawan Swasta" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Karyawan Swasta' ? 'selected' : '' ?>>Karyawan Swasta</option>
                        <option value="Tidak Bekerja" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_pekerjaan'] == 'Tidak Bekerja' ? 'selected' : '' ?>>Tidak Bekerja</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="status_kepemilikan_rumah" class="form-label">Status Kepemilikan Rumah</label>
                      <select name="status_kepemilikan_rumah" id="status_kepemilikan_rumah" class="form-control" required>
                        <option value="">Pilih Status Rumah</option>
                        <option value="Milik Sendiri" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_kepemilikan_rumah'] == 'Milik Sendiri' ? 'selected' : '' ?>>Milik Sendiri</option>
                        <option value="Mengontrak / menyewa" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_kepemilikan_rumah'] == 'Mengontrak / menyewa' ? 'selected' : '' ?>>Mengontrak / menyewa</option>
                        <option value="Menumpang" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_kepemilikan_rumah'] == 'Menumpang' ? 'selected' : '' ?>>Menumpang</option>
                        <option value="Warisan" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['status_kepemilikan_rumah'] == 'Warisan' ? 'selected' : '' ?>>Warisan</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                      <label for="kondisi_rumah" class="form-label">Kondisi Rumah</label>
                      <select name="kondisi_rumah" id="kondisi_rumah" class="form-control" required>
                        <option value="">Pilih Kondisi</option>
                        <option value="Layak" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kondisi_rumah'] == 'Layak' ? 'selected' : '' ?>>Layak</option>
                        <option value="Tidak Layak" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kondisi_rumah'] == 'Tidak Layak' ? 'selected' : '' ?>>Tidak Layak</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="pendidikan" class="form-label">Pendidikan</label>
                      <select name="pendidikan" id="pendidikan" class="form-control" required>
                        <option value="">Pilih Pendidikan</option>
                        <option value="SD / Sederajat" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendidikan'] == 'SD / Sederajat' ? 'selected' : '' ?>>SD / Sederajat</option>
                        <option value="SMP / Sederajat" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendidikan'] == 'SMP / Sederajat' ? 'selected' : '' ?>>SMP / Sederajat</option>
                        <option value="SMA / Sederajat" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendidikan'] == 'SMA / Sederajat' ? 'selected' : '' ?>>SMA / Sederajat</option>
                        <option value="Diploma" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['pendidikan'] == 'Diploma' ? 'selected' : '' ?>>Diploma</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="kesehatan" class="form-label">Kesehatan</label>
                      <select name="kesehatan" id="kesehatan" class="form-control" required>
                        <option value="">Pilih Kondisi Kesehatan</option>
                        <option value="Sehat tanpa penyakit kronis" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kesehatan'] == 'Sehat tanpa penyakit kronis' ? 'selected' : '' ?>>Sehat tanpa penyakit kronis</option>
                        <option value="Ada anggota sakit ringan" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kesehatan'] == 'Ada anggota sakit ringan' ? 'selected' : '' ?>>Ada anggota sakit ringan</option>
                        <option value="Ada anggota dengan penyakit menahun" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kesehatan'] == 'Ada anggota dengan penyakit menahun' ? 'selected' : '' ?>>Ada anggota dengan penyakit menahun</option>
                        <option value="Ada anggota disabilitas / penyakit berat" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kesehatan'] == 'Ada anggota disabilitas / penyakit berat' ? 'selected' : '' ?>>Ada anggota disabilitas / penyakit berat</option>
                        <option value="Sehat" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kesehatan'] == 'Sehat' ? 'selected' : '' ?>>Sehat</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="kendaraan" class="form-label">Kendaraan</label>
                      <select name="kendaraan" id="kendaraan" class="form-control" required>
                        <option value="">Pilih Kendaraan</option>
                        <option value="Tidak ada" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kendaraan'] == 'Tidak ada' ? 'selected' : '' ?>>Tidak ada</option>
                        <option value="Sepeda motor 1 unit" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kendaraan'] == 'Sepeda motor 1 unit' ? 'selected' : '' ?>>Sepeda motor 1 unit</option>
                        <option value="Sepeda motor lebih dari 1 unit" <?= isset($data['penerima_zakat']) && $data['penerima_zakat']['kendaraan'] == 'Sepeda motor lebih dari 1 unit' ? 'selected' : '' ?>>Sepeda motor lebih dari 1 unit</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="no_kk" class="form-label">No Kartu Keluarga</label>
                      <input type="text" name="no_kk" id="no_kk" class="form-control" required
                             value="<?= isset($data['penerima_zakat']) ? htmlspecialchars($data['penerima_zakat']['no_kk']) : '' ?>">
                    </div>
                  </div>
                </div>

                <button type="submit" class="btn btn-primary"><?= isset($data['penerima_zakat']) ? 'Update' : 'Simpan' ?></button>
                <a href="index.php?controller=PenerimaZakat&action=index" class="btn btn-secondary">Batal</a>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include 'template/script.php'; ?>
</body>
</html>