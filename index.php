<?php
// --- DATABASE CONNECTION & LOGIC (Same as before) ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Logic variables
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Build Query
$whereClause = "";
if (!empty($search)) {
    $whereClause = "WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
}

// Get Total Count for Pagination
$countSql = "SELECT COUNT(id) AS total FROM posts $whereClause";
$countResult = $conn->query($countSql);
$totalRow = $countResult->fetch_assoc();
$totalPosts = $totalRow['total'];
$totalPages = ceil($totalPosts / $limit);

// Get Actual Data
$sql = "SELECT * FROM posts $whereClause ORDER BY created_at DESC LIMIT $start, $limit";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Blog Search</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f0f2f5; /* Light grey background for less eye strain */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Navbar styling */
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Card styling - The "Paper" look */
        .post-card {
            border: none;
            border-radius: 12px;
            background: #fff;
            transition: all 0.3s ease; /* Smooth animation */
            margin-bottom: 25px;
            border-left: 5px solid transparent;
        }

        /* Hover Effect: Lift card and show shadow */
        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border-left: 5px solid #0d6efd; /* Blue accent on hover */
        }

        /* Typography */
        .post-title {
            font-weight: 700;
            color: #2c3e50;
        }
        
        .post-meta {
            font-size: 0.85rem;
            color: #95a5a6;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        /* Search Box Styling */
        .search-container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 3rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-journal-text"></i> DevBlog
            </a>
        </div>
    </nav>

    <div class="container mt-5">
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="search-container text-center">
                    <h2 class="mb-3 fw-light">Explore our latest articles</h2>
                    <form action="index.php" method="GET" class="d-flex gap-2 justify-content-center">
                        <input type="text" name="search" class="form-control form-control-lg w-75" 
                               placeholder="Type to search..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-primary btn-lg px-4">Search</button>
                        <?php if($search): ?>
                            <a href="index.php" class="btn btn-outline-secondary btn-lg">Reset</a>
                        <?php endif; ?>
                    </form>
                    <?php if($search): ?>
                        <div class="mt-2 text-muted small">
                            Found <?php echo $totalPosts; ?> result(s) for "<strong><?php echo htmlspecialchars($search); ?></strong>"
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="card post-card p-4">
                            <div class="card-body">
                                <div class="post-meta">
                                    📅 <?php echo date("F j, Y", strtotime($row['created_at'])); ?>
                                </div>
                                <h3 class="post-title mb-3">
                                    <a href="#" class="text-decoration-none text-dark stretched-link">
                                        <?php echo htmlspecialchars($row['title']); ?>
                                    </a>
                                </h3>
                                <p class="card-text text-secondary">
                                    <?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 180))); ?>...
                                </p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <h4 class="text-muted">No posts found 🤔</h4>
                        <p>Try searching for something else or <a href="index.php">view all posts</a>.</p>
                    </div>
                <?php endif; ?>

                <?php if ($totalPages > 1): ?>
                <nav aria-label="Page navigation" class="mb-5">
                    <ul class="pagination pagination-lg justify-content-center">
                        <li class="page-item <?php if($page <= 1){ echo 'disabled'; } ?>">
                            <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo $search; ?>">
                                &laquo;
                            </a>
                        </li>
                        
                        <?php for($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php if($page == $i){ echo 'active'; } ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?php if($page >= $totalPages){ echo 'disabled'; } ?>">
                            <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo $search; ?>">
                                &raquo;
                            </a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>