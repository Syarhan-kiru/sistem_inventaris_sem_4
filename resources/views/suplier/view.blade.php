@extends('template.main')
@section('content')


    <section class="section">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-outline-primary tombolTambah" onclick="tambahsuplier()">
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
                <table id="tabel-suplier" class="table table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Kode Suplier</th>
                            <th>Nama Suplier</th>
                            <th>Email Suplier</th>
                            <th>No Hp Suplier</th>
                            <th>Alamat Suplier</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
    $nomor = 0;
    foreach ($suplier as $row):
        $nomor++;
                                    ?>
                        <tr>
                            <td><?= $nomor; ?></td>
                            <td><?= $row['kode_suplier']; ?></td>
                            <td><?= $row['nama_suplier']; ?></td>
                            <td><?= $row['email_suplier']; ?></td>
                            <td><?= $row['nohp_suplier']; ?></td>
                            <td><?= $row['alamat_suplier']; ?></td>
                            <td style="width: 10%;">
                                <a href="{{ url('suplier/hapus/' . $row['kode_suplier']) }}"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fa fa-trash"></i>
                                </a>
                                 <button type="button" class="btn btn-outline-info btn-sm"
                                    onclick="editsuplier('<?= $row['kode_suplier']; ?>')" title="Edit">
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
        function tambahsuplier() {
            $.ajax({
                url: "{{ url('suplier/tambah') }}",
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
            $("#tabel-suplier")
                .DataTable({
                    responsive: true,
                    lengthChange: true,
                    autoWidth: false
                })
                .button()
                .container()
                .appendTo("#examplel_wrapper .col-md-6:eq(0)");
        })
         function editsuplier(kode) {
    $.ajax({
        type: "POST",
        url: "{{ url('suplier/edit') }}/" + kode,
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