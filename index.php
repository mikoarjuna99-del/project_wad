<?php
include 'db.php';
$sql = "SELECT * FROM members";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Group Members</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f4f9; font-family: Arial; }
.card-profile { text-align: center; border-radius: 15px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); background: #fff; margin-bottom: 20px; transition: transform 0.2s; }
.card-profile:hover { transform: translateY(-5px); }
.card-profile img { width: 80px; height: 80px; border-radius: 50%; margin-bottom: 10px; object-fit: cover; }
.btn-read { background: #1abc9c; color: #fff; border-radius: 20px; padding: 5px 15px; text-decoration: none; }
.btn-read:hover { background: #16a085; color: #fff; }
.btn-add-floating { position: fixed; top: 20px; right: 20px; z-index: 1000; border-radius: 50px; padding: 10px 20px; }
</style>
</head>
<body>

<a href="add.php" class="btn btn-primary btn-lg btn-add-floating">Add New Member</a>

<div class="container mt-5">
<h1 class="text-center mb-5">Group Members</h1>
<div class="row justify-content-center">
<?php if($result->num_rows>0): ?>
<?php while($row = $result->fetch_assoc()): ?>
<div class="col-md-3 col-sm-6">
<div class="card-profile">
<?php $photo = !empty($row['photo']) ? $row['photo'] : 'default.png'; ?>
<img src="uploads/<?php echo htmlspecialchars($photo); ?>" alt="Avatar">
<h5><?php echo htmlspecialchars($row['name']); ?></h5>
<a href="view.php?id=<?php echo $row['id']; ?>" class="btn-read">Read Profile</a>
</div>
</div>
<?php endwhile; ?>
<?php else: ?>
<p class="text-center">No members found.</p>
<?php endif; ?>
</div>
</div>

</body>
</html>