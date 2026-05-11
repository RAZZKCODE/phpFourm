<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>View Threads</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>

<body>
    <?php include "Part/_navbar.php"; ?>
    <?php include "Part/db_connect.php"; ?>

    <?php
    // Get the thread ID from the URL
    $thread_id = $_GET['threadid'] ?? null;

    // Fetch thread details from the database
    if ($thread_id) {
        $sql = "SELECT * FROM `E-idea` WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $thread_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $thread = $result->fetch_assoc();

        if ($thread) {
            echo '
            <div class="container my-4">
                <h1 class="text-center">' . htmlspecialchars($thread['card_title']) . '</h1>
                <p class="mt-4">' . htmlspecialchars($thread['card_description']) . '</p>
                <hr>
                <p class="text-muted">Posted on: ' . htmlspecialchars($thread['timestamp']) . '</p>
            </div>';
        } else {
            echo '<div class="container my-4">
                <h3 class="text-center text-danger">Thread Not Found!</h3>
            </div>';
        }
    } else {
        echo '<div class="container my-4">
            <h3 class="text-center text-danger">No Thread ID Provided!</h3>
        </div>';
    }
    ?>

    <?php include "Part/_footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
        integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"
        integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6"
        crossorigin="anonymous"></script>
</body>

</html>
