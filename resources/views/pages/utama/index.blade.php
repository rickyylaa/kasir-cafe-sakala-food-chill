<x-utama-layout>
    <section id="menu" class="menu section py-5">
        <div class="container">
            <div class="section-title mb-2 pb-2">
                <h2>Menu</h2>
                <p>Silakan pilih makanan dan minuman favorit Anda!</p>
            </div>
            @foreach($kategori as $item)
                <h2 class="mb-3">{{ $item->nama }}</h2>
                @if($item->produk->count())
                    <div class="row mb-4">
                        @foreach($item->produk as $data)
                            <div class="col-md-4">
                                <div class="list-group-item p-0 mb-3 border rounded">
                                    <div class="d-flex">
                                        <img src="{{ asset($data->getFoto()) }}" alt="{{ $data->nama }}" style="width: 150px; height: 150px; object-fit: cover;" class="rounded-start">
                                        <div class="flex-grow-1 p-3">
                                            <h5 class="mb-1 fs-4">{{ $data->nama }}</h5>
                                            <p class="mb-1 fs-6">{{ $data->deskripsi }}</p>
                                            <p class="fw-bold fs-5 mb-0">Rp {{ number_format($data->harga, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                @foreach($item->subkategori as $sub)
                    <h3 class="mb-3">{{ $sub->nama }}</h3>
                    @if($sub->produk->count())
                        <div class="row mb-4">
                            @foreach($sub->produk as $data)
                                <div class="col-md-4">
                                    <div class="list-group-item p-0 mb-3 border rounded">
                                        <div class="d-flex">
                                            <img src="{{ asset($data->getFoto()) }}" alt="{{ $data->nama }}" style="width: 150px; height: 150px; object-fit: cover;" class="rounded-start">
                                            <div class="flex-grow-1 p-3">
                                                <h5 class="mb-1 fs-4">{{ $data->nama }}</h5>
                                                <p class="mb-1 fs-6">{{ $data->deskripsi }}</p>
                                                <p class="fw-bold fs-5 mb-0">Rp {{ number_format($data->harga, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            @endforeach
        </div>
    </section>
</x-utama-layout>
