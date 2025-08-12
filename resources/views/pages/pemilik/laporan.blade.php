<x-pemilik-layout>
    <x-breadcrumb title="Laporan">
        <li class="breadcrumb-item active">
            <p>Laporan</p>
        </li>
    </x-breadcrumb>
    <x-content>
            <x-card>
                <x-card-header title="Data Laporan"></x-card-header>
                <x-card-body>
                    <x-date-search route="pemilik.laporan"></x-date-search>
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
                            </tr>
                        @endslot
                        @forelse( $laporan as $i => $data)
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
                                <td class="align-middle">Rp{{ number_format($data->pembayaran->jumlah_pembayaran - $data->total, 0, ',', '.') }},-</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Tidak ada data laporan</td>
                            </tr>
                        @endforelse
                    </x-table>
                </x-card-body>
            </x-card>
    </x-content>

    @push('script')
        <x-export-pdf url="pemilik"></x-export-pdf>
    @endpush
</x-pemilik-layout>
