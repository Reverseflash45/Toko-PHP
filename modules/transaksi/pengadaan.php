<?php

class PengadaanModule extends Module
{
    // ====================== LIST HEADER PENGADAAN ======================
    public function list()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        $rows = $db->query("
            SELECT 
                p.idpengadaan,
                p.created_at,
                CASE p.status
                    WHEN 'D' THEN 'Draft'
                    WHEN 'P' THEN 'Progress'
                    WHEN 'S' THEN 'Selesai'
                    ELSE p.status
                END AS status,
                u.username,
                v.nama_vendor,
                COALESCE(p.total_nilai,0) AS total_nilai
            FROM pengadaan p
            JOIN user   u ON u.iduser   = p.user_iduser
            JOIN vendor v ON v.idvendor = p.vendor_idvendor
            ORDER BY p.idpengadaan DESC
        ")->fetchAll();

        render('crud/list.php', [
            'title'   => 'Transaksi Pengadaan',
            'columns' => ['ID','Tanggal','Status','User','Vendor','Total'],
            'fields'  => ['idpengadaan','created_at','status','username','nama_vendor','total_nilai'],
            'rows'    => $rows,
            'createUrl' => '?r=trx.pengadaan.create',
            'actions' => [
                'Detail' => fn($r) => '?r=trx.pengadaan.edit&id='.$r['idpengadaan'],
            ],
        ]);
    }

    // ====================== FORM HEADER BARU ======================
    public function create()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        // dropdown vendor
        $vendors = $db->query("
            SELECT idvendor, nama_vendor
            FROM vendor
            ORDER BY nama_vendor
        ")->fetchAll();
        $vendorOpts = array_column($vendors, 'nama_vendor', 'idvendor');

        // dropdown status (disimpan D/P/S di DB)
        $statusOptions = [
            'D' => 'Draft',
            'P' => 'Progress',
            'S' => 'Selesai',
        ];

        render('crud/form.php', [
            'title'  => 'Buat Pengadaan',
            'action' => '?r=trx.pengadaan.store',
            'back'   => '?r=trx.pengadaan.index',
            'fields' => [
                [
                    'name'     => 'vendor_idvendor',
                    'label'    => 'Vendor',
                    'type'     => 'select',
                    'options'  => $vendorOpts,
                    'required' => true,
                ],
                [
                    'name'     => 'status',
                    'label'    => 'Status',
                    'type'     => 'select',
                    'options'  => $statusOptions,
                    'required' => true,
                ],
            ],
            'values' => [],
        ]);
    }

    public function store()
    {
        Auth::requireRole(['admin','superadmin']);
        $db  = $this->db;
        $uid = (int)($_SESSION['uid'] ?? 1);

        $vendorId = (int)($_POST['vendor_idvendor'] ?? 0);
        $status   = $_POST['status'] ?? 'D';

        if ($vendorId <= 0) {
            header('Location: ?r=trx.pengadaan.create');
            return;
        }

        // created_at diisi otomatis oleh DEFAULT CURRENT_TIMESTAMP di tabel
        $st = $db->prepare("
            INSERT INTO pengadaan (
                user_iduser,
                vendor_idvendor,
                subtotal_nilai,
                ppn,
                total_nilai,
                status
            )
            VALUES (?, ?, 0, 0, 0, ?)
        ");
        $st->execute([$uid, $vendorId, $status]);

        $id = (int)$db->lastInsertId();
        redirect('trx.pengadaan.edit&id='.$id);
    }

    // ====================== DETAIL + TAMBAH BARIS ======================
    public function edit()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo "ID tidak valid";
            return;
        }

        $st = $db->prepare("SELECT * FROM pengadaan WHERE idpengadaan = ?");
        $st->execute([$id]);
        $pengadaan = $st->fetch();
        if (!$pengadaan) {
            echo "ID tidak valid";
            return;
        }

        // opsi barang
        $barang = $db->query("
            SELECT idbarang, nama
            FROM barang
            WHERE status = 1
            ORDER BY nama
        ")->fetchAll();
        $barangOpts = array_column($barang, 'nama', 'idbarang');

        // detail baris pengadaan
        $sd = $db->prepare("
            SELECT 
                d.iddetail_pengadaan,
                d.idpengadaan,
                d.idbarang,
                d.jumlah,
                d.harga_satuan,
                d.sub_total,
                b.nama
            FROM detail_pengadaan d
            JOIN barang b ON b.idbarang = d.idbarang
            WHERE d.idpengadaan = ?
            ORDER BY d.iddetail_pengadaan ASC
        ");
        $sd->execute([$id]);
        $details = $sd->fetchAll();

        // hitung subtotal, ppn, total
        $subtotal = 0;
        foreach ($details as $d) {
            $subtotal += (int)($d['sub_total'] ?? ((int)$d['jumlah'] * (int)$d['harga_satuan']));
        }
        $ppn   = (int)round($subtotal * 0.11);
        $total = $subtotal + $ppn;

        // update header
        $up = $db->prepare("
            UPDATE pengadaan
            SET subtotal_nilai = ?, ppn = ?, total_nilai = ?
            WHERE idpengadaan = ?
        ");
        $up->execute([$subtotal, $ppn, $total, $id]);

        render('Transaksi/pengadaan_detail.php', [
            'title'      => 'Pengadaan #'.$id,
            'pengadaan'  => $pengadaan,
            'details'    => $details,
            'barangOpts' => $barangOpts,
            'subtotal'   => $subtotal,
            'ppn'        => $ppn,
            'total'      => $total,
        ]);
    }

    public function addDetail()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo "ID tidak valid";
            return;
        }

        $idbarang = (int)($_POST['idbarang'] ?? 0);
        $qty      = (int)($_POST['jumlah'] ?? 0);
        $harga    = (int)($_POST['harga_satuan'] ?? 0);

        if ($idbarang <= 0 || $qty <= 0 || $harga < 0) {
            redirect('trx.pengadaan.edit&id='.$id);
        }

        $sub = $qty * $harga;

        $st = $db->prepare("
            INSERT INTO detail_pengadaan (
                harga_satuan,
                jumlah,
                sub_total,
                idbarang,
                idpengadaan
            )
            VALUES (?, ?, ?, ?, ?)
        ");
        $st->execute([$harga, $qty, $sub, $idbarang, $id]);

        $this->recalcHeader($id);
        redirect('trx.pengadaan.edit&id='.$id);
    }

    public function deleteDetail()
    {
        Auth::requireRole(['admin','superadmin']);
        $db = $this->db;

        $iddetail = (int)($_GET['id'] ?? 0);
        if ($iddetail <= 0) {
            echo "ID detail tidak valid";
            return;
        }

        $st0 = $db->prepare("
            SELECT idpengadaan
            FROM detail_pengadaan
            WHERE iddetail_pengadaan = ?
        ");
        $st0->execute([$iddetail]);
        $row0 = $st0->fetch();
        if (!$row0) {
            echo "Data detail tidak ditemukan";
            return;
        }
        $id = (int)$row0['idpengadaan'];

        $st = $db->prepare("DELETE FROM detail_pengadaan WHERE iddetail_pengadaan = ?");
        $st->execute([$iddetail]);

        $this->recalcHeader($id);
        redirect('trx.pengadaan.edit&id='.$id);
    }

    private function recalcHeader(int $id): void
    {
        $db = $this->db;

        $st = $db->prepare("
            SELECT COALESCE(SUM(sub_total),0) AS s
            FROM detail_pengadaan
            WHERE idpengadaan = ?
        ");
        $st->execute([$id]);
        $row = $st->fetch();
        $subtotal = (int)($row['s'] ?? 0);
        $ppn      = (int)round($subtotal * 0.11);
        $total    = $subtotal + $ppn;

        $up = $db->prepare("
            UPDATE pengadaan
            SET subtotal_nilai = ?, ppn = ?, total_nilai = ?
            WHERE idpengadaan = ?
        ");
        $up->execute([$subtotal, $ppn, $total, $id]);
    }
}

$__pg = new PengadaanModule();
$router->get ('trx.pengadaan.index',         fn() => $__pg->list());
$router->get ('trx.pengadaan.create',        fn() => $__pg->create());
$router->post('trx.pengadaan.store',         fn() => $__pg->store());
$router->get ('trx.pengadaan.edit',          fn() => $__pg->edit());
$router->post('trx.pengadaan.add_detail',    fn() => $__pg->addDetail());
$router->get ('trx.pengadaan.delete_detail', fn() => $__pg->deleteDetail());