<x-pemilik-layout>
    <x-breadcrumb title="Dashboard">
        <li class="breadcrumb-item active">
            <p>Dashboard</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-widget title="Total Kasir" color="lightblue" icon="fa-cash-register" link="javascript:;">
            {{ $totalKasir }}
        </x-widget>

        <x-widget title="Total Menu" color="purple" icon="fa-box" link="javascript:;">
            {{ $totalProduk }}
        </x-widget>

        <x-widget title="Total Transaksi Hari Ini" color="maroon" icon="fa-receipt" link="{{ route('pemilik.laporan') }}">
            {{ $totalTransaksiHariIni }}
        </x-widget>

        <x-widget title="Pemasukan Transaksi Hari Ini" color="fuchsia" icon="fa-sack-dollar" link="{{ route('kasir.pesanan') }}">
            Rp{{ number_format($pemasukanTransaksiHariIni, 0, ',', '.') }},-
        </x-widget>

        <x-widget title="Pemasukan Transaksi Bulan Ini" color="indigo" icon="fa-calendar-alt" link="{{ route('kasir.pesanan') }}">
            Rp{{ number_format($pemasukanTransaksiBulanIni, 0, ',', '.') }},-
        </x-widget>

        <x-widget title="Pemasukan Transaksi Tahun Ini" color="primary" icon="fa-coins" link="{{ route('kasir.pesanan') }}">
            Rp{{ number_format($pemasukanTransaksiTahunIni, 0, ',', '.') }},-
        </x-widget>
    </x-content>
</x-pemilik-layout>
