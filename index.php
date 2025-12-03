<?php
session_start();

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir UMKM</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="bi bi-cart3"></i>
                    <span>Kasir UMKM</span>
                </div>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            
            <nav class="sidebar-nav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="#" class="nav-link active" data-page="dashboard">
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-page="kasir">
                            <i class="bi bi-cash-stack"></i>
                            <span>Kasir</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-page="stok">
                            <i class="bi bi-box-seam"></i>
                            <span>Stok Barang</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-page="pelanggan">
                            <i class="bi bi-people"></i>
                            <span>Pelanggan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-page="riwayat">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                        <a href="login.php?logout=1" class="logout-link">Logout</a>
                    </div>
                </div>
            </div>
        </aside>
        
        <!-- MAIN CONTENT -->
        <main class="main-content">
            
            <!-- ==========================================
                 HALAMAN DASHBOARD
                 ========================================== -->
            <div id="dashboardPage" class="page active">
                <div class="page-header">
                    <div class="page-title">
                        <h1>Dashboard</h1>
                        <p>Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</p>
                    </div>
                    <div class="date-display">
                        <i class="bi bi-calendar3"></i>
                        <div class="date-info">
                            <div class="current-date" id="currentDate"></div>
                            <div class="current-time" id="currentTime"></div>
                        </div>
                    </div>
                </div>

                <div class="page-content">
                    <!-- Stats Cards dengan Design Baru -->
                    <div class="stats-grid">
                        <div class="stat-card revenue-card">
                            <div class="stat-icon">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value" id="revenueToday">Rp 0</div>
                                <div class="stat-label">Pendapatan Hari Ini</div>
                                <div class="stat-trend positive">
                                    <i class="bi bi-arrow-up"></i>
                                    <span>Revenue dari transaksi hari ini</span>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card transaction-card">
                            <div class="stat-icon">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value" id="transactionCount">0</div>
                                <div class="stat-label">Transaksi Hari Ini</div>
                                <div class="stat-trend neutral">
                                    <i class="bi bi-dash"></i>
                                    <span>Total transaksi selesai</span>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card product-card">
                            <div class="stat-icon">
                                <i class="bi bi-box"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value" id="productCount">0</div>
                                <div class="stat-label">Total Produk</div>
                                <div class="stat-trend neutral">
                                    <i class="bi bi-dash"></i>
                                    <span>Produk dalam database</span>
                                </div>
                            </div>
                        </div>

                        <div class="stat-card customer-card">
                            <div class="stat-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value" id="customerCount">0</div>
                                <div class="stat-label">Total Pelanggan</div>
                                <div class="stat-trend neutral">
                                    <i class="bi bi-dash"></i>
                                    <span>Pelanggan terdaftar</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart dan Transactions -->
                    <div class="dashboard-grid">
                        <!-- Chart Section -->
                        <div class="card chart-card">
                            <div class="card-header">
                                <h3 class="card-title">Penjualan 7 Hari Terakhir</h3>
                                <div class="card-badge">Grafik</div>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="salesChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Transactions -->
                        <div class="card transactions-card">
                            <div class="card-header">
                                <h3 class="card-title">Transaksi Terbaru</h3>
                                <div class="card-badge">Hari Ini</div>
                            </div>
                            <div class="card-body">
                                <div class="transactions-list" id="recentTransactionsList">
                                    <div class="loading-state">
                                        <div class="loading-spinner"></div>
                                        <p>Memuat data...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- ==========================================
                 HALAMAN KASIR
                 ========================================== -->
            <div id="kasirPage" class="page">
                <div class="page-header">
                    <div class="page-title">
                        <h1>Point of Sale</h1>
                        <p>Pilih produk dan lakukan transaksi penjualan</p>
                    </div>
                </div>
                
                <div class="page-content">
                    <div class="kasir-layout">
                        <!-- Products Section -->
                        <div class="products-section">
                            <div class="search-bar">
                                <input type="text" id="searchProduct" placeholder=" Cari produk...">
                            </div>
                            <div class="products-grid" id="productsGrid">
                                <!-- Products akan dimuat di sini -->
                            </div>
                        </div>

                        <!-- Cart Section -->
                        <div class="cart-section">
                            <div class="customer-select">
                                <label>Pilih Pelanggan:</label>
                                <select id="customerSelect">
                                    <option value="1">Pelanggan Umum</option>
                                </select>
                            </div>

                            <div class="cart-items" id="cartItems">
                                <div class="empty-cart">
                                    <div style="font-size: 3em;"><i class="bi bi-cart2"></i></div>
                                    <p>Keranjang Kosong</p>
                                </div>
                            </div>

                            <div class="cart-summary">
                                <div class="summary-row">
                                    <span>Total Items:</span>
                                    <span id="totalItems">0</span>
                                </div>
                                <div class="summary-row total">
                                    <span>Total:</span>
                                    <span id="totalPrice">Rp 0</span>
                                </div>
                            </div>

                            <div class="payment-section">
                                <label>Jumlah Bayar:</label>
                                <input type="number" id="paymentAmount" placeholder="0" min="0">
                            </div>

                            <div class="change-display" id="changeDisplay" style="display: none;">
                                <div class="label">Kembalian:</div>
                                <div class="amount" id="changeAmount">Rp 0</div>
                            </div>

                            <button class="btn btn-primary btn-block" id="btnCheckout" disabled>
                                Bayar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 HALAMAN MANAJEMEN STOK
                 ========================================== -->
            <div id="stokPage" class="page">
                <div class="page-header">
                    <div class="page-title">
                        <h1>Manajemen Stok</h1>
                        <p>Kelola data produk dan stok barang</p>
                    </div>
                </div>
                
                <div class="page-content">
                    <!-- Form Tambah Produk -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Produk Baru</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Nama Produk *</label>
                                    <input type="text" id="namaProduk" placeholder="Masukkan nama produk">
                                </div>
                                <div class="form-group">
                                    <label>Harga *</label>
                                    <input type="number" id="hargaProduk" placeholder="0" min="0">
                                </div>
                                <div class="form-group">
                                    <label>Stok Awal *</label>
                                    <input type="number" id="stokProduk" placeholder="0" min="0">
                                </div>
                                <div class="form-group">
                                    <label>Kategori</label>
                                    <input type="text" id="kategoriProduk" placeholder="Contoh: Minuman, Makanan">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <textarea id="deskripsiProduk" placeholder="Deskripsi produk (opsional)"></textarea>
                            </div>
                            <button class="btn btn-primary" id="btnAddProduct">Tambah Produk</button>
                        </div>
                    </div>

                    <!-- Daftar Produk -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Produk</h3>
                            <div class="card-controls">
                                <input type="text" id="searchProductTable" placeholder="Cari produk...">
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Nama Produk</th>
                                            <th>Harga</th>
                                            <th>Stok Saat Ini</th>
                                            <th>Status Stok</th>
                                            <th>Kategori</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productTableBody">
                                        <tr><td colspan="6" class="text-center">Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 HALAMAN MANAJEMEN PELANGGAN
                 ========================================== -->
            <div id="pelangganPage" class="page">
                <div class="page-header">
                    <div class="page-title">
                        <h1>Manajemen Pelanggan</h1>
                        <p>Kelola data pelanggan</p>
                    </div>
                </div>
                
                <div class="page-content">
                    <!-- Form Tambah Pelanggan -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Pelanggan Baru</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Nama Pelanggan *</label>
                                    <input type="text" id="namaPelanggan" placeholder="Masukkan nama pelanggan">
                                </div>
                                <div class="form-group">
                                    <label>Nomor Telepon</label>
                                    <input type="text" id="noTelepon" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea id="alamatPelanggan" placeholder="Alamat lengkap (opsional)"></textarea>
                            </div>
                            <button class="btn btn-primary" id="btnAddCustomer">Tambah Pelanggan</button>
                        </div>
                    </div>

                    <!-- Daftar Pelanggan -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Pelanggan</h3>
                            <div class="card-controls">
                                <input type="text" id="searchCustomerTable" placeholder=" Cari pelanggan...">
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Nama Pelanggan</th>
                                            <th>Nomor Telepon</th>
                                            <th>Alamat</th>
                                            <th>Terdaftar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="customerTableBody">
                                        <tr><td colspan="5" class="text-center">Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 HALAMAN RIWAYAT TRANSAKSI
                 ========================================== -->
            <div id="riwayatPage" class="page">
                <div class="page-header">
                    <div class="page-title">
                        <h1>Riwayat Transaksi</h1>
                        <p>Riwayat transaksi penjualan</p>
                    </div>
                </div>
                
                <div class="page-content">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Riwayat Transaksi Penjualan</h3>
                            <div class="card-controls">
                                <input type="date" id="filterDate">
                                <button class="btn btn-sm btn-primary" onclick="filterByDate()">Filter</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>No. Nota</th>
                                            <th>Tanggal</th>
                                            <th>Pelanggan</th>
                                            <th>Total</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="salesHistoryBody">
                                        <tr><td colspan="5" class="text-center">Loading...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- Receipt Print Template (Hidden) -->
    <div id="receiptTemplate" style="display: none;">
        <!-- Template will be populated by JavaScript -->
    </div>

    <!-- JavaScript Files -->
    <script src="app.js"></script>
    <script src="stok-manager.js"></script>
    <script src="customer-manager.js"></script>
    <script src="dashboard.js"></script>
    <script src="receipt.js"></script>
</body>
</html>