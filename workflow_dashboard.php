<?php include "config.php"; ?>

<?php
if(!isset($_POST['workflow_id'])){
    echo "<script>alert('Please execute workflow first'); window.location='execute.php';</script>";
    exit();
}

$workflow_id = $_POST['workflow_id'];
$amount = $_POST['amount'];
$country = $_POST['country'];

if($amount > 1000){
    $status = "APPROVED";
} else {
    $status = "REJECTED";
}

$data = json_encode([
    "amount"=>$amount,
    "country"=>$country
]);

$conn->query("INSERT INTO executions(workflow_id,status,data) 
VALUES($workflow_id,'$status','$data')");

$wf_res = $conn->query("SELECT name FROM workflows WHERE id=$workflow_id");

if(!$wf_res){
    die("Error: ".$conn->error);
}

$wf = $wf_res->fetch_assoc();

$steps_res = $conn->query("SELECT * FROM steps WHERE workflow_id=$workflow_id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Workflow Result</title>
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

.success {
    color:green;
    font-size:22px;
    font-weight:bold;
}

.fail {
    color:red;
    font-size:22px;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="box">

<h2 class="title">Workflow Result</h2>

<hr>

<h5>Workflow: <?php echo $wf['name']; ?></h5>

<hr>

<h5>Input Data</h5>
<p><b>Amount:</b> <?php echo $amount; ?></p>
<p><b>Country:</b> <?php echo $country; ?></p>

<hr>

<h5>Steps</h5>

<?php
if($steps_res && $steps_res->num_rows > 0){
    while($step=$steps_res->fetch_assoc()){
        echo "<p>✔ ".$step['name']." (".$step['step_type'].")</p>";
    }
} else {
    echo "<p>No Steps Found</p>";
}
?>

<hr>

<h3>Final Status</h3>

<?php
if($status == "APPROVED"){
    echo "<div class='success'>✅ APPROVED</div>";
} else {
    echo "<div class='fail'>❌ REJECTED</div>";
}
?>

<hr>

<a href="index.php" class="btn btn-dark">Go Dashboard</a>

</div>

</body>
</html>