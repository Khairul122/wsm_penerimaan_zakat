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
            $whereClause = "WHERE nama LIKE ? OR tanggungan LIKE ? OR pendapatan LIKE ? OR status_pekerjaan LIKE ? OR status_kepemilikan_rumah LIKE ? OR kondisi_rumah LIKE ? OR pendidikan LIKE ? OR kesehatan LIKE ? OR kendaraan LIKE ? OR no_kk LIKE ?";
            $searchParam = "%$search%";
            $params = array_fill(0, 10, $searchParam);
            $types = str_repeat('s', 10);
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
            $whereClause = "WHERE nama LIKE ? OR tanggungan LIKE ? OR pendapatan LIKE ? OR status_pekerjaan LIKE ? OR status_kepemilikan_rumah LIKE ? OR kondisi_rumah LIKE ? OR pendidikan LIKE ? OR kesehatan LIKE ? OR kendaraan LIKE ? OR no_kk LIKE ?";
            $searchParam = "%$search%";
            $params = array_fill(0, 10, $searchParam);
            $types = str_repeat('s', 10);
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
        $stmt = $this->db->prepare("INSERT INTO penerima_zakat (nama, umur, tanggungan, pendapatan, status_pekerjaan, status_kepemilikan_rumah, kondisi_rumah, pendidikan, kesehatan, kendaraan, no_kk) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sisssssssss', $data['nama'], $data['umur'], $data['tanggungan'], $data['pendapatan'], $data['status_pekerjaan'], $data['status_kepemilikan_rumah'], $data['kondisi_rumah'], $data['pendidikan'], $data['kesehatan'], $data['kendaraan'], $data['no_kk']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE penerima_zakat SET nama = ?, umur = ?, tanggungan = ?, pendapatan = ?, status_pekerjaan = ?, status_kepemilikan_rumah = ?, kondisi_rumah = ?, pendidikan = ?, kesehatan = ?, kendaraan = ?, no_kk = ? WHERE id = ?");
        $stmt->bind_param('sisssssssssi', $data['nama'], $data['umur'], $data['tanggungan'], $data['pendapatan'], $data['status_pekerjaan'], $data['status_kepemilikan_rumah'], $data['kondisi_rumah'], $data['pendidikan'], $data['kesehatan'], $data['kendaraan'], $data['no_kk'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM penerima_zakat WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}