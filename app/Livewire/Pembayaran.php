<?php

namespace App\Livewire;

use App\Models\Produk;
use Livewire\Component;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use App\Models\Pembayaran as PembayaranModel;

class Pembayaran extends Component
{
    #[Layout('components.blank')]

    public $total = 0;
    public $metode_pembayaran = 'tunai';
    public $jumlah_pembayaran = 0;
    public $display_jumlah = '';
    public $pelanggan = '';
    public $kembalian = 0;
    public $cart = [];

    public function mount()
    {
        $this->cart = session()->get('cart', []);

        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang belanja kosong');
            $this->redirect(route('kasir.pesanan'));
            return;
        }

        $this->total = collect($this->cart)->sum(function ($item) {
            return $item['quantity'] * $item['price'];
        });
    }

    public function updatedDisplayJumlah($value)
    {
        $numericValue = preg_replace('/[^0-9]/', '', $value);

        if (!is_numeric($numericValue)) {
            $this->display_jumlah = '';
            return;
        }

        $this->jumlah_pembayaran = (int)$numericValue;
        $this->display_jumlah = $numericValue ? number_format($numericValue, 0, ',', '.') : '';
        $this->kembalian = max(0, $this->jumlah_pembayaran - $this->total);
    }

    public function pembayaranStore()
    {
        $this->validate([
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
            'jumlah_pembayaran' => 'required|numeric|min:' . $this->total,
            'pelanggan' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $transaksi = Transaksi::create([
                'invoice' => 'INV-' . now()->format('YmdHis'),
                'kasir_id' => AuthKasir()->id,
                'tanggal_transaksi' => now(),
                'total' => $this->total
            ]);

            foreach ($this->cart as $item) {
                $produk = Produk::find($item['produk_id']);

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $item['produk_id'],
                    'jumlah' => $item['quantity'],
                    'harga_satuan' => $produk->harga,
                    'subtotal' => $item['quantity'] * $produk->harga
                ]);
            }

            $kembalian = 0;
            if ($this->jumlah_pembayaran > $this->total) {
                $kembalian = $this->jumlah_pembayaran - $this->total;
            }

            PembayaranModel::create([
                'transaksi_id' => $transaksi->id,
                'metode_pembayaran' => $this->metode_pembayaran,
                'tanggal_pembayaran' => now(),
                'jumlah_pembayaran' => $this->jumlah_pembayaran,
                'kembalian' => $kembalian,
                'pelanggan' => $this->pelanggan
            ]);

            DB::commit();

            $this->resetExcept('total');
            session()->forget('cart');

            toastr()->success('Pembayaran berhasil!');

            $this->dispatch('payment-success', [
                'print_url' => route('kasir.struk', $transaksi->invoice)
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function render()
    {
        return view('livewire.pembayaran');
    }
}
