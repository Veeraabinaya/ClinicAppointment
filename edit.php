<?php

include("includes/db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM appointments WHERE appointment_id='$id'");

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card shadow-lg">

<div class="card-header bg-warning">

<h3>✏ Edit Appointment</h3>

</div>

<div class="card-body">

<form action="update.php" method="POST">

<input type="hidden"
name="appointment_id"
value="<?php echo $row['appointment_id']; ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label>Patient ID</label>

<input type="text"
name="patient_id"
class="form-control"
value="<?php echo $row['patient_id']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Patient Name</label>

<input type="text"
name="patient_name"
class="form-control"
value="<?php echo $row['patient_name']; ?>"
required>

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Visit Date</label>

<input type="date"
name="visit_date"
class="form-control"
value="<?php echo $row['visit_date']; ?>">

</div>

<div class="col-md-6 mb-3">

<label>Follow-up Date</label>

<input type="date"
name="followup_date"
class="form-control"
value="<?php echo $row['followup_date']; ?>">

</div>

</div>

<div class="mb-3">

<label>Complaint</label>

<textarea
name="complaint"
class="form-control"><?php echo $row['complaint']; ?></textarea>

</div>

<div class="row">

<div class="col-md-6">

<label>Attended</label>

<select
name="attended"
class="form-select">

<option value="Yes" <?php if($row['attended']=="Yes") echo "selected"; ?>>Yes</option>

<option value="No" <?php if($row['attended']=="No") echo "selected"; ?>>No</option>

</select>

</div>

<div class="col-md-6">

<label>Contact</label>

<input
type="text"
name="contact"
class="form-control"
value="<?php echo $row['contact']; ?>">

</div>

</div>

<div class="mt-4 text-center">

<button class="btn btn-success">

💾 Update Appointment

</button>

<a href="index.php"
class="btn btn-secondary">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

</body>

</html>