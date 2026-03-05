<?php
include "DBConnection.php";
if($_POST['news']==1){
    if (empty($_POST["id"])) {
        echo 0;
    } else {
        $id = $_POST["id"];
        if($_POST['act']==1){
            $sql_stmt = "UPDATE news SET status='active' WHERE id=$id"; 
        }
        elseif($_POST['act']==0){
            $sql_stmt = "UPDATE news SET status='inactive' WHERE id=$id"; 
        }
        elseif($_POST['act']==2){
            $sql_stmt = "DELETE from news WHERE id=$id"; 
        }
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo 1;
        }
        else{
            echo 0;
        }
    }
}
if($_POST['event']==1){
    if (empty($_POST["id"])) {
        echo 0;
    } else {
        $id = $_POST["id"];
        if($_POST['act']==1){
            $sql_stmt = "UPDATE events SET status='active' WHERE id=$id"; 
        }
        elseif($_POST['act']==0){
            $sql_stmt = "UPDATE events SET status='inactive' WHERE id=$id"; 
        }
        elseif($_POST['act']==2){
            $sql_stmt = "DELETE from events WHERE id=$id"; 
        }
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo 1;
        }
        else{
            echo 0;
        }
    }
}
if($_POST['blurb']==1){
    if (empty($_POST["id"])) {
        echo 0;
    } else {
        $id = $_POST["id"];
        if($_POST['act']==1){
            $sql_stmt = "UPDATE explore SET status='active' WHERE id=$id"; 
        }
        elseif($_POST['act']==0){
            $sql_stmt = "UPDATE explore SET status='inactive' WHERE id=$id"; 
        }
        elseif($_POST['act']==2){
            $sql_stmt = "DELETE from explore WHERE id=$id"; 
        }
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo 1;
        }
        else{
            echo 0;
        }
    }
}
if($_POST['team']==1){
    if (empty($_POST["id"])) {
        echo 0;
    } else {
        $id = $_POST["id"];
        
        if($_POST['act']==2){
            $sql_stmt = "DELETE from team WHERE id=$id"; 
        }
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo 1;
        }
        else{
            echo 0;
        }
    }
}
if($_POST['quiz']==1){
    if (empty($_POST["id"])) {
        echo 0;
    } else {
        $id = $_POST["id"];
        
        if($_POST['act']==2){
            $sql_stmt = "DELETE from quiz WHERE id=$id"; 
        }
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo 1;
        }
        else{
            echo 0;
        }
    }
}
if($_POST['funders']==1){
    if (empty($_POST["id"])) {
        echo 0;
    } else {
        $id = $_POST["id"];
        
        if($_POST['act']==2){
            $sql_stmt = "DELETE from funders WHERE id=$id"; 
        }
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo 1;
        }
        else{
            echo 0;
        }
    }
}
if($_POST['myth']==1){
    if (empty($_POST["id"])) {
        echo 0;
    } else {
        $id = $_POST["id"];
        $sql_stmt = "DELETE from myth_bust WHERE id=$id"; 
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo 1;
        }
        else{
            echo 0;
        }
    }
}
if($_POST['creative']==1){
    if (empty($_POST["id"])) {
        echo 0;
    } else {
        $id = $_POST["id"];
        $sql_stmt = "DELETE from creative_media WHERE id=$id"; 
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo 1;
        }
        else{
            echo 0;
        }
    }
}
?>