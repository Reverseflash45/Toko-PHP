    <style>
      .dash-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
        gap:16px;
        padding:16px 16px 8px;
      }
      .dash-card{
        background:linear-gradient(145deg,#171c22,#10141b);
        border-radius:14px;
        border:1px solid var(--line);
        padding:12px 14px;
        box-shadow:0 6px 18px rgba(0,0,0,.35);
        display:flex;
        flex-direction:column;
        gap:4px;
      }
      .dash-label{
        font-size:11px;
        text-transform:uppercase;
        letter-spacing:.06em;
        color:var(--muted);
      }
      .dash-value{
        font-size:22px;
        font-weight:700;
      }
      .dash-note{
        font-size:11px;
        color:var(--muted);
      }
      .dash-footer{
        padding:0 16px 16px;
        color:var(--muted);
        font-size:13px;
      }
    </style>

    <div class="dash-grid">
      <div class="dash-card">
        <div class="dash-label">Total Barang</div>
        <div class="dash-value">24</div>
        <div class="dash-note">📦 Semua item di master barang</div>
      </div>

      <div class="dash-card">
        <div class="dash-label">Total Vendor</div>
        <div class="dash-value">2</div>
        <div class="dash-note">🏢 Supplier yang terdaftar</div>
      </div>

      <div class="dash-card">
        <div class="dash-label">Transaksi Penjualan</div>
        <div class="dash-value">10</div>
        <div class="dash-note">💸 Jumlah transaksi penjualan</div>
      </div>

      <div class="dash-card">
        <div class="dash-label">Transaksi Pengadaan</div>
        <div class="dash-value">9</div>
        <div class="dash-note">🧾 Pembelian ke vendor</div>
      </div>

      <div class="dash-card">
        <div class="dash-label">Transaksi Penerimaan</div>
        <div class="dash-value">8</div>
        <div class="dash-note">📦 Barang yang sudah diterima</div>
      </div>
    </div>

    <div class="dash-footer">
      Selamat datang. Pilih menu di kiri untuk mengelola
      <strong>data master</strong>, <strong>transaksi</strong>, dan <strong>laporan</strong>.
    </div>
    