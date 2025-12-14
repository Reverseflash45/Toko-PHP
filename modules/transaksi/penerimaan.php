<?php

class PenerimaanModule extends Module
{
    // ===================== LIST HEADER PENERIMAAN =====================
    public function list()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = Database::conn();

        $rows = $db->query("
            SELECT 
                p.idpenerimaan,
                p.created_at,
                CASE p.status
                    WHEN 'D' THEN 'Draft'
                    WHEN 'P' THEN 'Progress'
                    WHEN 'S' THEN 'Selesai'
                    ELSE p.status
                END AS status_label,
                u.username,
                v.nama_vendor
            FROM penerimaan p
            JOIN user u      ON u.iduser       = p.iduser
            JOIN pengadaan pg ON pg.idpengadaan = p.idpengadaan
            JOIN vendor v    ON v.idvendor     = pg.vendor_idvendor
            ORDER BY p.idpenerimaan DESC
        ")->fetchAll();

        render('crud/list.php', [
            'title'   => 'Transaksi Penerimaan',
            'columns' => ['ID','Tanggal','Status','User','Vendor'],
            'fields'  => ['idpenerimaan','created_at','status_label','username','nama_vendor'],
            'rows'    => $rows,
            'createUrl' => '?r=trx.penerimaan.create',
            'actions' => [
                'Detail' => fn($r) => '?r=trx.penerimaan.edit&id='.$r['idpenerimaan'],
            ],
        ]);
    }

    // ===================== FORM BUAT HEADER BARU =====================
    public function create()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = Database::conn();

        // dropdown pengadaan
        $pengadaanRows = $db->query("
            SELECT idpengadaan, CONCAT('Pengadaan #',idpengadaan) AS label
            FROM pengadaan
            ORDER BY idpengadaan DESC
        ")->fetchAll();
        $pengadaanOpts = array_column($pengadaanRows, 'label', 'idpengadaan');

        $statusOpts = [
            'D' => 'Draft',
            'P' => 'Progress',
            'S' => 'Selesai',
        ];

        render('crud/form.php', [
            'title'  => 'Buat Penerimaan',
            'action' => '?r=trx.penerimaan.store',
            'back'   => '?r=trx.penerimaan.index',
            'fields' => [
                [
                    'name'     => 'idpengadaan',
                    'label'    => 'Pengadaan',
                    'type'     => 'select',
                    'options'  => $pengadaanOpts,
                    'required' => true,
                ],
                [
                    'name'     => 'status',
                    'label'    => 'Status',
                    'type'     => 'select',
                    'options'  => $statusOpts,
                    'required' => true,
                ],
            ],
            'values' => [],
        ]);
    }

    // ===================== SIMPAN HEADER BARU =====================
    public function store()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = Database::conn();

        $idpengadaan = (int)($_POST['idpengadaan'] ?? 0);
        $status      = $_POST['status'] ?? 'D';
        $uid         = (int)($_SESSION['uid'] ?? 0);

        if ($idpengadaan <= 0 || !$uid) {
            header('Location: ?r=trx.penerimaan.create');
            return;
        }

        $st = $db->prepare("
            INSERT INTO penerimaan (idpengadaan, iduser, status)
            VALUES (?,?,?)
        ");
        $st->execute([$idpengadaan, $uid, $status]);

        $id = (int)$db->lastInsertId();
        redirect('trx.penerimaan.edit&id='.$id);
    }

    // ===================== EDIT + DETAIL =====================
    public function edit()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = Database::conn();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            exit("ID tidak valid");
        }

        // header penerimaan
        $st = $db->prepare("
            SELECT 
                p.idpenerimaan,
                p.idpengadaan,
                p.status,
                p.created_at,
                u.username,
                v.nama_vendor
            FROM penerimaan p
            JOIN user u       ON u.iduser       = p.iduser
            JOIN pengadaan pg ON pg.idpengadaan = p.idpengadaan
            JOIN vendor v     ON v.idvendor     = pg.vendor_idvendor
            WHERE p.idpenerimaan = ?
        ");
        $st->execute([$id]);
        $header = $st->fetch();
        if (!$header) {
            exit("ID tidak ditemukan");
        }

        // detail (PASTI SESUAI DDL: jumlah_terima, harga_satuan_terima, sub_total_terima)
        $sd = $db->prepare("
            SELECT 
                d.iddetail_penerimaan,
                d.idpenerimaan,
                b.nama,
                d.jumlah_terima      AS jumlah,
                d.harga_satuan_terima AS harga_satuan,
                d.sub_total_terima    AS sub_total
            FROM detail_penerimaan d
            JOIN barang b ON b.idbarang = d.barang_idbarang
            WHERE d.idpenerimaan = ?
            ORDER BY d.iddetail_penerimaan ASC
        ");
        $sd->execute([$id]);
        $details = $sd->fetchAll();

        // dropdown barang
        $barangRows = $db->query("
            SELECT idbarang, nama 
            FROM barang 
            WHERE status = 1
            ORDER BY nama
        ")->fetchAll();
        $barangOpts = array_column($barangRows, 'nama', 'idbarang');

        // hitung subtotal, ppn, total
        $subtotal = 0;
        foreach ($details as $d) {
            $subtotal += (int)($d['sub_total'] ?? 0);
        }
        $ppn   = (int)round($subtotal * 0.11);
        $total = $subtotal + $ppn;

        render('Transaksi/penerimaan_detail.php', [
            'title'      => 'Penerimaan #'.$id,
            'penerimaan' => $header,
            'details'    => $details,
            'barangOpts' => $barangOpts,
            'subtotal'   => $subtotal,
            'ppn'        => $ppn,
            'total'      => $total,
        ]);
    }

    // ===================== TAMBAH DETAIL =====================
    public function addDetail()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = Database::conn();

        $id        = (int)($_GET['id'] ?? $_POST['idpenerimaan'] ?? 0);
        $idbarang  = (int)($_POST['idbarang'] ?? 0);
        $jumlah    = (int)($_POST['jumlah'] ?? 0);
        $harga     = (int)($_POST['harga_satuan'] ?? 0);

        if ($id <= 0) {
            exit("ID tidak valid");
        }
        if ($idbarang <= 0 || $jumlah <= 0 || $harga < 0) {
            redirect('trx.penerimaan.edit&id='.$id);
        }

        $sub = $jumlah * $harga;

        $st = $db->prepare("
            INSERT INTO detail_penerimaan(
                idpenerimaan,
                barang_idbarang,
                jumlah_terima,
                harga_satuan_terima,
                sub_total_terima
            ) VALUES (?,?,?,?,?)
        ");
        $st->execute([$id, $idbarang, $jumlah, $harga, $sub]);

        redirect('trx.penerimaan.edit&id='.$id);
    }

    // ===================== HAPUS DETAIL =====================
    public function deleteDetail()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = Database::conn();

        $iddetail = (int)($_GET['id'] ?? 0);
        if ($iddetail <= 0) {
            exit("ID detail tidak valid");
        }

        // cari idpenerimaan untuk redirect
        $st = $db->prepare("SELECT idpenerimaan FROM detail_penerimaan WHERE iddetail_penerimaan = ?");
        $st->execute([$iddetail]);
        $row = $st->fetch();
        if (!$row) {
            exit("Data detail tidak ditemukan");
        }
        $id = (int)$row['idpenerimaan'];

        $del = $db->prepare("DELETE FROM detail_penerimaan WHERE iddetail_penerimaan = ?");
        $del->execute([$iddetail]);

        redirect('trx.penerimaan.edit&id='.$id);
    }
}

// registrasi route
$_pn = new PenerimaanModule();
$router->get ('trx.penerimaan.index',        fn() => $_pn->list());
$router->get ('trx.penerimaan.create',       fn() => $_pn->create());
$router->post('trx.penerimaan.store',        fn() => $_pn->store());
$router->get ('trx.penerimaan.edit',         fn() => $_pn->edit());
$router->post('trx.penerimaan.add_detail',   fn() => $_pn->addDetail());
$router->get ('trx.penerimaan.delete_detail',fn() => $_pn->deleteDetail());
