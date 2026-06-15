<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tagihan - {{ $piutang->no_invoice }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1f2937;
            margin: 0;
            padding: 20px;
            font-size: 14px;
            background-color: #f9fafb;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 40px;
            background: #ffffff;
            border-top: 8px solid #0f172a; /* Dark Blue/Black accent */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 40px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
        }
        .brand-section {
            display: table-cell;
            vertical-align: middle;
        }
        .brand {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 2px;
        }
        .brand-accent {
            color: #d97706; /* Gold/Amber accent */
        }
        .document-title {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
            font-size: 22px;
            font-weight: bold;
            color: #4b5563;
            letter-spacing: 1px;
        }
        .customer-info {
            margin-bottom: 40px;
            line-height: 1.6;
        }
        .table-rincian {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        .table-rincian th {
            background-color: #0f172a;
            color: #ffffff;
            padding: 12px;
            text-align: left;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        .table-rincian td {
            padding: 15px 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        .highlight-row td {
            background-color: #fffbeb; /* Light gold background */
            font-weight: bold;
            border-bottom: 2px solid #d97706;
        }
        .footer-note {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 50px;
        }
        .signature-area {
            text-align: right;
            padding-right: 20px;
        }
        .signature-line {
            display: inline-block;
            width: 200px;
            border-bottom: 1px solid #0f172a;
            margin-top: 60px;
        }
        @media print {
            body { background-color: #ffffff; padding: 0; }
            .invoice-box { box-shadow: none; border-top: 8px solid #0f172a; padding: 0; }
        }
    </style>
</head>
<body onload="window.print();">

<div class="invoice-box">
    <div class="header">
        <div class="brand-section">
            <div class="brand">GROSIR <span class="brand-accent">MART</span></div>
            <div style="font-size: 12px; color: #6b7280; margin-top: 5px;">PENAGIHAN & PENERIMAAN PIUTANG</div>
        </div>
        <div class="document-title">SURAT TAGIHAN</div>
    </div>

    <div class="customer-info">
        <strong>Tanggal Terbit:</strong> {{ date('d F Y') }}<br>
        <strong>Jatuh Tempo:</strong> <span style="color: #dc2626; font-weight: bold;">{{ \Carbon\Carbon::parse($piutang->tanggal_jatuh_tempo)->format('d F Y') }}</span><br><br>
        <strong>Kepada Yth,</strong><br>
        <span style="font-size: 18px; font-weight: bold; color: #0f172a;">{{ $piutang->konsumen->nama_konsumen }}</span><br>
        Di Tempat
    </div>

    <p style="margin-bottom: 20px; line-height: 1.6;">
        Melalui surat ini, kami memberitahukan bahwa terdapat rincian tagihan piutang atas nama Bapak/Ibu yang belum terselesaikan. Berikut adalah rincian data tagihan tersebut:
    </p>

    <table class="table-rincian">
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Status</th>
                <th style="text-align: right;">Total Piutang</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>{{ $piutang->no_invoice }}</strong></td>
                <td>{{ $piutang->status }}</td>
                <td style="text-align: right;">Rp {{ number_format($piutang->total_piutang, 0, ',', '.') }}</td>
            </tr>
            <tr class="highlight-row">
                <td colspan="2" style="text-align: right;"><strong>Sisa Pembayaran yang Harus Dilunasi :</strong></td>
                <td style="text-align: right; font-size: 16px; color: #d97706;">
                    Rp {{ number_format($piutang->sisa_piutang, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer-note">
        <strong>Catatan:</strong><br>
        Mohon untuk segera melakukan pelunasan sebelum atau pada tanggal jatuh tempo yang telah disepakati. Pembayaran dapat dilakukan secara tunai ke kasir atau melalui transfer bank ke rekening resmi kami. Jika pembayaran sudah dilakukan, mohon abaikan surat tagihan ini.
    </div>

    <div class="signature-area">
        <p>Hormat Kami,</p>
        <div class="signature-line"></div>
        <p style="margin-top: 8px; font-weight: bold; color: #0f172a;">GROSIR MART</p>
    </div>
</div>

</body>
</html>