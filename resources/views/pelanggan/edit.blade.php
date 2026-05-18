<div class="modal fade" id="modaledit" tabindex="-1" data-backdrop="static" data-keyboard="false" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-whitesmoke">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Data Pelanggan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ url('pelanggan/update') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Kode pelanggan</label>
                        <div class="col-9">
                            <input type="text" name="kode" id="kode" class="form-control" value="{{$pelanggan->kode_pelanggan}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Nama pelanggan</label>
                        <div class="col-9">
                            <input type="text" name="nama" id="nama" class="form-control" value="{{ $pelanggan->nama_pelanggan }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Email pelanggan</label>
                        <div class="col-9">
                            <input type="email" name="email" id="email" class="form-control" value="{{$pelanggan->email_pelanggan}}">
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Nomor Hp</label>
                        <div class="col-9">
                            <input type="text" name="nohp" id="nohp" class="form-control" value="{{$pelanggan->nohp_pelanggan}}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Alamat</label>
                        <div class="col-9">
                            <textarea name="alamat" id="alamat" class="form-control" rows="3">{{$pelanggan->alamat_pelanggan}}</textarea>
                        </div>
                    </div>
                    
                </div>
                <div class="modal-footer bg-whitesmoke">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times-circle"></i> Close</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-pen-alt"></i> Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>