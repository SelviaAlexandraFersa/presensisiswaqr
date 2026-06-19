<?php

session_start();
include 'koneksi.php';

// Ambil data dari form login
$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];

// Cek user di database
$query = mysqli_query($conn,
"SELECT * FROM users
WHERE username='$username'
AND password='$password'
AND role='$role'");

// Hitung jumlah data yang ditemukan
$cek = mysqli_num_rows($query);

// Jika login berhasil
if($cek > 0){

    // Ambil data user
    $data = mysqli_fetch_array($query);

    // Simpan data ke session
    $_SESSION['username'] = $data['username'];
    $_SESSION['role']     = $data['role'];
    $_SESSION['nama']     = $data['nama']; // Sangat penting untuk role guru

    // Redirect berdasarkan role
    if($data['role'] == "admin"){
        header("Location: dashboard_admin.php");
        exit;
    }

    elseif($data['role'] == "guru"){
        header("Location: dashboard_guru.php");
        exit;
    }

    elseif($data['role'] == "siswa"){
        header("Location: dashboard_siswa.php");
        exit;
    }

    elseif($data['role'] == "ortu"){
        header("Location: dashboard_ortu.php");
        exit;
    }

    // Jika role tidak dikenali
    else{
        session_destroy();
        echo "
        <script>
            alert('Role tidak dikenali!');
            window.location='index.php';
        </script>
        ";
    }

}

// Jika login gagal
else{

    echo "
    <script>
        alert('Login gagal! Username, password, atau role salah.');
        window.location='index.php';
    </script>
    ";

}

?>