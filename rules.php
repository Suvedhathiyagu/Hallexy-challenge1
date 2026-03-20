<?php include "config.php"; ?>

<?php
if(isset($_POST['save'])){
    $step = $_POST['step'];
    $cond = $_POST['cond'];
    $next = $_POST['next'];

    $sql = "INSERT INTO rules(step_id, cond, next_step_id) VALUES($step,'$cond',$next)";

    if(!$conn->query($sql)){
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Rules</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#fff0f5;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.box {
    width:750px;
    background:#ffe4e1; 
    padding:30px;
    border-radius:20px;
    border:2px solid #ffb6c1; 
    text-align:center;
}

.title {
    color:#ff7f50;
    font-weight:bold;
}

.result-box {
    margin-top:20px;
    padding:15px;
    border-radius:10px;
    font-weight:bold;
}

.approved {
    background:#d4edda;
    color:#155724;
}

.rejected {
    background:#f8d7da;
    color:#721c24;
}
</style>
</head>

<body>

<div class="box">

<h2 class="title">Rules</h2>

<form method="post">

<select name="step" class="form-control mb-2" required>
<option value="">Select Step</option>

<?php
$step_res = $conn->query("SELECT * FROM steps");

if($step_res){
    while($r=$step_res->fetch_assoc()){
        echo "<option value='{$r['id']}'>{$r['name']}</option>";
    }
} else {
    echo "<option>Error loading steps</option>";
}
?>

</select>

<input name="cond" class="form-control mb-2" placeholder="Condition (amount > 1000)" required>
<input name="next" class="form-control mb-2" placeholder="Next Step ID" required>

<button name="save" class="btn btn-dark">Save</button>
<a href="index.php" class="btn btn-secondary">Back</a>

</form>

<hr>

<h5>Saved Rules</h5>

<table class="table table-bordered">
<tr><th>ID</th><th>Step</th><th>Condition</th><th>Next</th></tr>

<?php
$sql = "SELECT r.id, s.name as stepname, r.cond, r.next_step_id 
        FROM rules r 
        LEFT JOIN steps s ON r.step_id = s.id";

$res = $conn->query($sql);

if(!$res){
    echo "<tr><td colspan='4'>SQL ERROR: ".$conn->error."</td></tr>";
}
else if($res->num_rows == 0){
    echo "<tr><td colspan='4'>No Rules Found</td></tr>";
}
else{
    while($row=$res->fetch_assoc()){
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['stepname']}</td>
        <td>{$row['cond']}</td>
        <td>{$row['next_step_id']}</td>
        </tr>";
    }
}
?>

</table>

</div>
</body>
</html>
