<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Workflow System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin:0;
    height:100vh;
    background: linear-gradient(135deg, #ffdde1, #ee9ca7);
    display:flex;
    justify-content:center;
    align-items:center;
    font-family: 'Segoe UI', sans-serif;
}

.main-box {
    text-align:center;
}

.title {
    font-size:40px;
    font-weight:bold;
    color:white;
    margin-bottom:40px;
    text-shadow:2px 2px 10px rgba(0,0,0,0.2);
}

.card-box {
    width:180px;
    height:160px;
    background:white;
    border-radius:20px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    margin:15px;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.card-box:hover {
    transform:translateY(-10px) scale(1.05);
    background:#ffe4e1;
}

.icon {
    font-size:30px;
    margin-bottom:10px;
}

.text {
    font-weight:bold;
    color:#ff4d6d;
}

</style>
</head>

<body>

<div class="main-box">

<div class="title">✨ Workflow System ✨</div>

<div class="d-flex justify-content-center flex-wrap">

<div class="card-box" onclick="location.href='workflows.php'">
    <div class="icon">📁</div>
    <div class="text">Workflow</div>
</div>

<div class="card-box" onclick="location.href='steps.php'">
    <div class="icon">⚙️</div>
    <div class="text">Steps</div>
</div>

<div class="card-box" onclick="location.href='rules.php'">
    <div class="icon">📜</div>
    <div class="text">Rules</div>
</div>

<div class="card-box" onclick="location.href='execute.php'">
    <div class="icon">🚀</div>
    <div class="text">Execute</div>
</div>

</div>

</div>

</body>
</html>