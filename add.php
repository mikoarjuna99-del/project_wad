<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['name'];
    $student_id=$_POST['student_id'];
    $major=$_POST['major'];
    $batch=$_POST['batch'];
    $background=$_POST['background'];
    $photo='default.png';
    if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){
        $ext=pathinfo($_FILES['photo']['name'],PATHINFO_EXTENSION);
        $photo=uniqid().'.'.$ext;
        move_uploaded_file($_FILES['photo']['tmp_name'],'uploads/'.$photo);
    }
    $sql="INSERT INTO members (name,student_id,major,batch,background,photo) VALUES ('$name','$student_id','$major','$batch','$background','$photo')";
    if($conn->query($sql)===TRUE){
        header("Location:index.php");exit;
    }else{echo "Error: ".$conn->error;}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Member</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f4f9;font-family:Arial;padding:50px;}
.form-card{max-width:500px;margin:0 auto;background:#fff;padding:30px;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
</style>
</head>
<body>
<div class="form-card">
<h2 class="text-center mb-4">Add New Member</h2>
<form method="post" action="" enctype="multipart/form-data">
<div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
<div class="mb-3"><label>Student ID</label><input type="text" name="student_id" class="form-control" required></div>
<div class="mb-3"><label>Major</label><input type="text" name="major" class="form-control"></div>
<div class="mb-3"><label>Batch</label><input type="text" name="batch" class="form-control"></div>
<div class="mb-3"><label>Background</label><textarea name="background" rows="5" class="form-control"></textarea></div>
<div class="mb-3"><label>Photo</label><input type="file" name="photo" class="form-control"></div>
<button type="submit" class="btn btn-success w-100">Add Member</button>
<a href="index.php" class="btn btn-primary w-100 mt-2">Back to Members</a>
</form>
</div>
</body>
</html>
