<?php

class WSMModel {
    private $db;

    public function __construct() {
        $this->db = require BASE_PATH . '/koneksi.php';
    }

    public function getAllWithPagination($limit, $offset, $search = '') {
        $whereClause = '';
        $params = [];
        $types = '';

        if (!empty($search)) {
            $whereClause = "WHERE pz.nama LIKE ? OR hw.status_kelayakan LIKE ? OR hw.ranking LIKE ?";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam];
            $types = 'sss';
        }

        $query = "SELECT hw.*, pz.nama, pz.umur, pz.tanggungan, pz.pendapatan, pz.no_kk 
                  FROM hasil_wsm hw 
                  JOIN penerima_zakat pz ON hw.penerima_id = pz.id 
                  $whereClause 
                  ORDER BY hw.ranking ASC 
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
            $whereClause = "WHERE pz.nama LIKE ? OR hw.status_kelayakan LIKE ? OR hw.ranking LIKE ?";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam];
            $types = 'sss';
        }

        $query = "SELECT COUNT(*) as total 
                  FROM hasil_wsm hw 
                  JOIN penerima_zakat pz ON hw.penerima_id = pz.id 
                  $whereClause";
        
        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'];
    }

    public function getDetailById($id) {
        $query = "SELECT hw.*, pz.*, 
                         p.kriteria_id, p.nilai_kategorial, p.nilai_numerik,
                         k.kode, k.nama_kriteria, k.bobot, k.tipe
                  FROM hasil_wsm hw
                  JOIN penerima_zakat pz ON hw.penerima_id = pz.id
                  LEFT JOIN penilaian p ON pz.id = p.penerima_id
                  LEFT JOIN kriteria k ON p.kriteria_id = k.kriteria_id
                  WHERE hw.penerima_id = ?
                  ORDER BY k.kode ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function hitungWSM() {
        $this->db->begin_transaction();
        
        try {
            $this->clearPreviousResults();
            $this->generatePenilaian();
            $this->calculateWSMScores();
            $this->assignRanking();
            $this->assignStatusKelayakan();
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    private function clearPreviousResults() {
        $this->db->query("DELETE FROM hasil_wsm");
        $this->db->query("DELETE FROM penilaian");
    }

    private function generatePenilaian() {
        $query = "SELECT pz.id as penerima_id, pz.umur, pz.tanggungan, pz.pendapatan, 
                         pz.status_pekerjaan, pz.status_kepemilikan_rumah, pz.kondisi_rumah,
                         pz.pendidikan, pz.kesehatan, pz.kendaraan
                  FROM penerima_zakat pz";
        
        $result = $this->db->query($query);
        
        while ($row = $result->fetch_assoc()) {
            $this->insertPenilaian($row['penerima_id'], 45, $row['pendapatan']);
            $this->insertPenilaian($row['penerima_id'], 46, $row['tanggungan']);
            $this->insertPenilaian($row['penerima_id'], 47, $row['kesehatan']);
            $this->insertPenilaian($row['penerima_id'], 48, $row['kondisi_rumah']);
            $this->insertPenilaian($row['penerima_id'], 49, $row['status_pekerjaan']);
            $this->insertPenilaian($row['penerima_id'], 50, $row['status_kepemilikan_rumah']);
            $this->insertPenilaian($row['penerima_id'], 51, $this->getAgeCategory($row['umur']));
            $this->insertPenilaian($row['penerima_id'], 52, $row['pendidikan']);
            $this->insertPenilaian($row['penerima_id'], 53, $row['kendaraan']);
        }
    }

    private function insertPenilaian($penerima_id, $kriteria_id, $nilai_kategorial) {
        $query = "SELECT nilai_numerik FROM nilai_kriteria 
                  WHERE kriteria_id = ? AND nilai_kategorial = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('is', $kriteria_id, $nilai_kategorial);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        if ($result) {
            $nilai_numerik = $result['nilai_numerik'];
            
            $insertQuery = "INSERT INTO penilaian (penerima_id, kriteria_id, nilai_kategorial, nilai_numerik) 
                           VALUES (?, ?, ?, ?)";
            
            $insertStmt = $this->db->prepare($insertQuery);
            $insertStmt->bind_param('iisi', $penerima_id, $kriteria_id, $nilai_kategorial, $nilai_numerik);
            $insertStmt->execute();
        }
    }

    private function getAgeCategory($umur) {
        if ($umur >= 26 && $umur <= 35) return '26-35';
        if ($umur >= 36 && $umur <= 45) return '36-45';
        if ($umur >= 46 && $umur <= 55) return '46-55';
        if ($umur >= 56 && $umur <= 65) return '56-65';
        if ($umur >= 66 && $umur <= 75) return '66-75';
        return '76-85';
    }

    private function calculateWSMScores() {
        $query = "SELECT DISTINCT p.penerima_id 
                  FROM penilaian p";
        
        $result = $this->db->query($query);
        
        while ($row = $result->fetch_assoc()) {
            $penerima_id = $row['penerima_id'];
            $totalScore = $this->calculateIndividualScore($penerima_id);
            
            $insertQuery = "INSERT INTO hasil_wsm (penerima_id, total_score, ranking, status_kelayakan) 
                           VALUES (?, ?, 0, 'Tidak Layak')";
            
            $stmt = $this->db->prepare($insertQuery);
            $stmt->bind_param('id', $penerima_id, $totalScore);
            $stmt->execute();
        }
    }

    private function calculateIndividualScore($penerima_id) {
        $query = "SELECT p.nilai_numerik, k.bobot, k.tipe
                  FROM penilaian p
                  JOIN kriteria k ON p.kriteria_id = k.kriteria_id
                  WHERE p.penerima_id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $penerima_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $totalScore = 0;
        while ($row = $result->fetch_assoc()) {
            $nilai = $row['nilai_numerik'];
            $bobot = $row['bobot'];
            
            $totalScore += ($nilai * $bobot);
        }
        
        return $totalScore;
    }

    private function assignRanking() {
        $query = "SELECT id, total_score FROM hasil_wsm ORDER BY total_score DESC";
        $result = $this->db->query($query);
        
        $ranking = 1;
        while ($row = $result->fetch_assoc()) {
            $updateQuery = "UPDATE hasil_wsm SET ranking = ? WHERE id = ?";
            $stmt = $this->db->prepare($updateQuery);
            $stmt->bind_param('ii', $ranking, $row['id']);
            $stmt->execute();
            $ranking++;
        }
    }

    private function assignStatusKelayakan() {
        $this->db->query("UPDATE hasil_wsm SET status_kelayakan = 'Sangat Layak' WHERE ranking <= 10");
        $this->db->query("UPDATE hasil_wsm SET status_kelayakan = 'Layak' WHERE ranking > 10 AND ranking <= 25");
        $this->db->query("UPDATE hasil_wsm SET status_kelayakan = 'Cukup Layak' WHERE ranking > 25 AND ranking <= 50");
        $this->db->query("UPDATE hasil_wsm SET status_kelayakan = 'Kurang Layak' WHERE ranking > 50 AND ranking <= 75");
        $this->db->query("UPDATE hasil_wsm SET status_kelayakan = 'Tidak Layak' WHERE ranking > 75");
    }

    public function resetSemua() {
        $this->db->begin_transaction();
        
        try {
            $this->db->query("DELETE FROM hasil_wsm");
            $this->db->query("DELETE FROM penilaian");
            $this->db->query("ALTER TABLE hasil_wsm AUTO_INCREMENT = 1");
            $this->db->query("ALTER TABLE penilaian AUTO_INCREMENT = 1");
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    public function getStatistik() {
        $query = "SELECT 
                    COUNT(*) as total_penerima,
                    COUNT(CASE WHEN status_kelayakan = 'Sangat Layak' THEN 1 END) as sangat_layak,
                    COUNT(CASE WHEN status_kelayakan = 'Layak' THEN 1 END) as layak,
                    COUNT(CASE WHEN status_kelayakan = 'Cukup Layak' THEN 1 END) as cukup_layak,
                    COUNT(CASE WHEN status_kelayakan = 'Kurang Layak' THEN 1 END) as kurang_layak,
                    COUNT(CASE WHEN status_kelayakan = 'Tidak Layak' THEN 1 END) as tidak_layak,
                    AVG(total_score) as rata_rata_score,
                    MAX(total_score) as score_tertinggi,
                    MIN(total_score) as score_terendah
                  FROM hasil_wsm";
        
        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }
}