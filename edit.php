<?php
include 'db.php';

$id = $_GET['id'];

// Ambil data anggota
$sql = "SELECT * FROM members WHERE id=$id";
$result = $conn->query($sql);
$member = $result->fetch_assoc();

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $student_id = $_POST['student_id'];
    $major = $_POST['major'];
    $batch = $_POST['batch'];
    $background = $_POST['background'];

    // Upload foto baru jika ada
    $photo = $member['photo']; // foto lama
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
    }

    $sql = "UPDATE members SET 
                name='$name', 
                student_id='$student_id', 
                major='$major', 
                batch='$batch', 
                background='$background',
                photo='$photo'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Member</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f4f4f9; font-family: Arial; padding: 50px; }
    .form-card {
        max-width: 500px;
        margin: 0 auto;
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .form-card img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
        margin: 0 auto 15px auto;
    }
    .btn-back {
        margin-top: 15px;
    }
</style>
</head>
<body>

<div class="form-card">
    <h2 class="text-center mb-4">Edit Member</h2>


    <form method="post" action="" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($member['name']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Student ID</label>
            <input type="text" name="student_id" value="<?php echo htmlspecialchars($member['student_id']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Major</label>
            <input type="text" name="major" value="<?php echo htmlspecialchars($member['major']); ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Batch</label>
            <input type="text" name="batch" value="<?php echo htmlspecialchars($member['batch']); ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Background</label>
            <textarea name="background" rows="5" class="form-control"><?php echo htmlspecialchars($member['background']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-success w-100">Update Member</button>
        <a href="index.php" class="btn btn-primary w-100 btn-back">Back to Members</a>
    </form>
</div>

</body>
</html>