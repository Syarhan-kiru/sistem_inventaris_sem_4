<div class="modal fade" id="modaledit" tabindex="-1" data-backdrop="static" data-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-whitesmoke">
                <h5 class="modal-title" id="exampleModalLabel">Edit Data User</h5>
            </div>
            <form method="POST" action="{{ url('user/update') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Kode user</label>
                        <div class="col-9">
                            <input type="text" name="kode" id="kode" class="form-control" value="{{ $user->kode_user }}" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Nama user</label>
                        <div class="col-9">
                            <input type="text" name="nama" id="nama" class="form-control" value="{{ $user->nama_user }}">
                        </div>
                    </div>

                    
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Email user</label>
                        <div class="col-9">
                            <input type="email" name="email" id="email" class="form-control" value="{{ $user->email_user }}">
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-3 col-form-label">password</label>
                        <div class="col-9">
                            <input type="password" name="pass" id="pass" class="form-control" >
                            <small class="text-muted">Kosongkan jika password tidak ingin diubah.</small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label">Level user</label>
                        <div class="col-9">
                            <select name="level" id="level" class="form-control">
                                <option value="">-Silakan Pilih-</option>
                                @foreach([1=> 'administrasi', 2=> 'gudang', 3=> 'pimpinan'] as $key => $level)
                                <option value="{{ $key }}" {{ $user->level_user == $key ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                                @endforeach
                            </select>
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
