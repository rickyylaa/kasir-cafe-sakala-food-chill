<x-admin-layout>
    <x-breadcrumb title="Kasir">
        <li class="breadcrumb-item active">
            <p>Kasir</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-card>
            <x-card-header title="Data Kasir"></x-card-header>
            <x-card-body>
                <x-input-search route="{{ route('admin.kasir') }}">
                    <x-button-add target="kasirCreate"></x-button-add>
                </x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Kasir</th>
                            <th>Telpon</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th width="1%">Aksi</th>
                        </tr>
                    @endslot
                    @if (count($kasir) > 0)
                        @foreach ($kasir as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $kasir->firstItem() + $index }}</td>
                                <td class="align-middle">
                                    <img src="{{ asset($data->getFoto()) }}" alt="avatar" class="img-circle img-size-50 mr-2">
                                    {{ $data->nama }}
                                </td>
                                <td class="align-middle">
                                    <a href="https://wa.me/{{ $data->getNoHp() }}" target="_blank" class="text-info">
                                        {{ $data->getNoHp() }}
                                    </a>
                                </td>
                                <td class="align-middle">{{ str_replace(' ', '-', ucwords(str_replace('-', ' ', $data->jenis_kelamin))) }}</td>
                                <td class="align-middle">{{ $data->alamat }}</td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <x-button-edit target="kasirEdit" id="{{ $data->id }}"></x-button-edit>
                                        <x-button-delete id="{{ $data->id }}" resource="admin/kasir"></x-button-delete>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data kasir</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$kasir"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="kasirCreate" title="Tambah Kasir" size="modal-lg">
            <form method="POST" action="{{ route('admin.kasirStore') }}" enctype="multipart/form-data" class="mb-2">
                @csrf
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_nama">Nama<span class="text-danger">*</span></label>
                            <input type="text" name="tambah_nama" id="tambah_nama" class="form-control" value="{{ old('tambah_nama') }}" placeholder="Nama" required>
                            @error('tambah_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_no_hp">No HP<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">+62</span>
                                </div>
                                <input type="text" name="tambah_no_hp" id="tambah_no_hp" class="form-control" value="{{ old('tambah_no_hp') }}" placeholder="Contoh: 81234****" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" required>
                            </div>
                            @error('tambah_no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_jenis_kelamin">Jenis Kelamin<span class="text-danger">*</span></label>
                            <select name="tambah_jenis_kelamin" id="tambah_jenis_kelamin" class="form-control" required>
                                <option value="laki-laki" {{ old('tambah_jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="perempuan" {{ old('tambah_jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('tambah_jenis_kelamin') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_foto">Foto</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="tambah_foto" id="tambah_foto" class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label" for="tambah_foto">Pilih file</label>
                                </div>
                            </div>
                            @error('tambah_foto') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_alamat">Alamat</label>
                            <textarea name="tambah_alamat" id="tambah_alamat" class="form-control" rows="3" placeholder="Alamat">{{ old('tambah_alamat') }}</textarea>
                            @error('tambah_alamat') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="kasirEdit" title="Edit Kasir" size="modal-lg">
            <form method="POST" enctype="multipart/form-data">
                @csrf @method('PUT') <input type="hidden" name="user_id" id="user_id" value="{{ old('user_id') }}" class="mb-2">
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_username">Username<span class="text-danger">*</span></label>
                            <input type="text" name="edit_username" id="edit_username" class="form-control" value="{{ old('edit_username') }}" placeholder="Username" required>
                            @error('edit_username') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="edit_password">Password Baru<span class="text-danger">*</span></label>
                            <input type="password" name="edit_password" id="edit_password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                            @error('edit_password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="edit_password_confirmation">Konfirmasi Password Baru<span class="text-danger">*</span></label>
                            <input type="password" name="edit_password_confirmation" id="edit_password_confirmation" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                            @error('edit_password_confirmation') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <caption> <hr> </caption>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_nama">Nama<span class="text-danger">*</span></label>
                            <input type="text" name="edit_nama" id="edit_nama" class="form-control" value="{{ old('edit_nama') }}" placeholder="Nama" required>
                            @error('edit_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_no_hp">No HP<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">+62</span>
                                </div>
                                <input type="text" name="edit_no_hp" id="edit_no_hp" class="form-control" value="{{ old('edit_no_hp') }}"
                                    placeholder="Contoh: 81234****" maxlength="15"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" required>
                            </div>
                            @error('edit_no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_jenis_kelamin">Jenis Kelamin<span class="text-danger">*</span></label>
                            <select name="edit_jenis_kelamin" id="edit_jenis_kelamin" class="form-control" required>
                                <option value="laki-laki" {{ old('edit_jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="perempuan" {{ old('edit_jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('edit_jenis_kelamin') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_foto">Foto</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="edit_foto" id="edit_foto" class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label" for="edit_foto">Pilih file</label>
                                </div>
                            </div>
                            @error('edit_foto') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_alamat">Alamat</label>
                            <textarea name="edit_alamat" id="edit_alamat" class="form-control" rows="3" placeholder="Alamat">{{ old('edit_alamat') }}</textarea>
                            @error('edit_alamat') <span class="text-danger small">{{ $message }}</span> @enderror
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
            $('#kasirEdit').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/kasir/' + id + '/edit', function(data) {
                    var modal = $(this);
                    modal.find('#user_id').val(data.user_id);
                    modal.find('#edit_username').val(data.user.username);
                    modal.find('#edit_nama').val(data.nama);
                    modal.find('#edit_no_hp').val(data.no_hp);
                    modal.find('#edit_jenis_kelamin').val(data.jenis_kelamin);
                    modal.find('#edit_alamat').val(data.alamat);

                    var previewContainer = modal.find('#preview-foto');
                    previewContainer.empty();
                    if (data.foto) {
                        var imgUrl = '/storage/' + data.foto;
                        previewContainer.append(`
                            <img src="${imgUrl}" alt="avatar" width="300" class="img-fluid">
                        `);
                    }

                    modal.find('form').attr('action', '/admin/kasir/' + id + '/update');
                }.bind(this));
            });
        </script>
    @endpush
</x-admin-layout>
