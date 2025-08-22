<?php

class PenerimaZakatModel {
    private $db;

    public function __construct() {
        $this->db = require BASE_PATH . '/koneksi.php';
    }

    public function getAllWithPagination($limit, $offset, $search = '') {
        $whereClause = '';
        $params = [];
        $types = '';

        if (!empty($search)) {
            $whereClause = "WHERE nama LIKE ? OR tanggungan LIKE ? OR pendapatan LIKE ? OR status_pekerjaan LIKE ? OR status_kepemilikan_rumah LIKE ? OR kondisi_rumah LIKE ? OR pendidikan LIKE ? OR kesehatan LIKE ? OR kendaraan LIKE ? OR no_kk LIKE ? OR kecamatan LIKE ?";
            $searchParam = "%$search%";
            $params = array_fill(0, 11, $searchParam);
            $types = str_repeat('s', 11);
        }

        $query = "SELECT * FROM penerima_zakat $whereClause ORDER BY nama ASC LIMIT ? OFFSET ?";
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
            $whereClause = "WHERE nama LIKE ? OR tanggungan LIKE ? OR pendapatan LIKE ? OR status_pekerjaan LIKE ? OR status_kepemilikan_rumah LIKE ? OR kondisi_rumah LIKE ? OR pendidikan LIKE ? OR kesehatan LIKE ? OR kendaraan LIKE ? OR no_kk LIKE ? OR kecamatan LIKE ?";
            $searchParam = "%$search%";
            $params = array_fill(0, 11, $searchParam);
            $types = str_repeat('s', 11);
        }

        $query = "SELECT COUNT(*) as total FROM penerima_zakat $whereClause";
        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'];
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM penerima_zakat WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO penerima_zakat (nama, umur, tanggungan, pendapatan, status_pekerjaan, status_kepemilikan_rumah, kondisi_rumah, pendidikan, kesehatan, kendaraan, no_kk, kecamatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sissssssssss', $data['nama'], $data['umur'], $data['tanggungan'], $data['pendapatan'], $data['status_pekerjaan'], $data['status_kepemilikan_rumah'], $data['kondisi_rumah'], $data['pendidikan'], $data['kesehatan'], $data['kendaraan'], $data['no_kk'], $data['kecamatan']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE penerima_zakat SET nama = ?, umur = ?, tanggungan = ?, pendapatan = ?, status_pekerjaan = ?, status_kepemilikan_rumah = ?, kondisi_rumah = ?, pendidikan = ?, kesehatan = ?, kendaraan = ?, no_kk = ?, kecamatan = ? WHERE id = ?");
        $stmt->bind_param('sissssssssssi', $data['nama'], $data['umur'], $data['tanggungan'], $data['pendapatan'], $data['status_pekerjaan'], $data['status_kepemilikan_rumah'], $data['kondisi_rumah'], $data['pendidikan'], $data['kesehatan'], $data['kendaraan'], $data['no_kk'], $data['kecamatan'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM penerima_zakat WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function checkDuplicateName($nama, $excludeId = null) {
        $query = "SELECT COUNT(*) as count FROM penerima_zakat WHERE BINARY nama = ?";
        $params = [$nama];
        $types = 's';

        if ($excludeId !== null) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
            $types .= 'i';
        }

        $stmt = $this->db->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['count'] > 0;
    }

    public function resetAllData() {
        $this->db->begin_transaction();
        
        try {
            $stmt = $this->db->prepare("DELETE FROM hasil_wsm");
            $stmt->execute();
            
            $stmt = $this->db->prepare("DELETE FROM penerima_zakat");
            $stmt->execute();
            
            $stmt = $this->db->prepare("ALTER TABLE penerima_zakat AUTO_INCREMENT = 1");
            $stmt->execute();
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}