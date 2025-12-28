<?php
include "include/header.php";
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
?>

    <div class="col-lg-5 mx-auto mt-5 shadow-lg rounded">
        <div class="card">
            <div class="card-header bg-black text-white"><h5>Add Todo</h5></div>
            <div class="card-body bg-info-subtle">
                <form action="./controller/TodoStore.php" method="POST">
                    <div class="form-group">
                        <input value="<?= $old['title'] ?? '' ?>" type="text" placeholder="Todo Titel" class="form-control <?= isset($errors['title_error']) ? 'is-invalid' : '' ?>" name="title">
                        <span class="text-danger"><?= $errors['title_error'] ?? null ?></span>
                    </div>
                    <div class="form-group my-2">
                        <input value="<?= $old['detail'] ?? '' ?>" type="text" name="detail" placeholder="Todo Description" class="form-control <?= isset($errors['detail_error']) ? 'is-invalid' : '' ?>">
                        <span class="text-danger"><?= $errors['detail_error'] ?? null ?></span>
                    </div>
                    <div class="form-group my-2">
                        <label><h5>Deadline</h5></label>
                        <input value="<?= $old['deadline'] ?? '' ?>" type="date" class="form-control" name="deadline">
                    </div>
                    <button class="btn btn-info text-black">Submit</button>
                </form>
            </div>
        </div>
    </div>

<?php
include "include/footer.php";
?>
 