<x-kasir-layout>
    <x-breadcrumb title="Dashboard">
        <li class="breadcrumb-item active">
            <p>Dashboard</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-widget title="Total Menu" color="purple" icon="fa-box" link="{{ route('kasir.menu') }}">
            {{ $totalProduk }}
        </x-widget>

        <x-widget title="Total Transaksi Hari Ini" color="maroon" icon="fa-receipt" link="{{ route('kasir.pesanan') }}">
            {{ $totalTransaksiHariIni }}
        </x-widget>

        <x-widget title="Pemasukan Hari Ini" color="fuchsia" icon="fa-sack-dollar" link="{{ route('kasir.pesanan') }}">
            Rp{{ number_format($pemasukanTransaksiHariIni, 0, ',', '.') }},-
        </x-widget>

        <x-widget title="Pemasukan Bulan Ini" color="indigo" icon="fa-calendar-alt" link="{{ route('kasir.pesanan') }}">
            Rp{{ number_format($pemasukanTransaksiBulanIni, 0, ',', '.') }},-
        </x-widget>

        <x-widget title="Pemasukan Tahun Ini" color="primary" icon="fa-coins" link="{{ route('kasir.pesanan') }}">
            Rp{{ number_format($pemasukanTransaksiTahunIni, 0, ',', '.') }},-
        </x-widget>
    </x-content>
</x-kasir-layout>
