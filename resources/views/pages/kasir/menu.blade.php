<x-kasir-layout>
    <x-breadcrumb title="Menu">
        <li class="breadcrumb-item active">
            <p>Menu</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-card>
            <x-card-header title="Data Menu"></x-card-header>
            <x-card-body>
                <x-input-search route="{{ route('kasir.menu') }}"></x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                        </tr>
                    @endslot
                    @if (count($menu) > 0)
                        @foreach ($menu as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $menu->firstItem() + $index }}</td>
                                <td class="align-middle">
                                    <ul class="products-list product-list-in-card pl-2 pr-2">
                                        <li class="item">
                                            <div class="product-img">
                                                <img src="{{ asset($data->getFoto()) }}" alt="Foto" class="img-size-50">
                                            </div>
                                            <div class="product-info">
                                                <a href="javascript:void(0)" class="product-title">{{ ucwords($data->nama) }}</a>
                                                <span class="product-description">
                                                    {{ ucwords($data->kategori->nama) }}
                                                </span>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">Rp{{ number_format($data->harga, 0, ',', '.') }},-</td>
                                <td class="align-middle">
                                    <ul class="list-unstyled">
                                        @foreach (explode("\n", $data->deskripsi) as $item)
                                            <li>{{ ucwords($item) }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data menu</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$menu"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>
</x-kasir-layout>
