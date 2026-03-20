<?php include "config.php"; ?>

<div class="container-box">
<h3 class="title">Execution Logs</h3>

<table class="table table-bordered">
<tr><th>ID</th><th>Status</th><th>Data</th></tr>

<?php
$res=$conn->query("SELECT * FROM executions");
while($r=$res->fetch_assoc()){
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['status']}</td>
<td>{$r['data']}</td>
</tr>";
}
?>

</table>

<a href="index.php" class="btn btn-secondary">Back</a>

</div>
<style>
body {
    background:#fff0f5;
    font-family: 'Segoe UI', sans-serif;
}
.container-box {
    background:#ffe4e1;
    border:1px solid #ffb6c1;
    border-radius:15px;
    padding:25px;
    margin:30px auto;
    width:90%;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
.title {
    text-align:center;
    color:#ff7f50;
    font-weight:bold;
    margin-bottom:20px;
}
.btn-main {
    background:#ff7f50;
    color:white;
    border:none;
}
.btn-main:hover {
    background:#ff5722;
}
.card-box {
    background:white;
    border-radius:12px;
    padding:20px;
    text-align:center;
    cursor:pointer;
    transition:0.3s;
    border:1px solid #ffd1dc;
}
.card-box:hover {
    transform:scale(1.05);
    background:#fff5f7;
}
</style>

