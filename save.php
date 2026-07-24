<?php

include("includes/db.php");

$patient_id=$_POST['patient_id'];
$patient_name=$_POST['patient_name'];
$visit_date=$_POST['visit_date'];
$complaint=$_POST['complaint'];
$followup_date=$_POST['followup_date'];
$attended=$_POST['attended'];
$contact=$_POST['contact'];

$sql="INSERT INTO appointments
(patient_id,patient_name,visit_date,complaint,followup_date,attended,contact)

VALUES

('$patient_id',
'$patient_name',
'$visit_date',
'$complaint',
'$followup_date',
'$attended',
'$contact')";

if(mysqli_query($conn,$sql))
{

header("Location:index.php");

}

else
{

echo "Error : ".mysqli_error($conn);

}

?>