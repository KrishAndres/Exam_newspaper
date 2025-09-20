<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit();
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
  exit();
}  
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Category Management - School News</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <style>
    :root {
      --primary: #1ABC9C;
      --secondary: #16A085;
      --light: #F9F9FB;
      --dark: #333333;
    }

    body {
      font-family: "Nunito", sans-serif;
      background-color: var(--light);
      color: var(--dark);
    }

    .navbar {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .page-header {
      text-align: center;
      margin: 30px 0;
      color: var(--primary);
      font-weight: 800;
      position: relative;
    }

    .page-header::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      border-radius: 2px;
    }

    .dashboard-container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 20px;
    }

    .category-card {
      background-color: white;
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 30px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      border-left: 5px solid var(--primary);
    }

    .card-title {
      color: var(--primary);
      font-weight: 700;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
    }

    .card-title i {
      margin-right: 10px;
      font-size: 1.5rem;
    }

    .form-control {
      border-radius: 12px;
      padding: 15px;
      border: 2px solid #e1e5eb;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.2rem rgba(26, 188, 156, 0.25);
    }

    .btn-primary {
      background: var(--primary);
      border: none;
      border-radius: 12px;
      padding: 12px 25px;
      font-weight: 700;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(26, 188, 156, 0.4);
    }

    .btn-primary:hover {
      background: var(--secondary);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(22, 160, 133, 0.5);
    }

    .table {
      border-radius: 12px;
      overflow: hidden;
    }

    .table thead {
      background-color: var(--primary);
      color: #fff;
    }

    .table td, .table th {
      vertical-align: middle !important;
    }

    .empty-state {
      text-align: center;
      padding: 40px 20px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
      font-size: 4rem;
      color: #ddd;
      margin-bottom: 20px;
    }

    .empty-state h4 {
      color: #888;
      font-weight: 600;
    }
  </style>
</head>

<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="dashboard-container">
    <h1 class="page-header">Category Management</h1>

    <!-- Create Category -->
    <div class="category-card">
      <h3 class="card-title"><i class="fas fa-plus-circle"></i> Add New Category</h3>

      <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
            if ($_SESSION['status'] == "200") {
                echo "<h6 class='text-center text-success'>{$_SESSION['message']}</h6>";
            } else {
                echo "<h6 class='text-center text-danger'>{$_SESSION['message']}</h6>"; 
            }
            unset($_SESSION['message']);
            unset($_SESSION['status']);
        }
      ?>

      <form action="core/handleForms.php" method="POST">
        <div class="form-row align-items-end">
          <div class="col-md-9">
            <input type="text" class="form-control" name="category_name" placeholder="Enter category name" required>
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-block" name="insertCategoryBtn">
              <i class="fas fa-save mr-2"></i> Submit
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- Category List -->
    <div class="category-card">
      <h3 class="card-title"><i class="fas fa-list"></i> Existing Categories</h3>
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>Category Name</th>
            <th>Articles Count</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $categories = $categoryObj->getCategoriesAndArticleCount(); ?>
          <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
              <tr>
                <td><?= htmlspecialchars($category['category_name']) ?></td>
                <td><?= htmlspecialchars($category['article_count']) ?></td>
                <td>
                  <a href="category-management.php?editCategoryId=<?= $category['category_id'] ?>" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <a href="category-management.php?deleteCategoryId=<?= $category['category_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?');">
                    <i class="fas fa-trash"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3">
                <div class="empty-state">
                  <i class="fas fa-folder-open"></i>
                  <h4>No categories available</h4>
                </div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
