<?php

class PenjualanModule extends Module
{
    // ===================== UTIL: CEK STOK AKHIR =====================
    private function getStokAkhir(int $idbarang): int
    {
        $db = $this->db;
        $st = $db->prepare("
            SELECT stock 
            FROM kartu_stok
            WHERE idbarang = ?
            ORDER BY created_at DESC, idkartu_stok DESC
            LIMIT 1
        ");
        $st->execute([$idbarang]);
        $row = $st->fetch();
        return (int)($row['stock'] ?? 0);
    }

    // ===================== UTIL: HITUNG ULANG TOTAL HEADER =====================
    private function recalcTotals(int $idpenjualan): void
    {
        $db = $this->db;

        $t = $db->prepare("
            SELECT COALESCE(SUM(subtotal),0) AS s
            FROM detail_penjualan
            WHERE penjualan_idpenjualan = ?
        ");
        $t->execute([$idpenjualan]);
        $row = $t->fetch();
        $sub = (int)($row['s'] ?? 0);
        $ppn = (int)round($sub * 0.11);
        $tot = $sub + $ppn;

        $u = $db->prepare("
            UPDATE penjualan
            SET subtotal_nilai = ?, ppn = ?, total_nilai = ?
            WHERE idpenjualan = ?
        ");
        $u->execute([$sub, $ppn, $tot, $idpenjualan]);
    }

    // ===================== LIST PENJUALAN =====================
    public function list()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        $rows = $db->query("
            SELECT 
                p.idpenjualan,
                p.created_at,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai,
                CASE p.status
                    WHEN 1 THEN 'Draft'
                    WHEN 2 THEN 'Progress'
                    WHEN 3 THEN 'Selesai'
                    ELSE CONCAT('Status ', p.status)
                END AS status_label,
                u.username
            FROM penjualan p
            JOIN user u ON u.iduser = p.iduser
            ORDER BY p.idpenjualan DESC
        ")->fetchAll();

        render('crud/list.php', [
            'title'     => 'Transaksi Penjualan',
            'columns'   => ['ID','Tanggal','User','Status','Subtotal','PPN','Total'],
            'fields'    => ['idpenjualan','created_at','username','status_label','subtotal_nilai','ppn','total_nilai'],
            'rows'      => $rows,
            // tombol "Tambah" di list akan pakai GET ke route ini:
            'createUrl' => '?r=trx.penjualan.store',
            'actions'   => [
                'Detail' => fn($r) => '?r=trx.penjualan.edit&id='.$r['idpenjualan'],
            ],
        ]);
    }

    // ===================== BUAT HEADER BARU =====================
    public function store()
    {
        Auth::requireRole(['admin','superadmin']);
        $db  = $this->db;

        $uid = (int)($_SESSION['uid'] ?? 0);
        if ($uid <= 0) {
            exit('User tidak login, iduser kosong.');
        }

        // cari margin aktif
        $m = $db->query("
            SELECT idmargin_penjualan
            FROM margin_penjualan
            WHERE status = 1
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ")->fetch();

        if ($m) {
            $idmargin = (int)$m['idmargin_penjualan'];
        } else {
            $m2 = $db->query("
                SELECT idmargin_penjualan
                FROM margin_penjualan
                ORDER BY idmargin_penjualan ASC
                LIMIT 1
            ")->fetch();
            $idmargin = $m2 ? (int)$m2['idmargin_penjualan'] : 1;
        }

        $st = $db->prepare("
            INSERT INTO penjualan (
                subtotal_nilai,
                ppn,
                total_nilai,
                status,
                iduser,
                idmargin_penjualan
            ) VALUES (0, 0, 0, 1, ?, ?)
        ");
        $st->execute([$uid, $idmargin]);

        $id = (int)$db->lastInsertId();
        redirect('trx.penjualan.edit&id='.$id);
    }

    // ===================== EDIT + DETAIL =====================
    public function edit()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            exit('ID tidak valid');
        }

        $h = $db->prepare("
            SELECT 
                p.*,
                u.username
            FROM penjualan p
            JOIN user u ON u.iduser = p.iduser
            WHERE p.idpenjualan = ?
        ");
        $h->execute([$id]);
        $header = $h->fetch();
        if (!$header) {
            exit('Data penjualan tidak ditemukan');
        }

        $d = $db->prepare("
            SELECT 
                dp.iddetail_penjualan,
                dp.penjualan_idpenjualan,
                b.nama,
                dp.jumlah,
                dp.harga_satuan,
                dp.subtotal AS sub_total
            FROM detail_penjualan dp
            JOIN barang b ON b.idbarang = dp.idbarang
            WHERE dp.penjualan_idpenjualan = ?
            ORDER BY dp.iddetail_penjualan ASC
        ");
        $d->execute([$id]);
        $details = $d->fetchAll();

        $barangRows = $db->query("
            SELECT idbarang, nama
            FROM barang
            WHERE status = 1
            ORDER BY nama
        ")->fetchAll();
        $barangOpts = array_column($barangRows, 'nama', 'idbarang');

        render('Transaksi/penjualan_detail.php', [
            'title'      => 'Penjualan #'.$id,
            'penjualan'  => $header,
            'details'    => $details,
            'barangOpts' => $barangOpts,
        ]);
    }

    // ===================== TAMBAH DETAIL =====================
    public function addDetail()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        $id       = (int)($_GET['id'] ?? $_POST['idpenjualan'] ?? 0);
        $idbarang = (int)($_POST['idbarang'] ?? 0);
        $jumlah   = (int)($_POST['jumlah'] ?? 0);
        $harga    = (int)($_POST['harga_satuan'] ?? 0);

        if ($id <= 0) {
            exit('ID tidak valid');
        }
        if ($idbarang <= 0 || $jumlah <= 0 || $harga < 0) {
            redirect('trx.penjualan.edit&id='.$id);
        }

        // ===== CEK STOK, JANGAN SAMPAI MINUS =====
        $stok = $this->getStokAkhir($idbarang);
        if ($jumlah > $stok) {
            echo "Stok tidak cukup. Stok tersedia: ".$stok;
            return;
        }

        $sub = $jumlah * $harga;

        $st = $db->prepare("
            INSERT INTO detail_penjualan (
                harga_satuan,
                jumlah,
                subtotal,
                penjualan_idpenjualan,
                idbarang
            ) VALUES (?,?,?,?,?)
        ");
        $st->execute([$harga, $jumlah, $sub, $id, $idbarang]);

        $this->recalcTotals($id);

        redirect('trx.penjualan.edit&id='.$id);
    }

    // ===================== HAPUS DETAIL =====================
    public function deleteDetail()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        $iddetail    = (int)($_GET['id'] ?? 0);
        $idpenjualan = (int)($_GET['idpenjualan'] ?? 0);

        if ($iddetail <= 0 || $idpenjualan <= 0) {
            exit('ID tidak valid');
        }

        $st = $db->prepare("DELETE FROM detail_penjualan WHERE iddetail_penjualan = ?");
        $st->execute([$iddetail]);

        $this->recalcTotals($idpenjualan);

        redirect('trx.penjualan.edit&id='.$idpenjualan);
    }
}

$_pj = new PenjualanModule();

// list
$router->get ('trx.penjualan.index',          fn() => $_pj->list());

// BUAT HEADER BARU
// dipanggil dari tombol "Tambah" (GET) dan boleh juga dari form POST kalau nanti kamu butuh
$router->get ('trx.penjualan.store',          fn() => $_pj->store());
$router->post('trx.penjualan.store',          fn() => $_pj->store());

// detail
$router->get ('trx.penjualan.edit',           fn() => $_pj->edit());

// tambah & hapus detail
$router->post('trx.penjualan.add_detail',     fn() => $_pj->addDetail());
$router->get ('trx.penjualan.delete_detail',  fn() => $_pj->deleteDetail());