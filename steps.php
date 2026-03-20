<?php include "config.php"; ?>

<?php
if(isset($_POST['save'])){
    $wf = $_POST['workflow'];
    $name = $_POST['name'];
    $type = $_POST['step_type'];

    if(empty($wf)){
        echo "<script>alert('Please create Workflow first');</script>";
    } else {
        $sql = "INSERT INTO steps(workflow_id, name, step_type) 
                VALUES($wf, '$name', '$type')";

        if($conn->query($sql)){
            echo "<script>alert('Step Saved Successfully');</script>";
        } else {
            echo "Error: ".$conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Steps</title>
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
    width:650px;
    background:#ffe4e1;
    padding:30px;
    border-radius:20px;
    border:2px solid #ffb6c1;
    text-align:center;
}

.title {
    color:#ff7f50;
    font-weight:bold;
    margin-bottom:15px;
}

table {
    margin-top:15px;
}
</style>
</head>

<body>

<div class="box">

<h2 class="title">Steps</h2>

<form method="post">

<select name="workflow" class="form-control mb-2" required>
<option value="">Select Workflow</option>

<?php
$res = $conn->query("SELECT * FROM workflows");

if($res && $res->num_rows > 0){
    while($r=$res->fetch_assoc()){
        echo "<option value='{$r['id']}'>{$r['name']}</option>";
    }
} else {
    echo "<option>No Workflow Found</option>";
}
?>

</select>

<input name="name" class="form-control mb-2" placeholder="Step Name" required>

<select name="step_type" class="form-control mb-2" required>
<option value="">Select Type</option>
<option value="Approval">Approval</option>
<option value="Verification">Verification</option>
<option value="Processing">Processing</option>
</select>

<button name="save" class="btn btn-success">Save</button>
<a href="index.php" class="btn btn-secondary">Back</a>

</form>

<hr>

<h5>Saved Steps</h5>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Workflow</th>
<th>Name</th>
<th>Type</th>
</tr>

<?php
$res = $conn->query("SELECT s.*, w.name as wf 
                     FROM steps s 
                     LEFT JOIN workflows w ON s.workflow_id = w.id");

if($res && $res->num_rows > 0){
    while($row=$res->fetch_assoc()){
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['wf']}</td>
        <td>{$row['name']}</td>
        <td>{$row['step_type']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4' style='color:red;'>⚠️ No Steps Added Yet</td></tr>";
}
?>

</table>

</div>

</body>
</html>