<x-kasir-layout>
    <x-breadcrumb title="Pesanan">
        <li class="breadcrumb-item active">
            <p>Pesanan</p>
        </li>
    </x-breadcrumb>

    <x-content-livewire>
        @livewire('pesanan')
    </x-content-livewire>

    @push('script')
        <script>
            function moneyMask(value) {
                let num = value.replace(/\D/g, '');
                return num === '' ? '' : new Intl.NumberFormat('id-ID').format(num);
            }
        </script>
    @endpush
</x-kasir-layout>
