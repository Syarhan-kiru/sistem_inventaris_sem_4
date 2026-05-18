<div class="modal fade" id="modaltambah" tabindex="-1" data-backdrop="static" data-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-whitesmoke">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Data User</h5>
            </div>
            <form method="POST" action="{{ url('user/simpan') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Kode User</label>
                        <div class="col-9">
                            <input type="text" name="kode" id="kode" class="form-control" value="{{ old('kode') }}" >
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Nama User</label>
                        <div class="col-9">
                            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" >
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Email User</label>
                        <div class="col-9">
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" >
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Password</label>
                        <div class="col-9">
                            <input type="password" name="pass" id="pass" class="form-control" >
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Level</label>
                        <div class="col-9">
                            <select name="level" id="level" class="form-control" value="{{ old('level') }}" >
                                <option value="" >Silakan Pilih</option>
                                <option value="1" >Administrasi </option>
                                <option value="2" >Gudang</option>
                                <option value="3" >Pimpinan</option>
                            </select>
                        </div>
                    </div>
                </div> <div class="modal-footer bg-whitesmoke">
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