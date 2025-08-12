<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Transaksi</title>

    <link rel="shortcut icon" href="/assets/img/icons/icon.png" type="image/x-icon">

    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900' type='text/css'>

    <link rel="stylesheet" href="/pdf/vendor/bootstrap/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="/assets/plugins/font-awesome/css/fontawesome.min.css" type="text/css">
    <link rel="stylesheet" href="/pdf/css/stylesheet.css" type="text/css">
</head>
<body>
    <div class="container-fluid invoice-container">
        <main>
            <div class="table-responsive">
                <table class="table table-bordered border border-secondary mb-0">
                    <tbody>
                        <tr>
                            <td colspan="2" class="bg-light text-center">
                                <h3 class="mb-0">Laporan Periode ({{ $date[0] }} - {{ $date[1] }})</h3>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="p-0">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr class="bg-light">
                                            <td class="col-1"><strong>Invoice</strong></td>
                                            <td class="col-1"><strong>Menu</strong></td>
                                            <td class="col-1"><strong>Tanggal</strong></td>
                                            <td class="col-1"><strong>Total</strong></td>
                                            <td class="col-1"><strong>Pembayaran</strong></td>
                                            <td class="col-1"><strong>Kembalian</strong></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @forelse ($laporan as $data)
                                            <tr>
                                                <td class="col-1">{{ $data->invoice }}</td>
                                                <td class="col-1">
                                                    <span class="m-0">
                                                        @foreach ($data->detail as $item)
                                                            <li>{{ $item->produk->nama }} (x{{ $item->jumlah }}) - Rp{{ number_format($item->subtotal, 0, ',', '.') }},-</li>
                                                        @endforeach
                                                    </span>
                                                </td>
                                                <td class="col-1">
                                                    <span class="m-0">{{ \Carbon\Carbon::parse($data->tanggal_transaksi)->translatedFormat('d F Y H:i') }}</span>
                                                </td>
                                                <td class="col-1">
                                                    <span class="m-0">Rp{{ number_format($data->total, 0, ',', '.') }},-</span>
                                                </td>
                                                <td class="col-1">
                                                    <span class="m-0">Rp{{ number_format($data->pembayaran->jumlah_pembayaran, 0, ',', '.') }},-</span>
                                                </td>
                                                <td class="col-1">
                                                    <span class="m-0">Rp{{ number_format($data->pembayaran->jumlah_pembayaran - $data->total, 0, ',', '.') }},-</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Anda tidak memiliki data dalam tabel ini</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3"></td>
                                            <td class="text-end">Total : </td>
                                            <td>Rp{{ number_format($total, 0, ',', '.') }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
        <footer class="text-center mt-4">
            <div class="btn-group btn-group-sm d-print-none">
                <a href="javascript:window.print()" class="btn btn-light border text-black-50 shadow-none">
                    <i class="fa-sharp fa-solid fa-print"></i> Print & Download
                </a>
            </div>
        </footer>
    </div>
</body>
</html>
