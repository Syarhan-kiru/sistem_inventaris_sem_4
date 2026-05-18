<div class="modal fade" id="modaltambah" tabindex="-1" data-backdrop="static" data-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-whitesmoke">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Data Barang</h5>
            </div>
            <form method="POST" action="{{ url('barang/simpan') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Kode Barang</label>
                        <div class="col-9">
                            <input type="text" name="kode" id="kode" class="form-control" value="{{ old('kode') }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Nama Barang</label>
                        <div class="col-9">
                            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Satuan</label>
                        <div class="col-9">
                            <select name="satuan" id="satuan" class="form-control" value="{{ old('satuan') }}">
                                <option value="">Silakan Pilih</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Kotak">Kotak</option>
                                <option value="Botol">Botol</option>
                                <option value="Kantong">Kantong</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Harga Barang</label>
                        <div class="col-9">
                            <input type="text" name="harga" id="harga" class="form-control" value="{{ old('harga') }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Stock</label>
                        <div class="col-9">
                            <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock') }}">
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times-circle"></i> Close
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>