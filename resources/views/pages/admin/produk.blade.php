<x-admin-layout>
    <x-breadcrumb title="Produk">
        <li class="breadcrumb-item active">
            <p>Produk</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-card>
            <x-card-header title="Data Produk"></x-card-header>
            <x-card-body>
                <x-input-search route="{{ route('admin.produk') }}">
                    <x-button-add target="produkCreate"></x-button-add>
                </x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th width="1%">Aksi</th>
                        </tr>
                    @endslot
                    @if (count($produk) > 0)
                        @foreach ($produk as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $produk->firstItem() + $index }}</td>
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
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <x-button-edit target="produkEdit" id="{{ $data->id }}"></x-button-edit>
                                        <x-button-delete id="{{ $data->id }}" resource="admin/produk"></x-button-delete>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data produk</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$produk"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="produkCreate" title="Tambah Produk" size="modal-lg">
            <form method="POST" action="{{ route('admin.produkStore') }}" enctype="multipart/form-data" class="mb-2">
                @csrf
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_nama">Nama<span class="text-danger">*</span></label>
                            <input type="text" name="tambah_nama" id="tambah_nama" class="form-control" value="{{ old('tambah_nama') }}" placeholder="Nama" required>
                            @error('tambah_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tambah_kategori_id">Kategori<span class="text-danger">*</span></label>
                            <select name="tambah_kategori_id" id="tambah_kategori_id" class="form-control" required>
                                <option value="" disabled {{ old('tambah_kategori_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                                @foreach ($kategori as $item)
                                    <option value="{{ $item->id }}" {{ old('tambah_kategori_id') == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                                @endforeach
                            </select>
                            @error('tambah_kategori_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tambah_harga">Harga<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="text" name="tambah_harga" id="tambah_harga" class="form-control"value="{{ old('tambah_harga') }}" placeholder="Harga" maxlength="8" oninput="formatHargaSewa(this);" onblur="removeDotAndSave(this);" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">,-</span>
                                </div>
                            </div>
                            @error('tambah_harga') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_foto[]">Foto<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="tambah_foto[]" id="tambah_foto[]" class="custom-file-input" accept="image/*" multiple>
                                    <label class="custom-file-label" for="tambah_foto[]">Pilih file</label>
                                </div>
                            </div>
                            @error('tambah_foto[]') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_deskripsi">Deskripsi<span class="text-danger">*</span></label>
                            <textarea name="tambah_deskripsi" id="tambah_deskripsi" class="form-control" rows="3" placeholder="Deskripsi">{{ old('tambah_deskripsi') }}</textarea>
                            @error('tambah_deskripsi') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="produkEdit" title="Edit Produk" size="modal-lg">
            <form method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_nama">Nama<span class="text-danger">*</span></label>
                            <input type="text" name="edit_nama" id="edit_nama" class="form-control" value="{{ old('edit_nama') }}" placeholder="Nama" required>
                            @error('edit_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="edit_kategori_id">Kategori<span class="text-danger">*</span></label>
                            <select name="edit_kategori_id" id="edit_kategori_id" class="form-control" required>
                                <option value="" disabled {{ old('edit_kategori_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                                @foreach ($kategori as $item)
                                    <option value="{{ $item->id }}" {{ old('edit_kategori_id') == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                                @endforeach
                            </select>
                            @error('edit_kategori_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="edit_harga">Harga<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="text" name="edit_harga" id="edit_harga" class="form-control"value="{{ old('edit_harga') }}" placeholder="Jumlah Bayar" maxlength="8" oninput="formatHargaSewa(this);" onblur="removeDotAndSave(this);" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">,-</span>
                                </div>
                            </div>
                            @error('edit_harga') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_foto[]">Foto<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="edit_foto[]" id="edit_foto[]" class="custom-file-input" accept="image/*" multiple>
                                    <label class="custom-file-label" for="edit_foto[]">Pilih file</label>
                                </div>
                            </div>
                            @error('edit_foto[]') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_deskripsi">Deskripsi<span class="text-danger">*</span></label>
                            <textarea name="edit_deskripsi" id="edit_deskripsi" class="form-control" rows="3" placeholder="Deskripsi">{{ old('edit_deskripsi') }}</textarea>
                            @error('edit_deskripsi') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label>Foto Sebelumnya</label>
                            <div id="preview-foto"></div>
                        </div>
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>
    @endpush

    @push('script')
        <x-confirm-delete></x-confirm-delete>
        <x-file-browser></x-file-browser>

        <script>
            $('#produkEdit').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/produk/' + id + '/edit', function(data) {
                    var modal = $(this);
                    modal.find('#edit_kategori_id').val(data.kategori_id);
                    modal.find('#edit_nama').val(data.nama);
                    modal.find('#edit_harga').val(data.harga);
                    modal.find('#edit_deskripsi').val(data.deskripsi);

                    if (Array.isArray(data.foto)) {
                        var previewContainer = $('#preview-foto');
                        previewContainer.empty();

                        data.foto.forEach(function(foto) {
                            var imgUrl = '/storage/' + foto;
                            previewContainer.append(`
                                <img src="${imgUrl}" alt="Foto Kamar" width="300" class="img-fluid">
                            `);
                        });
                    }

                    modal.find('form').attr('action', '/admin/produk/' + id + '/update');
                }.bind(this));
            });
        </script>

        <script>
            function formatHargaSewa(input) {
                let value = input.value.replace(/[^0-9]/g, '');
                if (value) {
                    value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                }
                input.value = value;
            }

            function removeDotAndSave(input) {
                let rawValue = input.value.replace(/\./g, '');
                input.value = rawValue;
            }
        </script>
    @endpush
</x-admin-layout>
