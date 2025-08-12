<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - {{ $transaksi->invoice }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 5px;
            font-size: 14px;
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
        }
        .header {
            text-align: center;
            margin-bottom: 5px;
        }
        .title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 3px;
        }
        .address {
            font-size: 12px;
            margin-bottom: 2px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .footer {
            margin-top: 10px;
            font-size: 11px;
            text-align: center;
            line-height: 1.3;
        }
        .item-name {
            width: 60%;
        }
        .small {
            font-size: 0.6rem;
        }
        .item-qty {
            width: 15%;
            text-align: right;
        }
        .item-price {
            width: 25%;
            text-align: right;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <div class="title">Cafe Sakala Food Chill</div>
        <div class="address">Jl. Contoh No. 123, Kota Anda</div>
        <div class="address">Telp: 08123456789</div>
    </div>

    <div class="divider"></div>

    <div>
        <table>
            <tr>
                <td>No. Invoice:</td>
                <td class="text-right">{{ $transaksi->invoice }}</td>
            </tr>
            <tr>
                <td>Tanggal:</td>
                <td class="text-right">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('Y-m-d') }}</td>
            </tr>
            <tr>
                <td>Kasir:</td>
                <td class="text-right">{{ $transaksi->kasir->nama }}</td>
            </tr>
        </table>
    </div>
    <div class="divider"></div>
    <table>
        @foreach($transaksi->detail as $item)
        <tr>
            <td class="item-name">{{ $item->produk->nama }}</td>
            <td class="item-qty">{{ $item->jumlah }}x</td>
            <td class="item-price">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td class="item-price">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td><strong>Total:</strong></td>
            <td class="text-right"><strong>Rp{{ number_format($transaksi->total, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Metode:</td>
            <td class="text-right">{{ ucfirst($transaksi->pembayaran->metode_pembayaran) }}</td>
        </tr>
        <tr>
            <td>Bayar:</td>
            <td class="text-right">Rp{{ number_format($transaksi->pembayaran->jumlah_pembayaran, 0, ',', '.') }}</td>
        </tr>
        @if($transaksi->pembayaran->metode_pembayaran == 'tunai')
        <tr>
            <td>Kembali:</td>
            <td class="text-right">Rp{{ number_format($transaksi->pembayaran->kembalian, 0, ',', '.') }}</td>
        </tr>
        @endif
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Pelanggan:</td>
            <td class="text-right">{{ $transaksi->pembayaran->pelanggan }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="footer">
        Terima kasih telah berbelanja<br>
        Barang yang sudah dibeli tidak dapat ditukar/dikembalikan<br><br>
        {{ now()->translatedFormat('l, d F Y H:i') }}
    </div>
</body>
</html>
