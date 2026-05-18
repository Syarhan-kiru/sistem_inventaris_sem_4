<div class="modal fade" id="modaltambah" tabindex="-1" data-backdrop="static" data-keyboard="false"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-whitesmoke">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Data Suplier</h5>
            </div>
            <form method="POST" action="{{ url('suplier/simpan') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Kode Suplier</label>
                        <div class="col-9">
                            <input type="text" name="kode" id="kode" class="form-control" value="{{ old('kode') }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Nama Suplier</label>
                        <div class="col-9">
                            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Email Suplier</label>
                        <div class="col-9">
                            <input type="text" name="email" id="email" class="form-control" value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">No Hp Suplier</label>
                        <div class="col-9">
                            <input type="text" name="nohp" id="nohp" class="form-control" value="{{ old('nohp') }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Alamat Suplier</label>
                        <div class="col-9">
                            <input type="text" name="alamat" id="alamat" class="form-control"
                                value="{{ old('alamat') }}">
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