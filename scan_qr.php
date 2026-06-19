<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Scan QR</title>

<script src="https://unpkg.com/html5-qrcode"></script>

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
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    overflow:hidden;
    position:relative;
    padding:35px;

    background:
    radial-gradient(circle at top left, rgba(139,92,246,0.12), transparent 35%),
    radial-gradient(circle at bottom right, rgba(99,102,241,0.14), transparent 35%),
    linear-gradient(135deg,#f5f3ff,#eef2ff,#e0e7ff);
}

/* Decorative Blur */
body::before{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(139,92,246,0.10);
    border-radius:50%;
    top:-100px;
    left:-70px;
    filter:blur(70px);
}

body::after{
    content:'';
    position:absolute;
    width:260px;
    height:260px;
    background:rgba(99,102,241,0.08);
    border-radius:50%;
    bottom:-100px;
    right:-60px;
    filter:blur(70px);
}

h1{
    position:relative;
    z-index:2;

    margin-bottom:30px;

    font-size:40px;
    font-weight:700;

    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

#reader{
    position:relative;
    z-index:2;

    width:500px;

    background:rgba(255,255,255,0.72);

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    padding:22px;
    border-radius:30px;

    border:1px solid rgba(255,255,255,0.6);

    box-shadow:
    0 15px 35px rgba(99,102,241,0.10),
    0 5px 15px rgba(139,92,246,0.08);

    animation:fadeIn 0.7s ease;
}

#reader::before{
    content:'';
    position:absolute;
    width:130px;
    height:130px;
    background:rgba(139,92,246,0.08);
    border-radius:50%;
    top:-35px;
    right:-35px;
}

#reader video{
    border-radius:22px;
    overflow:hidden;
}

#reader__scan_region{
    border-radius:22px;
    overflow:hidden;
}

#reader img{
    border-radius:16px;
}

#reader__dashboard{
    margin-top:18px;
}

#reader__dashboard_section_csr button{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6) !important;

    color:white !important;
    border:none !important;

    padding:12px 18px !important;
    border-radius:14px !important;

    font-weight:600 !important;
    cursor:pointer;

    transition:0.3s;

    box-shadow:
    0 10px 20px rgba(99,102,241,0.18);
}

#reader__dashboard_section_csr button:hover{
    transform:translateY(-2px);
}

#reader__dashboard_section_swaplink{
    color:#4f46e5 !important;
    font-weight:600;
    margin-top:15px;
}

select{
    padding:12px !important;
    border-radius:12px !important;
    border:1px solid #ddd !important;
    margin-top:10px !important;
    outline:none !important;
    font-weight:500;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px) scale(0.96);
    }
    to{
        opacity:1;
        transform:translateY(0) scale(1);
    }
}

@media(max-width:768px){

    body{
        padding:20px;
    }

    h1{
        font-size:30px;
        text-align:center;
    }

    #reader{
        width:100%;
        padding:18px;
    }

}
.back-card{
    position:absolute;
    top:25px;
    left:25px;
    z-index:999;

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
}

.back-card:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 30px rgba(79,70,229,.30);
}

</style>
</head>

<body>

<a href="dashboard_guru.php" class="back-card">
    <span class="back-icon">←</span>
    Kembali
</a>
<h1>Scan QR Siswa</h1>

<div id="reader"></div>

<script>

function onScanSuccess(decodedText) {

    window.location =
    'proses_scan.php?id=' + decodedText;

}

let html5QrcodeScanner =
new Html5QrcodeScanner(

    "reader",

    {
        fps:10,
        qrbox:250
    }

);

html5QrcodeScanner.render(onScanSuccess);

</script>

</body>
</html>

