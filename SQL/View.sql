CREATE OR REPLACE VIEW v_barang_lengkap AS
SELECT b.idbarang, b.nama, b.jenis, b.harga, b.status, b.idsatuan, s.nama_satuan
FROM barang b
LEFT JOIN satuan s ON s.idsatuan = b.idsatuan;

CREATE OR REPLACE VIEW v_vendor_aktif AS
SELECT idvendor, nama_vendor, badan_hukum, status
FROM vendor
WHERE status='A' OR status=1;

CREATE OR REPLACE VIEW v_user_dengan_role AS
SELECT u.iduser, u.username, r.nama_role
FROM user u
JOIN role r ON r.idrole = u.idrole;

CREATE OR REPLACE VIEW v_pengadaan_header AS
SELECT p.idpengadaan,
       p.created_at AS tanggal_pengadaan,
       u.username AS user,
       v.nama_vendor,
       p.subtotal_nilai,
       p.ppn,
       p.total_nilai,
       p.status
FROM pengadaan p
JOIN user u   ON u.iduser = p.user_iduser
JOIN vendor v ON v.idvendor = p.vendor_idvendor;

CREATE OR REPLACE VIEW v_detail_pengadaan_lengkap AS
SELECT d.iddetail_pengadaan,
       d.idpengadaan,
       d.idbarang,
       b.nama AS nama_barang,
       d.jumlah,
       d.harga_satuan,
       d.sub_total
FROM detail_pengadaan d
JOIN barang b ON b.idbarang = d.idbarang;

CREATE OR REPLACE VIEW v_penerimaan_header AS
SELECT
  pr.idpenerimaan,
  pr.created_at,
  pr.status,
  pr.idpengadaan,
  u.username AS user
FROM penerimaan pr
JOIN user u ON u.iduser = pr.iduser;

CREATE OR REPLACE VIEW v_detail_penerimaan_lengkap AS
SELECT
  d.iddetail_penerimaan,
  d.idpenerimaan,
  d.barang_idbarang AS idbarang,
  b.nama AS nama_barang,
  d.jumlah_terima,
  d.harga_satuan_terima,
  d.sub_total_terima
FROM detail_penerimaan d
JOIN barang b ON b.idbarang = d.barang_idbarang;

CREATE OR REPLACE VIEW v_penjualan_header AS
SELECT
  p.idpenjualan,
  p.created_at,
  p.subtotal_nilai,
  p.ppn,
  p.total_nilai,
  p.status,
  u.username AS user,
  p.idmargin_penjualan
FROM penjualan p
JOIN user u ON u.iduser = p.iduser;

CREATE OR REPLACE VIEW v_detail_penjualan_lengkap AS
SELECT
  d.iddetail_penjualan,
  d.penjualan_idpenjualan AS idpenjualan,
  d.idbarang,
  b.nama AS nama_barang,
  d.jumlah,
  d.harga_satuan,
  d.subtotal
FROM detail_penjualan d
JOIN barang b ON b.idbarang = d.idbarang;

CREATE OR REPLACE VIEW v_stok_akhir_per_barang AS
SELECT
  b.idbarang,
  b.nama,
  COALESCE(SUM(k.masuk),0) - COALESCE(SUM(k.keluar),0) AS stok_akhir
FROM barang b
LEFT JOIN kartu_stok k ON k.idbarang = b.idbarang
GROUP BY b.idbarang, b.nama;

-- 11. Barang + harga jual
CREATE OR REPLACE VIEW v_barang_harga_jual AS
SELECT
  b.idbarang,
  b.nama,
  b.harga AS harga_beli,
  get_harga_jual(
    b.harga,
    COALESCE((
      SELECT persen
      FROM margin_penjualan
      WHERE status = 1
      ORDER BY idmargin_penjualan DESC
      LIMIT 1
    ), 0)
  ) AS harga_jual
FROM barang b;

