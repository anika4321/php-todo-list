<?php
include "include/header.php";
include "database/env.php";
$query = "SELECT * FROM `all_todo` ORDER BY id DESC";
$res = mysqli_query(mysql: $conn,query: $query);
$todos = mysqli_fetch_all(result: $res,mode: 1);

?>

<div class="container">
    <div class="card border-0">
    <?php

    foreach($todos as $todo){
    ?>
        <div class="card-body bg-info-subtle mb-4">

            <!-- Title + Deadline -->
            <div class="hader d-flex justify-content-between align-items-center">
                <h4 class="card-title"><?= $todo['title'] ?> - <span class="badge text-<?= $todo['is_complete'] ? 'success' : 'warning' ?> bg-<?= $todo['is_complete'] ? 'success' : 'warning' ?>-subtle"><?= $todo['is_complete'] ? 'Completed' : 'Pending' ?></span></h4>
                <span class="badge bg-warning text-dark">Deadline: <?= $todo['deadline'] ?></span>
            </div>

            <!-- Details -->
            <div class="main">
                <p class="card-text mt-2">
                    <?= $todo['detail'] ?>
                </p>
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2 mt-3 footer">

                <a 
                 class="<?= $todo['is_complete'] ? 'disabled' : '' ?> btn btn-success btn-sm"
                 href="action.php?id=<?= $todo['id']; ?>&type=complete" 
                 onclick="runConfetti(event)">
                    ✔ Complete
                </a>

                <a class="<?= $todo['is_complete'] ? 'disabled' : '' ?> btn btn-primary btn-sm" href="">
                    ✏ Edit
                </a>

                <a class="<?= $todo['is_complete'] ? 'disabled' : '' ?> btn btn-danger btn-sm" href="action.php?id=<?= $todo['id']; ?>&type=delete">
                    🗑 Delete
                </a>

            </div>

        </div>
    <?php
        }
    ?>
      
    </div>
</div>

<?php
include "include/footer.php";
?>
 