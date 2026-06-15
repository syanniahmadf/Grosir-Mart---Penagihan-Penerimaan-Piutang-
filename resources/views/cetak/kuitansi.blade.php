<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi Pembayaran - {{ $pembayaran->no_kuitansi }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
            font-size: 14px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            background: #fff;
        }
        .header-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .brand {
            font-size: 24px;
            font-weight: bold;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .title {
            font-size: 20px;
            text-align: right;
            font-weight: bold;
            color: #4b5563;
        }
        .info-table {
            width: 100%;
            margin-bottom: 40px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 8px 0;
            vertical-align: top;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 50px;
        }
        .details-table th {
            background: #f3f4f6;
            color: #1f2937;
            font-weight: bold;
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #e5e7eb;
        }
        .details-table td {
            padding: 12px;
            border-bottom: 1px solid #f3f4f6;
        }
        .total-row td {
            font-weight: bold;
            background: #f9fafb;
            border-top: 2px solid #e5e7eb;
        }
        .footer-section {
            margin-top: 60px;
            width: 100%;
        }
        .signature-space {
            text-align: right;
            padding-right: 40px;
        }
        .signature-line {
            margin-top: 70px;
            display: inline-block;
            border-bottom: 1px solid #333;
            width: 200px;
            text-align: center;
        }
        @media print {
            body { padding: 0; }
            .invoice-box { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body onload="window.print();">

<div class="invoice-box">
    <table class="header-table">
        <tr>
            <td class="brand">GROSIR <span style="color:#d97706;">MART</span></td>
            <td class="title">KUITANSI PEMBAYARAN</td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td style="width: 15%;"><strong>No. Kuitansi</strong></td>
            <td style="width: 35%;">: {{ $pembayaran->no_kuitansi }}</td>
            <td style="width: 15%;"><strong>Kepada Yth.</strong></td>
            <td style="width: 35%;">: {{ $pembayaran->piutang->konsumen->nama_konsumen }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Bayar</strong></td>
            <td>: {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d F Y') }}</td>
            <td><strong>No. Invoice</strong></td>
            <td>: {{ $pembayaran->piutang->no_invoice }}</td>
        </tr>
        <tr>
            <td><strong>Metode</strong></td>
            <td>: {{ $pembayaran->metode_pembayaran }}</td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <table class="details-table">
        <thead>
            <tr>
                <th>Deskripsi Transaksi</th>
                <th style="text-align: right;">Jumlah Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    Pembayaran Cicilan / Pelunasan Piutang Dagang <br>
                    <small style="color: #6b7280;">Catatan: {{ $pembayaran->keterangan ?? '-' }}</small>
                </td>
                <td style="text-align: right; font-size: 16px; font-weight: 500;">
                    Rp {{ number_format($pembayaran->nominal_bayar, 0, ',', '.') }}
                </td>
            </tr>
            <tr class="total-row">
                <td style="text-align: right;">Total Dibayar:</td>
                <td style="text-align: right; color: #d97706; font-size: 16px;">
                    Rp {{ number_format($pembayaran->nominal_bayar, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <table class="footer-section">
        <tr>
            <td>
                <small style="color: #9ca3af;">* Bukti pembayaran ini sah dan diterbitkan secara elektronik oleh sistem.</small>
            </td>
            <td class="signature-space">
                <p>Kasir Operator,</p>
                <div class="signature-line"></div>
                <p style="margin-top: 5px; font-size: 12px; color: #4b5563;">GROSIR MART</p>
            </td>
        </tr>
    </table>
</div>

</body>
</html>