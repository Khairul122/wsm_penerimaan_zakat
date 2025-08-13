<?php

class NilaiKriteriaModel {
    private $db;

    public function __construct() {
        $this->db = require BASE_PATH . '/koneksi.php';
    }

    public function getAllWithPagination($limit, $offset, $search = '') {
        $whereClause = '';
        $params = [];
        $types = '';

        if (!empty($search)) {
            $whereClause = "WHERE k.nama_kriteria LIKE ? OR nk.nilai_kategorial LIKE ? OR k.kode LIKE ? OR nk.nilai_numerik LIKE ?";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam, $searchParam];
            $types = 'ssss';
        }

        $query = "SELECT nk.*, k.kode, k.nama_kriteria, k.tipe 
                  FROM nilai_kriteria nk 
                  JOIN kriteria k ON nk.kriteria_id = k.kriteria_id 
                  $whereClause 
                  ORDER BY k.kode ASC, nk.nilai_numerik DESC 
                  LIMIT ? OFFSET ?";
        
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
            $whereClause = "WHERE k.nama_kriteria LIKE ? OR nk.nilai_kategorial LIKE ? OR k.kode LIKE ? OR nk.nilai_numerik LIKE ?";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam, $searchParam];
            $types = 'ssss';
        }

        $query = "SELECT COUNT(*) as total 
                  FROM nilai_kriteria nk 
                  JOIN kriteria k ON nk.kriteria_id = k.kriteria_id 
                  $whereClause";
        
        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'];
    }

    public function getAll() {
        $query = "SELECT nk.*, k.kode, k.nama_kriteria, k.tipe 
                  FROM nilai_kriteria nk 
                  JOIN kriteria k ON nk.kriteria_id = k.kriteria_id 
                  ORDER BY k.kode ASC, nk.nilai_numerik DESC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT nk.*, k.kode, k.nama_kriteria, k.tipe 
                                   FROM nilai_kriteria nk 
                                   JOIN kriteria k ON nk.kriteria_id = k.kriteria_id 
                                   WHERE nk.id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO nilai_kriteria (kriteria_id, nilai_kategorial, nilai_numerik) VALUES (?, ?, ?)");
        $stmt->bind_param('isi', $data['kriteria_id'], $data['nilai_kategorial'], $data['nilai_numerik']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE nilai_kriteria SET kriteria_id = ?, nilai_kategorial = ?, nilai_numerik = ? WHERE id = ?");
        $stmt->bind_param('isii', $data['kriteria_id'], $data['nilai_kategorial'], $data['nilai_numerik'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM nilai_kriteria WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function getKriteriaOptions() {
        $query = "SELECT kriteria_id, kode, nama_kriteria, tipe FROM kriteria ORDER BY kode ASC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function checkDuplicate($kriteria_id, $nilai_kategorial, $exclude_id = null) {
        $query = "SELECT COUNT(*) as count FROM nilai_kriteria WHERE kriteria_id = ? AND nilai_kategorial = ?";
        $params = [$kriteria_id, $nilai_kategorial];
        $types = 'is';

        if ($exclude_id) {
            $query .= " AND id != ?";
            $params[] = $exclude_id;
            $types .= 'i';
        }

        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['count'] > 0;
    }

    public function getByKriteria($kriteria_id) {
        $stmt = $this->db->prepare("SELECT * FROM nilai_kriteria WHERE kriteria_id = ? ORDER BY nilai_numerik DESC");
        $stmt->bind_param('i', $kriteria_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getStatistik() {
        $query = "SELECT 
                    COUNT(*) as total_mapping,
                    COUNT(DISTINCT kriteria_id) as total_kriteria_mapped,
                    AVG(nilai_numerik) as rata_rata_nilai,
                    MAX(nilai_numerik) as nilai_tertinggi,
                    MIN(nilai_numerik) as nilai_terendah
                  FROM nilai_kriteria";
        
        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }
}