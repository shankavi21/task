<?php 
include 'config.php'; 

// Get search value from GET request
$search = isset($_GET['search']) ? $_GET['search'] : '';

// SQL to filter based on search
$sql = "SELECT * FROM entries 
        WHERE name LIKE '%$search%' OR email LIKE '%$search%' 
        ORDER BY id DESC"; 
$result = $conn->query($sql); 
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Entries - Your Project Title</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 30px;
        }
        .search-box {
            max-width: 400px;
        }
    </style>
</head>
<body>
<div class="container mt-5">

    <h2 class="text-center">All Entries</h2>

    <!-- Search Form -->
    <form method="GET" class="d-flex mb-4 search-box mx-auto">
        <input type="text" name="search" class="form-control me-2" 
               placeholder="Search by Name or Email" 
               value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if(!empty($search)) { ?>
            <a href="view.php" class="btn btn-secondary ms-2">Reset</a>
        <?php } ?>
    </form>

    <!-- Entries Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th> <!-- Add Action column -->
                </tr>
            </thead>
            <tbody>
            <?php 
            if ($result->num_rows > 0) { 
                while($row = $result->fetch_assoc()) { 
            ?> 
                <tr>
                    <td><?php echo $row['id']; ?></td> 
                    <td><?php echo htmlspecialchars($row['name']); ?></td> 
                    <td><?php echo htmlspecialchars($row['email']); ?></td> 
                    <td><?php echo htmlspecialchars($row['phone']); ?></td> 
                    <td>
                        <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
            <?php 
                } 
            } else { 
                echo "<tr><td colspan='5' class='text-center'>No entries found</td></tr>"; 
            } 
            ?> 
            </tbody>
        </table>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
