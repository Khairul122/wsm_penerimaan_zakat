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
                  <form action="index.php?controller=PenerimaZakat&action=upload" method="POST" enctype="multipart/form-data" id="uploadForm">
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
                              <th>Kolom L</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>Nama</td>
                              <td>Kecamatan</td>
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

                    <!-- Preview Data Section -->
                    <div class="mb-4" id="previewSection" style="display: none;">
                      <h6>Preview Data:</h6>
                      <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="previewTable">
                          <thead class="table-light">
                            <tr>
                              <th>No</th>
                              <th>Nama</th>
                              <th>Kecamatan</th>
                              <th>Umur</th>
                              <th>Tanggungan</th>
                              <th>Pendapatan</th>
                              <th>Pekerjaan</th>
                              <th>Status Rumah</th>
                              <th>Kondisi Rumah</th>
                              <th>Pendidikan</th>
                              <th>Kesehatan</th>
                              <th>Kendaraan</th>
                              <th>No KK</th>
                            </tr>
                          </thead>
                          <tbody id="previewBody">
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <script>
                    document.getElementById('excel_file').addEventListener('change', function(e) {
                      const file = e.target.files[0];
                      const reader = new FileReader();
                      
                      reader.onload = function(e) {
                        const data = new Uint8Array(e.target.result);
                        const workbook = XLSX.read(data, {type: 'array'});
                        
                        // Get first sheet
                        const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                        
                        // Convert to JSON, starting from second row (skip header)
                        const jsonData = XLSX.utils.sheet_to_json(firstSheet, {header: 1}).slice(1);
                        
                        // Clear previous preview
                        const previewBody = document.getElementById('previewBody');
                        previewBody.innerHTML = '';
                        
                        // Populate preview table with auto-incrementing numbers
                        let rowNumber = 1;
                        jsonData.forEach(row => {
                          if (row.length >= 12) { // Only show rows with complete data
                            const tr = document.createElement('tr');
                            
                            // Add auto-incrementing number
                            const tdNo = document.createElement('td');
                            tdNo.textContent = rowNumber++;
                            tr.appendChild(tdNo);
                            
                            // Add data cells
                            row.forEach(cell => {
                              const td = document.createElement('td');
                              td.textContent = cell || '';
                              tr.appendChild(td);
                            });
                            
                            previewBody.appendChild(tr);
                          }
                        });
                        
                        // Show preview section and enable submit button if data exists
                        const previewSection = document.getElementById('previewSection');
                        const submitBtn = document.getElementById('submitBtn');
                        
                        if (jsonData.length > 0) {
                          previewSection.style.display = 'block';
                          submitBtn.disabled = false;
                        } else {
                          previewSection.style.display = 'none';
                          submitBtn.disabled = true;
                        }
                      };
                      
                      reader.readAsArrayBuffer(file);
                    });
                    </script>

                    <button type="submit" class="btn btn-primary" id="submitBtn" disabled>Upload Data</button>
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

  <!-- Add SheetJS library -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  
  <script>
    document.getElementById('excel_file').addEventListener('change', function(e) {
      const file = e.target.files[0];
      const reader = new FileReader();
      
      reader.onload = function(e) {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, {type: 'array'});
        
        // Get first sheet
        const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
        
        // Convert to JSON, starting from second row (skip header)
        const jsonData = XLSX.utils.sheet_to_json(firstSheet, {header: 1}).slice(1);
        
        // Clear previous preview
        const previewBody = document.getElementById('previewBody');
        previewBody.innerHTML = '';
        
        // Populate preview table
        jsonData.forEach(row => {
          if (row.length >= 11) { // Only show rows with complete data
            const tr = document.createElement('tr');
            row.slice(0, 11).forEach(cell => { // Only take first 11 columns
              const td = document.createElement('td');
              td.textContent = cell || ''; // Handle empty cells
              tr.appendChild(td);
            });
            previewBody.appendChild(tr);
          }
        });
        
        // Show preview section and enable submit button if data exists
        const previewSection = document.getElementById('previewSection');
        const submitBtn = document.getElementById('submitBtn');
        
        if (jsonData.length > 0) {
          previewSection.style.display = 'block';
          submitBtn.disabled = false;
        } else {
          previewSection.style.display = 'none';
          submitBtn.disabled = true;
        }
      };
      
      reader.readAsArrayBuffer(file);
    });
  </script>
</body>
</html>