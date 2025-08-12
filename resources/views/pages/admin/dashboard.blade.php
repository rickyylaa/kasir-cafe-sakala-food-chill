<x-admin-layout>
    <x-breadcrumb title="Dashboard">
        <li class="breadcrumb-item active">
            <p>Dashboard</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-widget title="Total Pemilik" color="indigo" icon="fa-user-tie" link="{{ route('admin.pemilik') }}">
            {{ $totalPemilik }}
        </x-widget>

        <x-widget title="Total Kasir" color="lightblue" icon="fa-cash-register" link="{{ route('admin.kasir') }}">
            {{ $totalKasir }}
        </x-widget>

        <x-widget title="Total Kategori" color="maroon" icon="fa-tags" link="{{ route('admin.kategori') }}">
            {{ $totalKategori }}
        </x-widget>

        <x-widget title="Total Menu" color="purple" icon="fa-box" link="{{ route('admin.produk') }}">
            {{ $totalProduk }}
        </x-widget>
    </x-content>
</x-admin-layout>
