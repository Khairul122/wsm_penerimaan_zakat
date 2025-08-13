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
            'no_kk' => $_POST['no_kk']
        ];
        $this->model->insert($data);
        header('Location: index.php?controller=PenerimaZakat&action=index');
    }

    public function edit() {
        $id = $_GET['id'];
        $data['penerima_zakat'] = $this->model->getById($id);
        require_once VIEW_PATH . 'penerima_zakat/form.php';
    }

    public function update() {
        $id = $_POST['id'];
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
            'no_kk' => $_POST['no_kk']
        ];
        $this->model->update($id, $data);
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

    private function processExcelFile($filePath) {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            
            if (!empty($row[0])) {
                $data = [
                    'nama' => $row[0],
                    'umur' => $row[1],
                    'tanggungan' => $row[2],
                    'pendapatan' => $row[3],
                    'status_pekerjaan' => $row[4],
                    'status_kepemilikan_rumah' => $row[5],
                    'kondisi_rumah' => $row[6],
                    'pendidikan' => $row[7],
                    'kesehatan' => $row[8],
                    'kendaraan' => $row[9],
                    'no_kk' => $row[10]
                ];
                $this->model->insert($data);
            }
        }
    }
}