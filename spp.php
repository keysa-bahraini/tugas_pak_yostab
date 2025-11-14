
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapan SPP - SMK Negeri 1 Sukawati</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 20px 0;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .school-name h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .school-name p {
            font-size: 14px;
            opacity: 0.9;
        }

        .logout-btn {
            background-color: #ff8c00;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
            float: right;
            margin-right: 30px;
            border: none;
            cursor: pointer;
        }
        
        .logout-btn a {
            text-decoration: none;
            color: white;
            font-weight: 500;
        }

        .logout-btn:hover {
            background-color: #e67e00;
        }
        
        main {
            padding: 30px 0;
        }
        
        .page-title {
            text-align: center;
            margin-bottom: 30px;
            color:#007bff;
        }
        
        .page-title h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .page-title p {
            color: #666;
        }
        
        /* Summary Cards */
        .summary-cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .card {
            flex: 1;
            min-width: 200px;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card i {
            font-size: 36px;
            margin-bottom: 15px;
            color: #007bff;
        }
        
        .card h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .card .number {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        
        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .filter-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        
        .filter-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        
        .filter-group select, .filter-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .filter-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #0056b3;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #545b62;
        }
        
        /* Table */
        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-paid {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-overdue {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 5px;
        }
        
        .action-btn.view {
            background-color: #17a2b8;
            color: white;
        }
        
        .action-btn.print {
            background-color: #6c757d;
            color: white;
        }
        
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        
        .pagination button {
            padding: 8px 15px;
            margin: 0 5px;
            border: 1px solid #ddd;
            background-color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .pagination button.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        
        footer {
            text-align: center;
            padding: 20px 0;
            color: #666;
            font-size: 14px;
            margin-top: 40px;
        }
        
        @media (max-width: 768px) {
            .summary-cards {
                flex-direction: column;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .logo-container {
                justify-content: center;
                margin-bottom: 15px;
            }
            
            th, td {
                padding: 12px 15px;
            }
            
            .filter-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header>
        <button type="submit" class="logout-btn"><a href="logout.php">Logout <i class="fas fa-sign-out-alt"></i></a></button>
        <div class="container">
            <div class="header-content">
                <div class="logo-container">
                    <img src="OIP-removebg-preview.png" width="70" alt="Logo SMK Negeri 1 Sukawati"><br>
                    <div class="school-name">
                        <h1>SMK NEGERI 1 SUKAWATI</h1>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <main class="container">
        <div class="page-title">
            <h2>Rekapan Pembayaran SPP</h2>
            <p>Data pembayaran SPP siswa SMK Negeri 1 Sukawati</p>
        </div>
        
        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="card">
                <i class="fas fa-users"></i>
                <h3>Total Siswa</h3>
                <div class="number">1,250</div>
            </div>
            <div class="card">
                <i class="fas fa-check-circle"></i>
                <h3>Sudah Bayar</h3>
                <div class="number">980</div>
            </div>
            <div class="card">
                <i class="fas fa-clock"></i>
                <h3>Belum Bayar</h3>
                <div class="number">270</div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group">
                    <label for="kelas">Kelas</label>
                    <select id="kelas">
                        <option value="">Semua Kelas</option>
                        <option value="X">Kelas X</option>
                        <option value="XI">Kelas XI</option>
                        <option value="XII">Kelas XII</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="jurusan">Jurusan</label>
                    <select id="jurusan">
                        <option value="">Semua Jurusan</option>
                        <option value="TKJ">TKJ</option>
                        <option value="RPL">RPL</option>
                        <option value="MM">Multimedia</option>
                        <option value="AK">Akuntansi</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="status">Status Pembayaran</label>
                    <select id="status">
                        <option value="">Semua Status</option>
                        <option value="paid">Sudah Bayar</option>
                        <option value="pending">Belum Bayar</option>
                        <option value="overdue">Terlambat</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="bulan">Bulan</label>
                    <select id="bulan">
                        <option value="">Semua Bulan</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
            </div>
            <div class="filter-actions">
                <button class="btn btn-primary">Terapkan Filter</button>
                <button class="btn btn-secondary">Reset</button>
            </div>
        </div>