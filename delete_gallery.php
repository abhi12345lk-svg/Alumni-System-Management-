<?php
$con = mysqli_connect("localhost","root","seedit","student",3309);
if(!$con){ die("DB fail:".mysqli_connect_error()); }

$id = intval($_GET['id'] ?? 0);
if($id){
    $res=mysqli_query($con,"SELECT image_path FROM gallery WHERE id=$id");
    if($row=mysqli_fetch_assoc($res)){
        if(file_exists($row['image_path'])) unlink($row['image_path']);
    }
    mysqli_query($con,"DELETE FROM gallery WHERE id=$id");
    echo json_encode(['status'=>'success']);
}else echo json_encode(['status'=>'error','msg'=>'Invalid ID']);

mysqli_close($con);
?>
