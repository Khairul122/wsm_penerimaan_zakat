<?php
require_once MODEL_PATH . 'KriteriaModel.php';

class KriteriaController {
    private $model;

    public function __construct() {
        $this->model = new KriteriaModel();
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
            'kriteria' => $result,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'search' => $search,
            'total_records' => $totalRecords
        ];

        require_once VIEW_PATH . 'kriteria/index.php';
    }

    public function tambah() {
        require_once VIEW_PATH . 'kriteria/form.php';
    }

    public function simpan() {
        $data = [
            'kode' => $_POST['kode'],
            'nama_kriteria' => $_POST['nama_kriteria'],
            'bobot' => $_POST['bobot'],
            'tipe' => $_POST['tipe']
        ];
        $this->model->insert($data);
        header('Location: index.php?controller=Kriteria&action=index');
    }

    public function edit() {
        $id = $_GET['id'];
        $data['kriteria'] = $this->model->getById($id);
        require_once VIEW_PATH . 'kriteria/form.php';
    }

    public function update() {
        $id = $_POST['kriteria_id'];
        $data = [
            'kode' => $_POST['kode'],
            'nama_kriteria' => $_POST['nama_kriteria'],
            'bobot' => $_POST['bobot'],
            'tipe' => $_POST['tipe']
        ];
        $this->model->update($id, $data);
        header('Location: index.php?controller=Kriteria&action=index');
    }

    public function hapus() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header('Location: index.php?controller=Kriteria&action=index');
    }
}