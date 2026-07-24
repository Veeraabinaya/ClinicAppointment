<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Appointment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card shadow-lg border-0">

<div class="card-header bg-primary text-white">

<h3>🩺 Patient Appointment Registration</h3>

</div>

<div class="card-body">

<form action="save.php" method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label>Patient ID</label>

<input type="text"
name="patient_id"
class="form-control"
placeholder="Ex : P101"
required>

</div>

<div class="col-md-6 mb-3">

<label>Patient Name</label>

<input type="text"
name="patient_name"
class="form-control"
placeholder="Enter Patient Name"
required>

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Visit Date</label>

<input type="date"
name="visit_date"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Follow-up Date</label>

<input type="date"
name="followup_date"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label>Complaint</label>

<textarea
name="complaint"
class="form-control"
rows="3"
placeholder="Describe the patient's complaint"></textarea>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Attended</label>

<select
name="attended"
class="form-select">

<option value="Yes">Yes</option>

<option value="No">No</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Contact Number</label>

<input
type="text"
name="contact"
class="form-control"
maxlength="10"
placeholder="9876543210"
required>

</div>

</div>

<div class="text-center">

<button class="btn btn-success px-4">

💾 Save Appointment

</button>

<a href="index.php"
class="btn btn-secondary">

⬅ Back

</a>

</div>

</form>

</div>

</div>

</div>

</body>

</html>