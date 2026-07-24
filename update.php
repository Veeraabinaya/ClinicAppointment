<?php

include("includes/db.php");

$id=$_POST['appointment_id'];

$patient_id=$_POST['patient_id'];

$patient_name=$_POST['patient_name'];

$visit_date=$_POST['visit_date'];

$complaint=$_POST['complaint'];

$followup_date=$_POST['followup_date'];

$attended=$_POST['attended'];

$contact=$_POST['contact'];

$sql="UPDATE appointments SET

patient_id='$patient_id',

patient_name='$patient_name',

visit_date='$visit_date',

complaint='$complaint',

followup_date='$followup_date',

attended='$attended',

contact='$contact'

WHERE appointment_id='$id'";

if(mysqli_query($conn,$sql))
{

header("Location:index.php");

}
else
{

echo "Update Failed";

}

?>