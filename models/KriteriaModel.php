<?php

class KriteriaModel {
    private $db;

    public function __construct() {
        $this->db = require BASE_PATH . '/koneksi.php';
    }

    public function getAll() {
        $query = "SELECT * FROM kriteria ORDER BY kode ASC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllWithPagination($limit, $offset, $search = '') {
        $whereClause = '';
        $params = [];
        $types = '';

        if (!empty($search)) {
            $whereClause = "WHERE kode LIKE ? OR nama_kriteria LIKE ? OR bobot LIKE ? OR tipe LIKE ?";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam, $searchParam];
            $types = 'ssss';
        }

        $query = "SELECT * FROM kriteria $whereClause ORDER BY kode ASC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';

        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotalRecords($search = '') {
        $whereClause = '';
        $params = [];
        $types = '';

        if (!empty($search)) {
            $whereClause = "WHERE kode LIKE ? OR nama_kriteria LIKE ? OR bobot LIKE ? OR tipe LIKE ?";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam, $searchParam];
            $types = 'ssss';
        }

        $query = "SELECT COUNT(*) as total FROM kriteria $whereClause";
        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'];
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM kriteria WHERE kriteria_id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO kriteria (kode, nama_kriteria, bobot, tipe) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssds', $data['kode'], $data['nama_kriteria'], $data['bobot'], $data['tipe']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE kriteria SET kode = ?, nama_kriteria = ?, bobot = ?, tipe = ? WHERE kriteria_id = ?");
        $stmt->bind_param('ssdsi', $data['kode'], $data['nama_kriteria'], $data['bobot'], $data['tipe'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM kriteria WHERE kriteria_id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}