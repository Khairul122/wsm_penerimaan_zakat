<?php
require_once MODEL_PATH . 'WSMModel.php';

class WSMController {
    private $model;

    public function __construct() {
        $this->model = new WSMModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $limit = 15;
        $offset = ($page - 1) * $limit;

        $result = $this->model->getAllWithPagination($limit, $offset, $search);
        $totalRecords = $this->model->getTotalRecords($search);
        $totalPages = ceil($totalRecords / $limit);
        $statistik = $this->model->getStatistik();

        $data = [
            'hasil_wsm' => $result,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'search' => $search,
            'total_records' => $totalRecords,
            'statistik' => $statistik
        ];

        require_once VIEW_PATH . 'wsm/index.php';
    }

    public function hitung() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $success = $this->model->hitungWSM();

        if ($success) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Perhitungan WSM (Weighted Sum Model) dengan Min-Max Normalization berhasil dilakukan. Data ranking telah diperbarui dengan rumus lengkap.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error', 
                'message' => 'Terjadi kesalahan saat melakukan perhitungan WSM.'
            ];
        }

        header('Location: index.php?controller=WSM&action=index');
        exit;
    }

    public function detail() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $id = $_GET['id'];
        $detail = $this->model->getDetailById($id);

        if (empty($detail)) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Data tidak ditemukan.'
            ];
            header('Location: index.php?controller=WSM&action=index');
            exit;
        }

        $calculationSteps = $this->model->getWSMCalculationSteps($id);

        $data = [
            'detail' => $detail,
            'calculation_steps' => $calculationSteps
        ];

        require_once VIEW_PATH . 'wsm/detail.php';
    }

    public function reset() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $success = $this->model->resetSemua();

        if ($success) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Data WSM berhasil direset. Semua hasil perhitungan dan penilaian telah dihapus.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Terjadi kesalahan saat mereset data WSM.'
            ];
        }

        header('Location: index.php?controller=WSM&action=index');
        exit;
    }

    public function cetak() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $hasil = $this->model->getAllWithPagination(1000, 0);
        $statistik = $this->model->getStatistik();

        $data = [
            'hasil_wsm' => $hasil,
            'statistik' => $statistik,
            'tanggal' => date('d-m-Y'),
            'user' => $_SESSION['nama_lengkap']
        ];

        require_once VIEW_PATH . 'wsm/cetak.php';
    }
}