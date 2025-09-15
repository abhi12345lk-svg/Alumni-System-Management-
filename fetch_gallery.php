<?php
$con = mysqli_connect("localhost","root","seedit","student",3309);
if(!$con){ die("DB fail:".mysqli_connect_error()); }

$result = mysqli_query($con,"SELECT * FROM gallery ORDER BY created_at DESC");
$data=[];
while($row=mysqli_fetch_assoc($result)){
    $data[]=$row;
}
echo json_encode($data);
mysqli_close($con);
?>
