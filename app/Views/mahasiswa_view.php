<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#f1f5f9;
            font-family:'Poppins',sans-serif;
            color:#1e293b;
        }

        .hero{
            width:92%;
            margin:40px auto 30px;
            background:linear-gradient(135deg,#2563eb,#1d4ed8);
            border-radius:30px;
            padding:55px;
            color:white;
            position:relative;
            overflow:hidden;
        }

        .hero::before{
            content:'';
            position:absolute;
            width:250px;
            height:250px;
            background:rgba(255,255,255,0.08);
            border-radius:50%;
            right:-70px;
            top:-70px;
        }

        .hero h1{
            font-size:3rem;
            font-weight:800;
            margin-bottom:15px;
        }

        .hero p{
            font-size:1.1rem;
            opacity:0.9;
        }

        .main-wrapper{
            width:92%;
            margin:auto;
            display:grid;
            grid-template-columns:340px 1fr;
            gap:30px;
            margin-bottom:40px;
        }

        .card-custom{
            background:white;
            border-radius:25px;
            padding:30px;
            box-shadow:0 10px 25px rgba(0,0,0,0.06);
        }

        .card-title{
            font-size:1.4rem;
            font-weight:700;
            margin-bottom:25px;
            color:#0f172a;
        }

        .form-label{
            font-weight:600;
            margin-bottom:8px;
        }

        .form-control{
            border-radius:15px;
            padding:14px;
            border:1px solid #dbeafe;
            background:#f8fafc;
        }

        .form-control:focus{
            box-shadow:none;
            border-color:#2563eb;
            background:white;
        }

        .btn-save{
            width:100%;
            border:none;
            padding:15px;
            border-radius:15px;
            background:#2563eb;
            color:white;
            font-weight:700;
            transition:0.3s;
        }

        .btn-save:hover{
            background:#1d4ed8;
            transform:translateY(-2px);
        }

        .table{
            border-radius:20px;
            overflow:hidden;
        }

        .table thead{
            background:#2563eb;
            color:white;
        }

        .table thead th{
            padding:18px;
            border:none;
        }

        .table tbody td{
            padding:18px;
            vertical-align:middle;
        }

        .table tbody tr:hover{
            background:#f8fafc;
        }

        .student-name{
            font-weight:700;
            color:#111827;
        }

        .student-nim{
            font-size:0.85rem;
            color:#64748b;
        }

        .badge-major{
            background:#dbeafe;
            color:#1d4ed8;
            padding:8px 15px;
            border-radius:30px;
            font-size:0.85rem;
            font-weight:700;
        }

        .btn-delete{
            border:none;
            background:#ef4444;
            color:white;
            padding:10px 14px;
            border-radius:12px;
            transition:0.3s;
        }

        .btn-delete:hover{
            background:#dc2626;
        }

        .empty-state{
            text-align:center;
            padding:60px;
            color:#94a3b8;
        }

        .empty-state i{
            font-size:4rem;
            margin-bottom:15px;
        }

        .alert{
            border-radius:15px;
        }

        @media(max-width:900px){

            .main-wrapper{
                grid-template-columns:1fr;
            }

            .hero{
                padding:40px;
            }

            .hero h1{
                font-size:2rem;
            }

        }

    </style>

</head>

<body>

    <div class="hero">

        <h1>
            <i class="fas fa-user-graduate"></i>
            Data Mahasiswa
        </h1>

    </div>

    <div class="container mb-4">

        <div id="alertContainer"></div>

    </div>

    <div class="main-wrapper">

        <div class="card-custom">

            <div class="card-title">

                <i class="fas fa-user-plus"></i>
                Tambah Data Mahasiswa

            </div>

            <form id="formMahasiswa">

                <div class="mb-3">

                    <label class="form-label">
                        NIM
                    </label>

                    <input
                        type="text"
                        name="nim"
                        class="form-control"
                        placeholder="Masukkan NIM"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nama Mahasiswa
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan Nama"
                        required
                    >

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Jurusan
                    </label>

                    <input
                        type="text"
                        name="jurusan"
                        class="form-control"
                        placeholder="Masukkan Jurusan"
                        required
                    >

                </div>

                <button type="submit" class="btn-save">

                    <i class="fas fa-paper-plane"></i>
                    Simpan Data

                </button>

            </form>

        </div>

        <div class="card-custom">

            <div class="card-title">

                <i class="fas fa-table"></i>
                List Data Mahasiswa

            </div>

            <div id="tableContainer">

                <div class="empty-state">

                    <i class="fas fa-spinner fa-spin"></i>

                    <p>
                        Memuat data mahasiswa...
                    </p>

                </div>

            </div>

        </div>

    </div>

<script>

    function showAlert(message, type='success')
    {

        let bgClass = type === 'success'
            ? 'alert-success'
            : 'alert-danger';

        let html = `
            <div class="alert ${bgClass} alert-dismissible fade show">

                ${message}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>
        `;

        $('#alertContainer').html(html);

        setTimeout(function(){

            $('.alert').fadeOut();

        },3000);

    }

    function loadData()
    {

        $.ajax({

            url : "<?= base_url('mahasiswa/data') ?>",

            type : "GET",

            dataType : "json",

            success : function(data)
            {

                let html = '';

                if(data.length > 0)
                {

                    html += `
                        <div class="table-responsive">

                            <table class="table">

                                <thead>

                                    <tr>

                                        <th>No</th>
                                        <th>Mahasiswa</th>
                                        <th>Jurusan</th>
                                        <th>Aksi</th>

                                    </tr>

                                </thead>

                                <tbody>
                    `;

                    data.forEach(function(row,index){

                        html += `
                            <tr>

                                <td>${index + 1}</td>

                                <td>

                                    <div class="student-name">
                                        ${row.nama}
                                    </div>

                                    <div class="student-nim">
                                        ${row.nim}
                                    </div>

                                </td>

                                <td>

                                    <span class="badge-major">
                                        ${row.jurusan}
                                    </span>

                                </td>

                                <td>

                                    <button
                                        class="btn-delete"
                                        onclick="hapusData(${row.id})"
                                    >

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </td>

                            </tr>
                        `;

                    });

                    html += `
                                </tbody>

                            </table>

                        </div>
                    `;

                }
                else
                {

                    html = `
                        <div class="empty-state">

                            <i class="fas fa-folder-open"></i>

                            <p>
                                Data mahasiswa masih kosong
                            </p>

                        </div>
                    `;

                }

                $('#tableContainer').html(html);

            }

        });

    }

    $('#formMahasiswa').submit(function(e){

        e.preventDefault();

        $.ajax({

            url : "<?= base_url('mahasiswa/save') ?>",

            type : "POST",

            data : $(this).serialize(),

            dataType : "json",

            success : function(response)
            {

                if(response.status)
                {

                    showAlert(response.message,'success');

                    $('#formMahasiswa')[0].reset();

                    loadData();

                }
                else
                {

                    showAlert(response.message,'error');

                }

            }

        });

    });

    function hapusData(id)
    {

        if(confirm('Yakin ingin menghapus data?'))
        {

            $.ajax({

                url : "<?= base_url('mahasiswa/delete') ?>",

                type : "POST",

                data : {id:id},

                dataType : "json",

                success : function(response)
                {

                    if(response.status)
                    {

                        showAlert(response.message,'success');

                        loadData();

                    }

                }

            });

        }

    }

    $(document).ready(function(){

        loadData();

    });

</script>

</body>
</html>