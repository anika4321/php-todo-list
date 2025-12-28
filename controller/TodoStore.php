<?php
session_start();
$title = $_REQUEST['title'];
$detail = $_REQUEST['detail'];
$deadline = $_REQUEST['deadline'];
$errors = [];

//* Title Validate
if(empty($title)){
    $errors['title_error'] = "Title is required";
} else if(strlen(string: $title) > 60 ){
    $errors['title_error'] = "Title can not be greater than 60 charecter";
}

//* Description Validation
if(strlen(string: $detail) > 100){
    $errors['detail_error'] = "Detail can not be greater than 100 charecter";
}

//* Error Occured
if(count(value: $errors) > 0){
    //* Redirect with errors
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_REQUEST;
    header(header: "Location: ../index.php");
} else{
    include "../database/env.php";
    $query = "INSERT INTO `all_todo`(`title`, `detail`, `deadline`) VALUES ('$title','$detail','$deadline')";
    $res = mysqli_query(mysql: $conn,query: $query);

    if($res){
        $_SESSION['msg'] = [
            'type' => 'success',
            'content' => 'Todo added successfully'
        ];
        header(header: "Location: ../all-todo.php");
    }
}