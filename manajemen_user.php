<?php
include 'koneksi.php';

$data = mysqli_query($conn,"
SELECT * FROM users
ORDER BY role ASC, nama ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen User</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Outfit', sans-serif;
}

body{
    min-height:100vh;
    padding:35px;
    overflow-x:hidden;
    position:relative;

    background:
    radial-gradient(circle at top left, rgba(139,92,246,.14), transparent 35%),
    radial-gradient(circle at bottom right, rgba(99,102,241,.16), transparent 35%),
    linear-gradient(135deg,#f5f3ff,#eef2ff,#e0e7ff);
}

/* blur decoration */
body::before{
    content:'';
    position:absolute;
    width:320px;
    height:320px;
    border-radius:50%;
    top:-100px;
    left:-100px;
    background:rgba(139,92,246,.12);
    filter:blur(70px);
}

body::after{
    content:'';
    position:absolute;
    width:280px;
    height:280px;
    border-radius:50%;
    bottom:-100px;
    right:-80px;
    background:rgba(99,102,241,.10);
    filter:blur(70px);
}

.container{
    position:relative;
    z-index:2;

    background:rgba(255,255,255,.72);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,.6);
    border-radius:32px;

    padding:35px;

    box-shadow:
    0 15px 35px rgba(99,102,241,.12),
    0 5px 15px rgba(139,92,246,.08);

    animation:fadeIn .7s ease;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.header h1{
    font-size:36px;
    font-weight:700;

    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.btn{
    text-decoration:none;
    color:white;

    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);

    padding:12px 20px;
    border-radius:16px;

    font-size:14px;
    font-weight:600;

    transition:.3s;

    box-shadow:
    0 10px 20px rgba(99,102,241,.18);
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:
    0 14px 25px rgba(99,102,241,.28);
}

.table-wrap{
    overflow-x:auto;
    border-radius:22px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:22px;
    overflow:hidden;
}

th{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);

    color:white;
    padding:16px;
    text-align:left;
    font-size:14px;
    font-weight:600;
}

td{
    padding:16px;
    font-size:14px;
    color:#374151;
    border-bottom:1px solid #f1f1f1;
}

tr:last-child td{
    border-bottom:none;
}

tr:hover{
    background:#f7f7ff;
}

.role{
    padding:7px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    display:inline-block;
}

.admin{
    background:#ede9fe;
    color:#6d28d9;
}

.guru{
    background:#dbeafe;
    color:#2563eb;
}

.siswa{
    background:#dcfce7;
    color:#15803d;
}

.ortu{
    background:#fef3c7;
    color:#b45309;
}

.status{
    padding:7px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    display:inline-block;

    background:#dcfce7;
    color:#15803d;
}

.aksi a{
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    margin-right:14px;
    transition:.25s;
}

.edit{
    color:#4f46e5;
}

.nonaktif{
    color:#ef4444;
}

.aksi a:hover{
    opacity:.7;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@media(max-width:768px){

    body{
        padding:20px;
    }

    .container{
        padding:22px;
    }

    .header h1{
        font-size:28px;
    }

    table{
        min-width:760px;
    }

}

body::before,
body::after{
    pointer-events:none;
}
.back-card{
    position:relative;
    z-index:9999;

    display:inline-flex;
    align-items:center;
    gap:10px;

    padding:14px 22px;

    background:linear-gradient(135deg,#4f46e5,#7c3aed);
    color:white;

    text-decoration:none;
    border-radius:16px;

    font-weight:600;
    font-size:15px;

    box-shadow:0 10px 25px rgba(79,70,229,.20);

    transition:.3s;
    margin-bottom:25px;
}

.back-card:hover{
    transform:translateY(-3px);

    box-shadow:0 15px 30px rgba(79,70,229,.30);
}

</style>
</head>
<body>

<a href="dashboard_admin.php" class="back-card">
    <span>←</span> Kembali
</a>
<div class="container">

    <div class="header">
        <h1>Manajemen User</h1>

    </div>

    <div class="table-wrap">

    <table>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while($d = mysqli_fetch_array($data)){

            $roleClass = $d['role'];
        ?>

        <tr>

            <td><?= $no++ ?></td>

            <td><?= $d['nama'] ?></td>

            <td><?= $d['username'] ?></td>

            <td>
                <span class="role <?= $roleClass ?>">
                    <?= ucfirst($d['role']) ?>
                </span>
            </td>

            <td>
                <span class="status">
                    Aktif
                </span>
            </td>

            <td class="aksi">

                <a href="edit_user.php?id=<?= $d['id'] ?>">
Edit
</a>

<a href="nonaktif_user.php?id=<?= $d['id'] ?>"
onclick="return confirm('Nonaktifkan user ini?')">
Nonaktifkan
</a>

            </td>

        </tr>

        <?php } ?>

    </table>

    </div>

</div>

</body>
</html>