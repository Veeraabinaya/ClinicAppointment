<?php
include("includes/db.php");

$sql = "SELECT * FROM appointments ORDER BY visit_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Clinic Appointment Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body style="background:#eef5f9;">

<div class="container mt-5">
    <?php

$total=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM appointments"));

$visited=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM appointments WHERE attended='Yes'"));

$missed=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM appointments WHERE attended='No'"));

$today=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM appointments WHERE visit_date=CURDATE()"));

?>

<div class="row mb-4">

<div class="col-md-3">

<div class="card shadow border-0 bg-primary text-white">

<div class="card-body text-center">

<h5>Total Patients</h5>

<h2><?php echo $total['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0 bg-success text-white">

<div class="card-body text-center">

<h5>Visited</h5>

<h2><?php echo $visited['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0 bg-danger text-white">

<div class="card-body text-center">

<h5>Missed</h5>

<h2><?php echo $missed['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0 bg-warning text-dark">

<div class="card-body text-center">

<h5>Today's Visits</h5>

<h2><?php echo $today['total']; ?></h2>

</div>

</div>

</div>

</div>

<div class="card shadow-lg">

<div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

<h3>🏥 Clinic Appointment Register</h3>

<a href="add.php" class="btn btn-light">
+ New Appointment
</a>

</div>

<div class="card-body">

<input
type="text"
id="search"
class="form-control mb-3"
placeholder="🔍 Search Patient Name">

<div class="table-responsive">

<table class="table table-bordered table-hover text-center" id="patientTable">

<thead class="table-success">

<tr>

<th>ID</th>

<th>Patient ID</th>

<th>Patient Name</th>

<th>Visit Date</th>

<th>Follow-up</th>

<th>Status</th>

<th>Contact</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0)
{

while($row=mysqli_fetch_assoc($result))
{

if($row['attended']=="Yes")
{
$status="<span class='badge bg-success'>Visited</span>";
}
else
{
$status="<span class='badge bg-danger'>Missed</span>";
}

?>

<tr>

<td><?php echo $row['appointment_id']; ?></td>

<td><?php echo $row['patient_id']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['visit_date']; ?></td>

<td><?php echo $row['followup_date']; ?></td>

<td><?php echo $status; ?></td>

<td><?php echo $row['contact']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['appointment_id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete.php?id=<?php echo $row['appointment_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this appointment?')">
Delete
</a>

</td>

</tr>

<?php
}

}
else
{
?>

<tr>

<td colspan="8" class="text-danger">
No Appointment Records Found
</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<script>

document.getElementById("search").addEventListener("keyup", function(){

let value=this.value.toUpperCase();

let rows=document.querySelectorAll("#patientTable tbody tr");

rows.forEach(function(row){

let name=row.cells[2].textContent.toUpperCase();

if(name.indexOf(value)>-1)
row.style.display="";
else
row.style.display="none";

});

});

</script>

</body>

</html>