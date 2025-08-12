<div class="row">
    <div class="col-md-5">
        <div class="mb-3">
            <div class="input-group w-auto">
                <input type="text" wire:model.live.debounce.300ms="cari" class="form-control" placeholder="Cari menu...">
                <span class="input-group-append">
                    <button type="button" class="btn btn-info">
                        <i class="fa-sharp fa-solid fa-magnifying-glass"></i>
                    </button>
                </span>
            </div>
        </div>
        @if($this->produks->isEmpty())
            <div class="alert alert-info">Tidak ada menu ditemukan.</div>
        @else
            @foreach ($this->produks as $produk)
                <div class="card mb-2">
                    <div class="card-body pt-3 pr-3 pl-3 pb-0">
                        <ul class="list-unstyled">
                            <li class="media p-0">
                                <img src="{{ asset($produk->getFoto()) }}" class="mr-3 img-fluid img-thumbnail"
                                    style="width: 64px; height: 64px; object-fit: cover;" alt="{{ $produk->nama }}">
                                <div class="media-body">
                                    <h6 class="mt-2 mb-0">{{ $produk->nama }}</h6>
                                    <small class="text-muted">Kategori: {{ $produk->kategori->nama ?? '-' }}</small>
                                </div>
                                <div class="ml-3 d-flex align-items-center">
                                    <div class="input-group input-group-sm" style="width: 120px;">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-secondary" type="button" wire:click="decrement({{ $produk->id }})" wire:loading.attr="disabled">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>
                                        <input type="text" class="form-control text-center" value="{{ $this->order[$produk->id] ?? 0 }}" readonly>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" wire:click="increment({{ $produk->id }})" wire:loading.attr="disabled">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header border-bottom-0 pb-0">
                <h5 class="card-title">Ringkasan Pesanan</h5>
            </div>
            <div class="card-body">
                <ul class="list-group mb-3">
                    @php
                        $orderedProduks = collect($this->produks)->filter(function($produk) {
                            return ($this->order[$produk->id] ?? 0) > 0;
                        });
                    @endphp
                    @if($orderedProduks->isEmpty())
                        <li class="list-group-item text-center text-muted">Belum ada pesanan</li>
                    @else
                        @foreach ($orderedProduks as $produk)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $produk->nama }}</strong><br>
                                    <small>Qty: {{ $this->order[$produk->id] }} x Rp{{ number_format($produk->harga, 0, ',', '.') }}</small>
                                </div>
                                <span>Rp{{ number_format($this->order[$produk->id] * $produk->harga, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    @endif
                </ul>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Total:</h6>
                    <h5 class="mb-0 text-success">Rp{{ number_format($this->total, 0, ',', '.') }}</h5>
                </div>
                <div class="text-right">
                    <a href="{{ route('kasir.pembayaran') }}" class="btn btn-success {{ $this->total == 0 ? 'disabled' : '' }}" data-title="Pembayaran" data-modal-size="modal-lg modal-dialog-centered" onclick="event.preventDefault(); loadModal(this);" wire:loading.attr="disabled">
                        <span wire:loading.remove>
                            <i class="fa fa-cash-register mr-1"></i> Bayar
                        </span>
                        <span wire:loading>
                            <i class="fa fa-spinner fa-spin mr-1"></i> Memproses...
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
