<?php
$con = mysqli_connect("localhost","root","seedit","student",3309);
if(!$con){ die("DB fail:".mysqli_connect_error()); }

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['image'])){
    $image=$_FILES['image'];
    $title=pathinfo($image['name'],PATHINFO_FILENAME);
    $ext=pathinfo($image['name'],PATHINFO_EXTENSION);
    $newName="uploads/gallery_".time().".$ext";

    if(!is_dir('uploads')) mkdir('uploads',0777,true);

    if(move_uploaded_file($image['tmp_name'],$newName)){
        mysqli_query($con,"INSERT INTO gallery (title,image_path) VALUES ('".mysqli_real_escape_string($con,$title)."','$newName')");
        echo json_encode(['status'=>'success']);
    }else echo json_encode(['status'=>'error','msg'=>'Upload failed']);
}
mysqli_close($con);
?>
