<?php
require_once MODEL_PATH . 'PenerimaZakatModel.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

class PenerimaZakatController {
    private $model;

    public function __construct() {
        $this->model = new PenerimaZakatModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $result = $this->model->getAllWithPagination($limit, $offset, $search);
        $totalRecords = $this->model->getTotalRecords($search);
        $totalPages = ceil($totalRecords / $limit);

        $data = [
            'penerima_zakat' => $result,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'search' => $search,
            'total_records' => $totalRecords
        ];

        require_once VIEW_PATH . 'penerima_zakat/index.php';
    }

    public function tambah() {
        require_once VIEW_PATH . 'penerima_zakat/form.php';
    }

    public function simpan() {
        if ($this->model->checkDuplicateName($_POST['nama'])) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Nama "' . htmlspecialchars($_POST['nama']) . '" sudah ada dalam database. Silakan gunakan nama yang berbeda.'
            ];
            header('Location: index.php?controller=PenerimaZakat&action=tambah');
            return;
        }

        $data = [
            'nama' => $_POST['nama'],
            'umur' => $_POST['umur'],
            'tanggungan' => $_POST['tanggungan'],
            'pendapatan' => $_POST['pendapatan'],
            'status_pekerjaan' => $_POST['status_pekerjaan'],
            'status_kepemilikan_rumah' => $_POST['status_kepemilikan_rumah'],
            'kondisi_rumah' => $_POST['kondisi_rumah'],
            'pendidikan' => $_POST['pendidikan'],
            'kesehatan' => $_POST['kesehatan'],
            'kendaraan' => $_POST['kendaraan'],
            'no_kk' => $_POST['no_kk'],
            'kecamatan' => $_POST['kecamatan']
        ];
        
        if ($this->model->insert($data)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Data penerima zakat berhasil ditambahkan.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Gagal menambahkan data penerima zakat.'
            ];
        }
        header('Location: index.php?controller=PenerimaZakat&action=index');
    }

    public function edit() {
        $id = $_GET['id'];
        $data['penerima_zakat'] = $this->model->getById($id);
        require_once VIEW_PATH . 'penerima_zakat/form.php';
    }

    public function update() {
        $id = $_POST['id'];
        
        if ($this->model->checkDuplicateName($_POST['nama'], $id)) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Nama "' . htmlspecialchars($_POST['nama']) . '" sudah ada dalam database. Silakan gunakan nama yang berbeda.'
            ];
            header('Location: index.php?controller=PenerimaZakat&action=edit&id=' . $id);
            return;
        }

        $data = [
            'nama' => $_POST['nama'],
            'umur' => $_POST['umur'],
            'tanggungan' => $_POST['tanggungan'],
            'pendapatan' => $_POST['pendapatan'],
            'status_pekerjaan' => $_POST['status_pekerjaan'],
            'status_kepemilikan_rumah' => $_POST['status_kepemilikan_rumah'],
            'kondisi_rumah' => $_POST['kondisi_rumah'],
            'pendidikan' => $_POST['pendidikan'],
            'kesehatan' => $_POST['kesehatan'],
            'kendaraan' => $_POST['kendaraan'],
            'no_kk' => $_POST['no_kk'],
            'kecamatan' => $_POST['kecamatan']
        ];
        
        if ($this->model->update($id, $data)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Data penerima zakat berhasil diperbarui.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Gagal memperbarui data penerima zakat.'
            ];
        }
        header('Location: index.php?controller=PenerimaZakat&action=index');
    }

    public function hapus() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header('Location: index.php?controller=PenerimaZakat&action=index');
    }

    public function upload() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excel_file'])) {
            $file = $_FILES['excel_file'];
            
            if ($file['error'] === UPLOAD_ERR_OK) {
                $targetDir = 'uploads/';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                
                $targetFile = $targetDir . basename($file['name']);
                
                if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                    $this->processExcelFile($targetFile);
                    unlink($targetFile);
                    header('Location: index.php?controller=PenerimaZakat&action=index');
                }
            }
        }
        
        require_once VIEW_PATH . 'penerima_zakat/upload.php';
    }

    public function resetAll() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_reset'])) {
            if ($this->model->resetAllData()) {
                $_SESSION['alert'] = [
                    'type' => 'success',
                    'message' => 'Semua data penerima zakat berhasil dihapus.'
                ];
            } else {
                $_SESSION['alert'] = [
                    'type' => 'error',
                    'message' => 'Gagal menghapus data penerima zakat.'
                ];
            }
        }
        header('Location: index.php?controller=PenerimaZakat&action=index');
    }

    private function processExcelFile($filePath) {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        
        $successCount = 0;
        $duplicateCount = 0;
        $errorCount = 0;
        $duplicateNames = [];
        
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            
            if (count($row) < 12 || empty(trim($row[0]))) {
                $errorCount++;
                continue;
            }
            
            $nama = trim($row[0]);
            if ($this->model->checkDuplicateName($nama)) {
                $duplicateCount++;
                $duplicateNames[] = $nama;
                continue;
            }
            
            $data = [
                'nama' => $nama,
                'umur' => trim($row[1]),
                'tanggungan' => trim($row[2]),
                'pendapatan' => trim($row[3]),
                'status_pekerjaan' => trim($row[4]),
                'status_kepemilikan_rumah' => trim($row[5]),
                'kondisi_rumah' => trim($row[6]),
                'pendidikan' => trim($row[7]),
                'kesehatan' => trim($row[8]),
                'kendaraan' => trim($row[9]),
                'no_kk' => trim($row[10]),
                'kecamatan' => trim($row[11])
            ];
            
            if ($this->model->insert($data)) {
                $successCount++;
            } else {
                $errorCount++;
            }
        }
        
        $message = "Import selesai: {$successCount} data berhasil ditambahkan";
        if ($duplicateCount > 0) {
            $message .= ", {$duplicateCount} data duplikat dilewati";
        }
        if ($errorCount > 0) {
            $message .= ", {$errorCount} data error";
        }
        
        $_SESSION['alert'] = [
            'type' => $successCount > 0 ? 'success' : 'warning',
            'message' => $message
        ];
        
        if (!empty($duplicateNames)) {
            $_SESSION['duplicate_names'] = $duplicateNames;
        }
    }
}