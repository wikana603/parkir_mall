<!DOCTYPE html>
<html>
<head>
    <title>Struk Parkir - <?= APP_NAME ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            background-color: #f0f0f0;
        }
        .struk {
            width: 300px;
            margin: 0 auto;
            background: #fff;
            padding: 15px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 10px;
        }
        .content {
            margin: 10px 0;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .label {
            font-weight: bold;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .total {
            font-size: 14px;
            font-weight: bold;
            text-align: right;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        .actions {
            text-align: center;
            margin-top: 20px;
        }
        button {
            padding: 8px 16px;
            cursor: pointer;
            background: #333;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-family: Arial, sans-serif; /* Keep UI font for buttons */
            font-size: 12px;
        }
        button:hover {
            background: #555;
        }
        @media print {
            body { 
                background: none; 
                padding: 0;
            }
            .struk {
                box-shadow: none;
                width: 100%;
                margin: 0;
                padding: 0;
            }
            .no-print { 
                display: none; 
            }
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="header">
            <h2><?= APP_NAME ?></h2>
            <p>Bukti Pembayaran Parkir</p>
            <p><?= date('d/m/Y H:i') ?></p>
        </div>

        <div class="content">
            <div class="row">
                <span class="label">Tiket:</span>
                <span>#<?= $transaksi['id_transaksi'] ?></span>
            </div>
            <div class="divider"></div>
            <div class="row">
                <span class="label">Plat Nomor:</span>
                <span><?= htmlspecialchars($transaksi['plat_nomor']) ?></span>
            </div>
            <div class="row">
                <span class="label">Kendaraan:</span>
                <span><?= ucfirst($transaksi['jenis_kendaraan']) ?></span>
            </div>
            <div class="row">
                <span class="label">Area:</span>
                <span><?= htmlspecialchars($transaksi['nama_area']) ?></span>
            </div>
            <div class="divider"></div>
            <div class="row">
                <span class="label">Masuk:</span>
                <span><?= date('d/m/y H:i', strtotime($transaksi['waktu_masuk'])) ?></span>
            </div>
            <div class="row">
                <span class="label">Keluar:</span>
                <span><?= date('d/m/y H:i', strtotime($transaksi['waktu_keluar'])) ?></span>
            </div>
            <div class="row">
                <span class="label">Durasi:</span>
                <span><?= number_format($transaksi['durasi_jam'], 2) ?> Jam</span>
            </div>
        </div>

        <div class="divider"></div>

        <div class="row total">
            <span>TOTAL:</span>
            <span>Rp <?= number_format($transaksi['biaya_total'], 0, ',', '.') ?></span>
        </div>

        <div class="footer">
            <p>Terima Kasih Atas Kunjungan Anda</p>
            <p>Harap Simpan Struk Ini</p>
            <br>
            <p style="font-size: 8px;">Dibuat oleh Sistem Parkir Mall</p>
        </div>
    </div>

    <div class="actions no-print">
        <button onclick="window.print()">Cetak</button>
        <button onclick="window.close()" style="background: #ccc; color: #333; margin-left: 10px;">Tutup</button>
    </div>
</body>
</html>