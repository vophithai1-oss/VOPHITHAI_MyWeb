
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($title ?? "TechStore Admin") ?>
    </title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: calc(100vh - 110px);
        }

        .sidebar .list-group-item {
            padding: 15px 20px;
        }

        .sidebar .list-group-item:hover {
            background-color: #e9ecef;
        }

        .main-content {
            min-height: calc(100vh - 110px);
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- nhúng Header -->
    <?php require __DIR__ . "/header.php"; ?>

    <!-- Main -->
    <div class="container-fluid flex-grow-1">

        <div class="row h-100">

            <!-- nhúng Sidebar -->
            <aside class="col-md-3 col-lg-2 bg-white border-end p-0 sidebar">

                <?php require __DIR__ . "/sidebar.php"; ?>

            </aside>

            <!-- Content -->
            <main class="col-md-9 col-lg-10 p-4 main-content">

                <?= $content ?? "" ?>

            </main>

        </div>

    </div>

    <!-- nhúng Footer -->
    <?php require __DIR__ . "/footer.php"; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>
