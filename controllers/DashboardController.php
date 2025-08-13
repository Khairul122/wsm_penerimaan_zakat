<?php
require_once MODEL_PATH . 'WSMModel.php';
require_once MODEL_PATH . 'PenerimaZakatModel.php';
require_once MODEL_PATH . 'KriteriaModel.php';
require_once MODEL_PATH . 'NilaiKriteriaModel.php';

class DashboardController {
    private $wsmModel;
    private $penerimaModel;
    private $kriteriaModel;
    private $nilaiKriteriaModel;

    public function __construct() {
        $this->wsmModel = new WSMModel();
        $this->penerimaModel = new PenerimaZakatModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->nilaiKriteriaModel = new NilaiKriteriaModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $role = $_SESSION['role'];
        $nama = $_SESSION['nama_lengkap'];

        $statistikWSM = $this->wsmModel->getStatistik();
        $statistikPenerima = $this->getStatistikPenerima();
        $statistikKriteria = $this->kriteriaModel->getAll();
        $statistikMapping = $this->nilaiKriteriaModel->getStatistik();
        $topPenerima = $this->getTopPenerima();
        $distribusiStatus = $this->getDistribusiStatus();
        $chartData = $this->getChartData();

        $data = [
            'role' => $role,
            'nama' => $nama,
            'statistik_wsm' => $statistikWSM,
            'statistik_penerima' => $statistikPenerima,
            'statistik_kriteria' => $statistikKriteria,
            'statistik_mapping' => $statistikMapping,
            'top_penerima' => $topPenerima,
            'distribusi_status' => $distribusiStatus,
            'chart_data' => $chartData
        ];

        require_once VIEW_PATH . 'home/index.php';
    }

    private function getStatistikPenerima() {
        $db = require BASE_PATH . '/koneksi.php';
        
        $query = "SELECT 
                    COUNT(*) as total_penerima,
                    COUNT(CASE WHEN umur < 30 THEN 1 END) as usia_muda,
                    COUNT(CASE WHEN umur BETWEEN 30 AND 50 THEN 1 END) as usia_produktif,
                    COUNT(CASE WHEN umur > 50 THEN 1 END) as usia_tua,
                    COUNT(CASE WHEN tanggungan LIKE '%5-6%' THEN 1 END) as tanggungan_besar,
                    COUNT(CASE WHEN pendapatan LIKE '%Kurang%' THEN 1 END) as pendapatan_rendah
                  FROM penerima_zakat";
        
        $result = $db->query($query);
        return $result->fetch_assoc();
    }

    private function getTopPenerima() {
        $db = require BASE_PATH . '/koneksi.php';
        
        $query = "SELECT hw.*, pz.nama, pz.umur, pz.tanggungan, pz.pendapatan
                  FROM hasil_wsm hw
                  JOIN penerima_zakat pz ON hw.penerima_id = pz.id
                  ORDER BY hw.total_score DESC
                  LIMIT 5";
        
        $result = $db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    private function getDistribusiStatus() {
        $db = require BASE_PATH . '/koneksi.php';
        
        $query = "SELECT 
                    status_kelayakan,
                    COUNT(*) as jumlah
                  FROM hasil_wsm
                  GROUP BY status_kelayakan
                  ORDER BY 
                    CASE status_kelayakan
                      WHEN 'Sangat Layak' THEN 1
                      WHEN 'Layak' THEN 2
                      WHEN 'Cukup Layak' THEN 3
                      WHEN 'Kurang Layak' THEN 4
                      WHEN 'Tidak Layak' THEN 5
                    END";
        
        $result = $db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    private function getChartData() {
        $db = require BASE_PATH . '/koneksi.php';
        
        $query = "SELECT 
                    k.kode,
                    k.nama_kriteria,
                    k.bobot,
                    COUNT(nk.id) as jumlah_mapping,
                    AVG(nk.nilai_numerik) as rata_nilai
                  FROM kriteria k
                  LEFT JOIN nilai_kriteria nk ON k.kriteria_id = nk.kriteria_id
                  GROUP BY k.kriteria_id, k.kode, k.nama_kriteria, k.bobot
                  ORDER BY k.kode ASC";
        
        $result = $db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function hitungWSM() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }

        $success = $this->wsmModel->hitungWSM();

        if ($success) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Perhitungan WSM berhasil dilakukan. Data ranking telah diperbarui.'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Terjadi kesalahan saat melakukan perhitungan WSM.'
            ];
        }

        header('Location: index.php?controller=Dashboard&action=index');
        exit;
    }
}