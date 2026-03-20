<?php include "config.php"; ?>

<?php
if(isset($_POST['save'])){
    $name = $_POST['name'];

    if($conn->query("INSERT INTO workflows(name) VALUES('$name')")){
        echo "<script>alert('Saved Successfully');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Workflows</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#fff0f5;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container-box {
    width:500px;
    text-align:center;
    background:#ffe4e1;
    padding:30px;
    border-radius:20px;
    border:2px solid #ffb6c1;
}

.title {
    color:#ff7f50;
    font-weight:bold;
    margin-bottom:20px;
}
</style>

</head>
<body>

<div class="container-box">

<h2 class="title">Workflow</h2>

<form method="post">
<input name="name" class="form-control mb-3" placeholder="Enter Workflow Name" required>

<button name="save" class="btn btn-success">Save</button>
<a href="index.php" class="btn btn-secondary">Back</a>
</form>

<hr>

<h5>Saved Workflows</h5>

<table class="table table-bordered">
<tr><th>ID</th><th>Name</th></tr>

<?php
$res = $conn->query("SELECT * FROM workflows");
while($row=$res->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    </tr>";
}
?>

</table>

</div>

</body>
</html>