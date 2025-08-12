<x-kasir-layout>
    <x-breadcrumb title="Riwayat">
        <li class="breadcrumb-item active">
            <p>Riwayat</p>
        </li>
    </x-breadcrumb>
    <x-content>
            <x-card>
                <x-card-header title="Data Riwayat"></x-card-header>
                <x-card-body>
                    <x-table>
                        @slot('thead')
                            <tr>
                                <th width="1%">#</th>
                                <th width="1%">Invoice</th>
                                <th>Menu</th>
                                <th width="1%">Tanggal</th>
                                <th width="1%">Total</th>
                                <th width="1%">Pembayaran</th>
                                <th width="1%">Kembalian</th>
                                <th width="1%">Aksi</th>
                            </tr>
                        @endslot
                        @forelse( $riwayat as $i => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $i + 1 }}</td>
                                <td class="align-middle">{{ $data->invoice }}</td>
                                <td class="align-middle">
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($data->detail as $item)
                                            <li>{{ $item->produk->nama }} (x{{ $item->jumlah }}) - Rp{{ number_format($item->subtotal, 0, ',', '.') }},-</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="align-middle">{{ \Carbon\Carbon::parse($data->tanggal_transaksi)->translatedFormat('d F Y H:i') }}</td>
                                <td class="align-middle">Rp{{ number_format($data->total, 0, ',', '.') }},-</td>
                                <td class="align-middle">Rp{{ number_format($data->pembayaran->jumlah_pembayaran, 0, ',', '.') }},-</td>
                                <td class="align-middle">Rp{{ number_format($data->pembayaran->kembalian, 0, ',', '.') }},-</td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <x-button-receipt route="{{ route('kasir.struk', $data->invoice) }}"></x-button-receipt>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Tidak ada data riwayat</td>
                            </tr>
                        @endforelse
                    </x-table>
                </x-card-body>
            </x-card>
    </x-content>
</x-kasir-layout>
