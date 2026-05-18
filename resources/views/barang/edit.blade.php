<div class="modal fade" id="modaledit" tabindex="-1" data-backdrop="static" data-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-whitesmoke">
                <h5 class="modal-title" id="exampleModalLabel">Edit Data Barang</h5>
            </div>
            <form method="POST" action="{{ url('barang/update') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Kode Barang</label>
                        <div class="col-9">
                            <input type="text" name="kode" id="kode" class="form-control" value="{{ $barang->kode_barang }}" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Nama Barang</label>
                        <div class="col-9">
                            <input type="text" name="nama" id="nama" class="form-control" value="{{ $barang->nama_barang }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Satuan</label>
                        <div class="col-9">
                            <select name="satuan" id="satuan" class="form-control">
                                <option value="">-Silakan Pilih-</option>
                                @foreach(['Pcs', 'Kotak', 'Botol', 'Kantong'] as $satuan)
                                    <option value="{{ $satuan }}" {{ $barang->satuan_barang == $satuan ? 'selected' : '' }}>
                                        {{ $satuan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Harga Barang</label>
                        <div class="col-9">
                            <input type="text" name="harga" id="harga" class="form-control" value="{{ $barang->harga_barang }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Stock</label>
                        <div class="col-9">
                            <input type="number" name="stock" id="stock" class="form-control" value="{{ $barang->stock_barang }}">
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times-circle"></i> Close
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-pen-alt"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>