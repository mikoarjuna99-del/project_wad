<?php
include 'db.php';
if(!isset($_GET['id'])) die("ID anggota tidak ditemukan.");
$id = intval($_GET['id']);
$sql = "SELECT * FROM members WHERE id=$id";
$result = $conn->query($sql);
if($result->num_rows==0) die("Anggota tidak ditemukan.");
$member = $result->fetch_assoc();
$photo = !empty($member['photo']) ? $member['photo'] : 'default.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($member['name']); ?> - Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f4f9; font-family: Arial; padding:50px; }
.profile-card { display: flex; max-width:700px; margin:0 auto; background:#fff; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1); padding:30px; }
.profile-photo { flex:0 0 150px; margin-right:30px; }
.profile-photo img { width:150px; height:150px; border-radius:50%; object-fit:cover; }
.profile-info { flex:1; }
.profile-info h2 { margin-top:0; margin-bottom:20px; }
.btn-back { margin-top:20px; float:right; }
</style>
</head>
<body>

<div class="profile-card">
<div class="profile-photo">
<img src="uploads/<?php echo htmlspecialchars($photo); ?>" alt="Avatar">
</div>
<div class="profile-info">
<h2><?php echo htmlspecialchars($member['name']); ?></h2>
<p><strong>Student ID:</strong> <?php echo htmlspecialchars($member['student_id']); ?></p>
<p><strong>Major:</strong> <?php echo htmlspecialchars($member['major']); ?></p>
<p><strong>Batch:</strong> <?php echo htmlspecialchars($member['batch']); ?></p>
<p><strong>Background:</strong><br><?php echo nl2br(htmlspecialchars($member['background'])); ?></p>
<a href="edit.php?id=<?php echo $member['id']; ?>" class="btn btn-warning">Edit</a>
<a href="delete.php?id=<?php echo $member['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin hapus?')">Delete</a>
<a href="index.php" class="btn btn-primary btn-back">Back to Members</a>
</div>
</div>

</body>
</html>