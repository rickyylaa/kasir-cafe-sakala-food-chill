<?php

namespace App\Livewire;

use App\Models\Produk;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class Pesanan extends Component
{
    public $order = [];
    public $cari = '';

    protected $listeners = ['refreshCart' => 'mount'];

    public function mount()
    {
        $cart = session()->get('cart', []);
        foreach ($cart as $item) {
            $this->order[$item['produk_id']] = $item['quantity'];
        }

        // Inisialisasi order untuk semua produk
        foreach ($this->produks as $produk) {
            if (!isset($this->order[$produk->id])) {
                $this->order[$produk->id] = 0;
            }
        }
    }

    #[Computed]
    public function produks()
    {
        $query = Produk::with('kategori');

        if ($this->cari) {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->cari . '%')
                    ->orWhereHas('kategori', function ($q) {
                        $q->where('nama', 'like', '%' . $this->cari . '%');
                    });
            });
        }

        return $query->get();
    }

    public function updated($property)
    {
        if ($property === 'cari') {
            // Reset order untuk produk yang tidak lagi ditampilkan
            $currentProdukIds = $this->produks->pluck('id')->toArray();

            foreach ($this->order as $produkId => $quantity) {
                if (!in_array($produkId, $currentProdukIds)) {
                    unset($this->order[$produkId]);
                }
            }

            // Tambahkan order untuk produk baru yang ditampilkan
            foreach ($this->produks as $produk) {
                if (!isset($this->order[$produk->id])) {
                    $this->order[$produk->id] = 0;
                }
            }
        }

        if (str_starts_with($property, 'order.')) {
            $this->updateCart();
        }
    }

    protected function updateCart()
    {
        $cart = collect($this->produks)
            ->filter(fn($produk) => ($this->order[$produk->id] ?? 0) > 0)
            ->map(fn($produk) => [
                'produk_id' => $produk->id,
                'quantity' => $this->order[$produk->id],
                'price' => $produk->harga,
                'nama' => $produk->nama
            ])->values()->toArray();

        session()->put('cart', $cart);
    }

    #[Computed]
    public function total()
    {
        return collect($this->produks)->reduce(function ($carry, $produk) {
            return $carry + (($this->order[$produk->id] ?? 0) * $produk->harga);
        }, 0);
    }

    public function increment($produkId)
    {
        $this->order[$produkId] = ($this->order[$produkId] ?? 0) + 1;
        $this->updateCart();
    }

    public function decrement($produkId)
    {
        if (($this->order[$produkId] ?? 0) > 0) {
            $this->order[$produkId] -= 1;
            $this->updateCart();
        }
    }

    public function render()
    {
        return view('livewire.pesanan');
    }
}
