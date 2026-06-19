<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM users WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    mysqli_query($conn,
    "UPDATE users SET
    nama='$nama',
    username='$username',
    role='$role'
    WHERE id='$id'
    ");

    header("Location: manajemen_user.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<style>

@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Outfit',sans-serif;
}

body{
    min-height:100vh;
    padding:30px;

    background:
    radial-gradient(circle at top left, rgba(139,92,246,.12), transparent 30%),
    radial-gradient(circle at bottom right, rgba(99,102,241,.12), transparent 35%),
    linear-gradient(135deg,#f5f3ff,#eef2ff,#e0e7ff);
}

.box{
    max-width:520px;
    margin:auto;

    background:rgba(255,255,255,.78);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    padding:35px;
    border-radius:28px;

    border:1px solid rgba(255,255,255,.6);

    box-shadow:
    0 12px 30px rgba(99,102,241,.12),
    0 5px 15px rgba(0,0,0,.04);
}

h2{
    margin-bottom:22px;
    font-size:30px;
    font-weight:700;

    background:linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

input,
select{
    width:100%;
    padding:14px 16px;
    margin-top:10px;
    margin-bottom:16px;

    border:1px solid #e5e7eb;
    border-radius:14px;

    font-size:14px;
    color:#374151;

    background:rgba(255,255,255,.9);

    outline:none;
    transition:.25s;
}

input:focus,
select:focus{
    border-color:#6366f1;
    box-shadow:0 0 0 4px rgba(99,102,241,.10);
}

button{
    width:100%;
    border:none;
    padding:14px;

    border-radius:14px;

    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;

    font-size:15px;
    font-weight:600;
    cursor:pointer;

    transition:.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 22px rgba(99,102,241,.22);
}

@media(max-width:600px){
    body{
        padding:20px;
    }

    .box{
        padding:25px;
    }

    h2{
        font-size:25px;
    }
}

</style>
</head>
<body>

<div class="box">
<h2>Edit User</h2>

<form method="POST">

<input type="text" name="nama"
value="<?= $d['nama'] ?>" required>

<input type="text" name="username"
value="<?= $d['username'] ?>" required>

<select name="role">

<option value="admin"
<?= $d['role']=='admin'?'selected':'' ?>>
Admin
</option>

<option value="guru"
<?= $d['role']=='guru'?'selected':'' ?>>
Guru
</option>

<option value="siswa"
<?= $d['role']=='siswa'?'selected':'' ?>>
Siswa
</option>

<option value="ortu"
<?= $d['role']=='ortu'?'selected':'' ?>>
Ortu
</option>

</select>

<button type="submit" name="update">
Simpan Perubahan
</button>

</form>
</div>

</body>
</html>