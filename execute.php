<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Execute Workflow</title>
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
}
</style>
</head>

<body>

<div class="box">

<h2 class="title">Execute Workflow</h2>

<form method="post" action="workflow_dashboard.php">

<select name="workflow_id" class="form-control mb-2" required>
<option value="">Select Workflow</option>

<?php
$res = $conn->query("SELECT * FROM workflows");

if($res && $res->num_rows > 0){
    while($row=$res->fetch_assoc()){
        echo "<option value='{$row['id']}'>{$row['name']}</option>";
    }
} else {
    echo "<option>No Workflow Found</option>";
}
?>

</select>

<input name="amount" class="form-control mb-2" placeholder="Enter Amount" required>
<input name="country" class="form-control mb-2" placeholder="Enter Country" required>

<button type="submit" class="btn btn-success">Execute</button>
<a href="index.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>
</html>