@extends('template.main')
@section('content')

<section class="section">
    <div class="card">
        <div class="card-header" bg-light>
            <a href="{{ url('barangmasuk') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i>Kembali
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card card-primary">
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label">No Invoice</label>
                                <div class="col-lg-8">
                                    <input type="text" name="kode" id="kode" class="form-control">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label">Tanggal Masuk</label>
                                <div class="col-lg-8">
                                    <input type="date" name="tgl"  class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-lg-6">
                    <div class="card card-primary">
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label">Suplier</label>
                                <div class="col-6">
                                    <input type="text" name="kodesup"  class="form-control" readonly>
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-warning tombolcarisuplier">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label">Nama Suplier</label>
                                <div class="col-lg-8">
                                    <input type="text" name="namasup"  class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card card-primary mt-2">
                <form method="POST" action="{{ url('barangmasuk/simpantemp') }}" class="formsimpan">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-3">
                                <label >Kode Barang</label>
                                <div class="input-group">
                                    <input type="text" name="kodebrg" readonly>
                                    <button type="button" class="btn btn-warning tombolcaribarang">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <label >Nama Barang</label>
                                <input type="text" name="namabrg" class="form-control" readonly>
                            </div>
                            <div class="col-lg-2">
                                <label >Jumlah</label>
                                <input type="number" name="jumlahbrg" class="form-control">
                            </div>
                            <div class="col-lg-1 d-flex align-items-end">
                                <button type="submit" class="btn btn-outline-primary w-100 tombolsimpan">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="mt-2 detailbarangmasuk"></div>
        </div>
    </div>
</section>
<div class="viewmodal" style="display: none;"></div>
<script>
    function tempbarangmasuk(){
        $.ajax({
            url: "{{ url('barangmasuk/datatemp') }}",
            beforeSend: function(){
                $('.detailbarangmasuk')
                .show()
                .html('<i class="fa fa-spinner fa-spin"></i> Loading...');
            },
            success: function(res){
                $('.detailbarangmasuk').html(res);
            },
            error: function(xhr){
                console.log(xhr.responseText);
            }
        });
    }
    $(document).ready(function(){
        tempbarangmasuk();
    

    $('.tombolcarisuplier').click(function(e) {
        e.preventDefault();
        $.ajax({
            url: "{{ url('barangmasuk/carisuplier') }}",
            dataType: "json",
            success: function(response) {
                if (response.data) {
                    $('.viewmodal').html(response.data).show();
                    $('#modalcari').modal('show');
                }
            },
            error: function(xhr, ajaxOptions, thrownError) {
                alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
            }
        });
    });

    $('.tombolcaribarang').click(function(e){
        e.preventDefault();
        $.ajax({
            url: "{{ url('barangmasuk/caribarang') }}",
            dataType: "json",
            success: function(response){
                if(response.data){
                    $('.viewmodal').html(response.data).show();
                    $('#modalcari').modal('show');
                }
            },
            error: function(xhr, ajaxOptions, thrownError){
                alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
            }
        });
    });
    $('.formsimpan').submit(function(e){
        e.preventDefault();
        let form = $(this);
        $.ajax({
            type: "POST",
            url: form.attr('action'),
            data: form.serialize(),
            dataType: "json",

            beforeSend: function(){
                $('.tombolsimpan')
                .prop('disabled',true)
                .html('<i class = "fa fa-spinner fa-spin">');
            },
            success: function(response){
                tempbarangmasuk();
                $('input[name="kodebrg"]').val('');
                $('input[name="namabrg"]').val('');
                $('input[name="jumlahbrg"]').val('');
                $('.tombolcaribarang').focus();
        },
        error: function(xhr) {
                alert("Terjadi kesalahan: " + xhr.responseText);
        },
        complete: function(){
            $('.tombolsimpan')
            .prop('disabled', false)
            .html('<i class= "fa fa-plus"> </i>');
        }
    });
    });
     
});

</script>
@endsection