<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>

<title>Login - Sistem Absensi Digital</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* BODY */

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
overflow:hidden;
position:relative;

background:
linear-gradient(
135deg,
rgba(29,20,100,0.80),
rgba(53,37,179,0.78),
rgba(79,70,229,0.72)
),
url('assets/img/sekolah.jpeg');

background-size:cover;
background-position:center;
background-repeat:no-repeat;
}

body::before{
content:'';
position:absolute;
inset:0;

background:
radial-gradient(circle at top left,
rgba(255,255,255,0.12),
transparent 30%),

radial-gradient(circle at bottom right,
rgba(139,92,246,0.22),
transparent 35%);

pointer-events:none;
}

/* CONTAINER */

.container{
width:960px;
height:580px;

background:rgba(255,255,255,0.10);

backdrop-filter:blur(16px);

border:1px solid rgba(255,255,255,0.12);

border-radius:28px;
overflow:hidden;

display:flex;

box-shadow:
0 25px 60px rgba(0,0,0,0.35);

animation:fadeUp 1s ease;
}

/* LEFT */

.left{
width:45%;
position:relative;
color:white;
padding:50px;
display:flex;
flex-direction:column;
justify-content:center;

background:
linear-gradient(
rgba(67,56,202,0.72),
rgba(91,33,182,0.78)
),
url('assets/img/sekolah.jpeg');

background-size:cover;
background-position:center;
}

.school{
font-size:13px;
letter-spacing:1px;
margin-bottom:20px;
opacity:0.9;
font-weight:500;
}

.left h1{
font-size:54px;
line-height:1.1;
margin-bottom:20px;
font-weight:700;
}

.left p{
font-size:14px;
line-height:1.8;
opacity:0.92;
max-width:320px;
}

.badge-container{
margin-top:40px;
display:flex;
gap:12px;
flex-wrap:wrap;
}

.badge{
padding:10px 18px;
border-radius:14px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(10px);
font-size:12px;
border:1px solid rgba(255,255,255,0.18);
transition:.3s;
}

.badge:hover{
transform:translateY(-3px);
}

/* RIGHT */

.right{
width:55%;
padding:60px;
display:flex;
flex-direction:column;
justify-content:center;

background:rgba(255,255,255,0.92);

backdrop-filter:blur(12px);
}

.right h2{
text-align:center;
font-size:36px;
color:#1e1b4b;
margin-bottom:10px;
font-weight:700;
}

.subtitle{
text-align:center;
color:#6b7280;
margin-bottom:35px;
font-size:14px;
}

/* INPUT */

.input-group{
margin-bottom:22px;
}

.input-group label{
display:block;
margin-bottom:8px;
font-size:13px;
font-weight:600;
color:#444;
}

.input-group input,
.input-group select{
width:100%;
padding:16px;
border-radius:15px;
border:1px solid #ddd;
outline:none;
font-size:14px;
transition:.3s;
background:#fafafa;
}

.input-group input:focus,
.input-group select:focus{
border-color:#5b42f3;
box-shadow:0 0 0 4px rgba(91,66,243,0.12);
background:white;
}

/* BUTTON */

.btn-login{
width:100%;
padding:16px;
border:none;
border-radius:15px;

background:
linear-gradient(to right,#4f46e5,#7c3aed);

color:white;
font-size:15px;
font-weight:600;
cursor:pointer;
transition:.3s;
margin-top:10px;

box-shadow:
0 10px 22px rgba(91,66,243,0.35);
}

.btn-login:hover{
transform:translateY(-3px);
box-shadow:
0 14px 30px rgba(91,66,243,0.40);
}

/* ANIMATION */

@keyframes fadeUp{

from{
opacity:0;
transform:translateY(40px);
}

to{
opacity:1;
transform:translateY(0);
}

}

/* RESPONSIVE */

@media(max-width:900px){

.container{
width:95%;
height:auto;
flex-direction:column;
}

.left,
.right{
width:100%;
}

.left{
min-height:320px;
}

.left h1{
font-size:42px;
}

}

</style>
</head>
<body>

<div class="container">

<!-- LEFT -->
<div class="left">

<div class="school">
SMA NEGERI 1 SEPUTIH MATARAM
</div>

<h1>
Sistem <br>
Absensi <br>
Digital
</h1>

<p>
Platform manajemen kehadiran siswa berbasis web
yang modern, terintegrasi, aman, dan mudah digunakan.
</p>

<div class="badge-container">
<div class="badge">v1.0 Stable</div>
<div class="badge">Secure Login</div>
<div class="badge">Realtime QR</div>
</div>

</div>

<!-- RIGHT -->
<div class="right">

<h2>Selamat Datang</h2>

<div class="subtitle">
Silakan masuk ke akun Anda
</div>

<form action="login.php" method="POST">

<div class="input-group">
<label>LOGIN SEBAGAI</label>

<select name="role" required>
<option value="">-- Pilih Role --</option>
<option value="admin">Admin</option>
<option value="guru">Guru</option>
<option value="siswa">Siswa</option>
<option value="ortu">Wali Murid</option>
</select>
</div>

<div class="input-group">
<label>USERNAME</label>

<input
type="text"
name="username"
placeholder="Masukkan username"
required>
</div>

<div class="input-group">
<label>PASSWORD</label>

<input
type="password"
name="password"
placeholder="Masukkan password"
required>
</div>

<button type="submit" class="btn-login">
MASUK SEKARANG →
</button>

</form>

</div>

</div>

</body>
</html>