@extends('template.main')
@section('content')


    <section class="section">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-outline-primary tombolTambah" onclick="tambahuser()">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <table id="tabel-user" class="table table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Kode user</th>
                            <th>Nama user</th>
                            <th>Email user</th>
                            <th>Level user</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
    $nomor = 0;
    foreach ($user as $row):
        $nomor++;
                                    ?>
                        <tr>
                            <td><?= $nomor; ?></td>
                            <td><?= $row['kode_user']; ?></td>
                            <td><?= $row['nama_user']; ?></td>
                            <td><?= $row['email_user']; ?></td>
                            <td>
                                <?php if ($row['level_user']==1) {
                                    ?>
                                    Administrasi
                                    <?php
                                }else if  ($row['level_user']==2) {
                                    ?>
                                    Gudang
                                    <?php 
                                }else{
                                    ?>
                                    pimpinan
                                    <?php
                                } ?>
                                    
                            </td>
                            <td style="width: 10%;">
                                <a href="{{ url('user/hapus/' . $row['kode_user']) }}"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fa fa-trash"></i>
                                </a>
                                 <button type="button" class="btn btn-outline-info btn-sm"
                                    onclick="edituser('<?= $row['kode_user']; ?>')" title="Edit">
                                    <i class="fas fa-pen-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </section>

    <div class="viewmodal" style="display: none;">
    </div>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function tambahuser() {
            $.ajax({
                url: "{{ url('user/tambah') }}",
                type: "GET",
                dataType: 'json',
                success: function (response) {
                    if (response.data) {
                        $(".viewmodal").html(response.data).show();
                        $("#modaltambah").on("show.bs.modal", function (e) {
                            $("#fokus").focus();
                        });
                        $("#modaltambah").modal("show");
                    }
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "/n" + xhr.responseText + "/n" + thrownError);
                },
            });
        }
        $(function () {
            $("#tabel-user")
                .DataTable({
                    responsive: true,
                    lengthChange: true,
                    autoWidth: false
                })
                .button()
                .container()
                .appendTo("#examplel_wrapper .col-md-6:eq(0)");
        })
         function edituser(kode) {
    $.ajax({
        type: "POST",
        url: "{{ url('user/edit') }}/" + kode,
        dataType: "json",
        success: function(response) {
            if (response.data) {
                $(".viewmodal").html(response.data).show();
                $("#modaledit").on("shown.bs.modal", function(e) {
                    $("#nama").focus();
                });
                $("#modaledit").modal("show");
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
        }
    });
}
    </script>
@endsection