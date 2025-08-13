<?php
require_once MODEL_PATH . 'NilaiKriteriaModel.php';

class NilaiKriteriaController {
    private $model;

    public function __construct() {
        $this->model = new NilaiKriteriaModel();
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
            'nilai_kriteria' => $result,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'search' => $search,
            'total_records' => $totalRecords,
            'statistik' => $statistik
        ];

        require_once VIEW_PATH . 'nilai_kriteria/index.php';
    }

    public function tambah() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $data['kriteria_options'] = $this->model->getKriteriaOptions();
        require_once VIEW_PATH . 'nilai_kriteria/form.php';
    }

    public function simpan() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $kriteria_id = $_POST['kriteria_id'];
        $nilai_kategorial = trim($_POST['nilai_kategorial']);
        $nilai_numerik = (int)$_POST['nilai_numerik'];

        if ($this->model->checkDuplicate($kriteria_id, $nilai_kategorial)) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Nilai kategorial "' . htmlspecialchars($nilai_kategorial) . '" sudah ada untuk kriteria ini.'
            ];
            header('Location: index.php?controller=NilaiKriteria&action=tambah');
            exit;
        }

        $data = [
            'kriteria_id' => $kriteria_id,
            'nilai_kategorial' => $nilai_kategorial,
            'nilai_numerik' => $nilai_numerik
        ];

        $success = $this->model->insert($data);

        if ($success) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Nilai kriteria berhasil ditambahkan.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Terjadi kesalahan saat menambahkan nilai kriteria.'
            ];
        }

        header('Location: index.php?controller=NilaiKriteria&action=index');
        exit;
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $id = $_GET['id'];
        $data['nilai_kriteria'] = $this->model->getById($id);
        $data['kriteria_options'] = $this->model->getKriteriaOptions();

        if (!$data['nilai_kriteria']) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Data tidak ditemukan.'
            ];
            header('Location: index.php?controller=NilaiKriteria&action=index');
            exit;
        }

        require_once VIEW_PATH . 'nilai_kriteria/form.php';
    }

    public function update() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $id = $_POST['id'];
        $kriteria_id = $_POST['kriteria_id'];
        $nilai_kategorial = trim($_POST['nilai_kategorial']);
        $nilai_numerik = (int)$_POST['nilai_numerik'];

        if ($this->model->checkDuplicate($kriteria_id, $nilai_kategorial, $id)) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Nilai kategorial "' . htmlspecialchars($nilai_kategorial) . '" sudah ada untuk kriteria ini.'
            ];
            header('Location: index.php?controller=NilaiKriteria&action=edit&id=' . $id);
            exit;
        }

        $data = [
            'kriteria_id' => $kriteria_id,
            'nilai_kategorial' => $nilai_kategorial,
            'nilai_numerik' => $nilai_numerik
        ];

        $success = $this->model->update($id, $data);

        if ($success) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Nilai kriteria berhasil diperbarui.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Terjadi kesalahan saat memperbarui nilai kriteria.'
            ];
        }

        header('Location: index.php?controller=NilaiKriteria&action=index');
        exit;
    }

    public function hapus() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $id = $_GET['id'];
        $success = $this->model->delete($id);

        if ($success) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Nilai kriteria berhasil dihapus.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Terjadi kesalahan saat menghapus nilai kriteria.'
            ];
        }

        header('Location: index.php?controller=NilaiKriteria&action=index');
        exit;
    }

    public function detail() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $kriteria_id = $_GET['kriteria_id'];
        $data['nilai_list'] = $this->model->getByKriteria($kriteria_id);
        
        if (empty($data['nilai_list'])) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Data tidak ditemukan.'
            ];
            header('Location: index.php?controller=NilaiKriteria&action=index');
            exit;
        }

        require_once VIEW_PATH . 'nilai_kriteria/detail.php';
    }
}