<div>
    <div class="row mb-2">
        <div class="col-md-6">
            <label>Total Pembayaran<span class="text-danger">*</span></label>
            <input type="text" class="form-control" value="Rp{{ number_format($total, 0, ',', '.') }}" readonly>
        </div>
        <div class="col-md-6">
            <label for="metode_pembayaran">Metode Pembayaran<span class="text-danger">*</span></label>
            <select wire:model="metode_pembayaran" id="metode_pembayaran" class="form-control">
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer</option>
                <option value="qris">QRIS</option>
            </select>
            @error('metode_pembayaran') <p class="text-danger small">{{ $message }}</p> @enderror
        </div>
        <div class="col-md-6 mt-3">
            <label for="display_jumlah">Jumlah Pembayaran<span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                </div>
                <input type="text" wire:model.live="display_jumlah" id="display_jumlah" class="form-control" placeholder="Jumlah Pembayaran">
                <div class="input-group-append">
                    <span class="input-group-text">,-</span>
                </div>
            </div>
            @error('jumlah_pembayaran') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        <div class="col-md-6 mt-3">
            <label for="pelanggan">Pelanggan</label>
            <input type="text" wire:model="pelanggan" id="pelanggan" class="form-control" placeholder="Pelanggan">
            @error('pelanggan') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        <div class="col-md-6 mt-3">
            <div class="alert alert-info">
                Kembalian: Rp{{ number_format($kembalian, 0, ',', '.') }}
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end mt-3">
        <button type="button" class="btn btn-default mr-2" data-dismiss="modal">Batal</button>
        <button type="button" wire:click="pembayaranStore" class="btn btn-primary">
            <span wire:loading.remove>Bayar</span>
            <span wire:loading>
                <i class="fa fa-spinner fa-spin"></i> Memproses...
            </span>
        </button>
    </div>

    <script>
        window.addEventListener('payment-success', event => {
            $('#ajaxModal').modal('hide');

            const printUrl = event.detail[0].print_url;
            if (printUrl) {
                window.open(printUrl, '_blank');
            }
            window.location.reload();
        });

        window.addEventListener('payment-failed', event => {
            alert(event.detail.message);
        });
    </script>
</div>
