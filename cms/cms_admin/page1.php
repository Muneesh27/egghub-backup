<?php
include "DBConnection.php";
if(isset($_SESSION['username'])){
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Egghub Admin</title>
    <meta name="description" content="Egghub Admin">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="/assets/images/logo/iconlogo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.0/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/design.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.js"></script>
    <script src="https://netdna.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.js"></script>
    <link href="assets/summernote-0.8.12-dist/dist/summernote.css" rel="stylesheet">
    <script src="assets/summernote-0.8.12-dist/dist/summernote.js"></script>
    
</head>
<style>

.input_field input[type="text"]{
    /* border: none; */
    border: 1px solid #e78524;
    border-radius: 6px;
}
.input_field textarea{
    border: 1px solid #e78524;
    margin-left: 25px;
    border-radius: 6px;
}
.input_field{
    margin: 20px;
    width: 50%;
    display: inline-flex;
}
</style>
<body>
    <?php
    if(isset($_POST['submit'])){
        
        $allowed_image_extension = array(
            "png",
            "jpg",
            "jpeg"
        );
        
        $info = pathinfo($_FILES['image']['name']);
        $file_extension = $info['extension']; 
        
        
        if (! file_exists($_FILES["image"]["tmp_name"])) {
            
            $sql_stmt = "update page set head='".$_POST['headline']."',page_content='".$_POST['body']."',right_content='".$_POST['tagline']."' where page='".$_GET['page']."' and type='".$_GET['type']."'"; 
            $result = mysqli_query($db,$sql_stmt);
            if($result){
                echo "<script type='text/javascript'>alert('submitted successfully');</script>";
            }
            else{
                echo "<script type='text/javascript'>alert('Problem in storing data')</script>";
            }
        }
        else if (! in_array($file_extension, $allowed_image_extension)) {
            echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
        } 
        else{
            $info = pathinfo($_FILES['image']['name']);
            $ext = $info['extension']; 
            $t=time();
            $newname = $t."page_image.".$ext; 

            $target = 'assets/'.$newname;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                $target = 'cms_admin/'.$target;
                $sql_stmt = "update page set image='".$target."',head='".$_POST['headline']."',page_content='".$_POST['content']."',right_content='".$_POST['right_content']."',right_head='".$_POST['right_bread']."',right_link='".$_POST['right_link']."',left_head='".$_POST['left_bread']."',left_content='".$_POST['left_content']."',left_link='".$_POST['left_link']."' where page='".$_GET['page']."'"; 
                $result = mysqli_query($db,$sql_stmt);
                if($result){
                    echo "<script type='text/javascript'>alert('submitted successfully!');</script>";
                }
                else{
                    echo "<script type='text/javascript'>alert('Problem in storing data')</script>";
                }
            } else {
                echo "<script type='text/javascript'>alert('Problem in uploading image files.')</script>";
            }
        }
        
    }
    ?>
    <?php
        include "aside.php";
    ?>
    <div id="right-panel" class="right-panel">
        <?php
            include "header.php";
        ?>
        <div class="content">
            <div class="animated fadeIn">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Edit</strong>
                    </div>
                    <div class="card-body">
                    <div class="contents">
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                    <label>Banner Image </label>
                                </div>
                                <?php
                                    
                                    $sqlselect = "SELECT * FROM page where page='".$_GET['page']."'";
                                    $retval = mysqli_query( $db, $sqlselect );
                                    $row=mysqli_fetch_array($retval);
                                    
                                ?>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 form-div">
                                    <!-- <a href="profiles.php">View all profiles</a> -->
                                    <!-- <form action="" method="post" enctype="multipart/form-data"> -->
                                        <h2 class="text-center mb-3 mt-3">Select Image</h2>
                                        
                                        <div class="form-group text-center" style="position: relative;" >
                                            <span class="img-div">
                                            <div class="text-center img-placeholder"  onClick="triggerClick()">
                                                <h4>Update image</h4>
                                            </div>
                                            <img src="<?php echo $row[2];?>" onClick="triggerClick()" id="profileDisplay" form="contentform">
                                            </span>
                                            <input type="file" name="image" form="contentform" onChange="displayImage(this)" id="profileImage" class="form-control" style="display: none;">
                                        </div>
                                        <div class="form-group">
                                            <?php if (!empty($msg)): ?>
                                                <div class="alert <?php echo $msg_class ?>" role="alert">
                                                    <?php echo $msg; ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                        </div>
                                    
                                </div>
                            </div>
                            <textarea rows="1" cols="10" name="page" form="contentform" style="display:none">Supply</textarea>
                            <label>Headline</label>
                            <textarea class="summernote" rows="10" cols="90" name="headline" form="contentform">
                                <?php
                                    echo $row[3];
                                ?>
                            </textarea><br/><br/>
                            <label>Content</label>
                            <textarea class="summernote" rows="10" cols="90" name="content" form="contentform">
                                <?php
                                    echo $row[5];
                                ?>
                            </textarea><br/><br/>
                            <p>Add multiple options with # seperated</p>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Right Breadcrumb : </label>                             
                                    <input type="text" name="right_bread" value="<?php echo $row[12] ?>" required/>
                                </div>
                            </div>
                            <p>Add multiple options with # seperated</p>
                            <label>Right Side Content</label>
                            <textarea rows="5" cols="50" name="right_content" form="contentform">
                                <?php
                                    echo $row[6];
                                ?>
                            </textarea><br/><br/>
                            <p>Add multiple options with # seperated</p>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Link : </label>                             
                                    <input type="text" name="right_link" value="<?php echo $row[15] ?>" required/>
                                </div>
                            </div>
                            <p>Add multiple options with # seperated</p>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Left Breadcrumb : </label>                             
                                    <input type="text" name="left_bread" value="<?php echo $row[10] ?>" required/>
                                </div>
                            </div>
                            <p>Add multiple options with # seperated</p>
                            <label>Left Side Content</label>
                            <textarea rows="5" cols="50" name="left_content" form="contentform">
                                <?php
                                    echo $row[9];
                                ?>
                            </textarea><br/><br/>
                            <p>Add multiple options with # seperated</p>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Link : </label>                             
                                    <input type="text" name="left_link" value="<?php echo $row[16] ?>" required/>
                                </div>
                            </div>
                        </div>
                        <form method="post" action="" id="contentform" enctype="multipart/form-data">
                            <p id="submission"><input class="submit" type="submit" value="Update" name="submit"></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
        <?php
            include "footer.php";
        ?>
    </div>
    <script>
    $(document).ready(function() {
      $('.summernote').summernote({
            fontNames: ['unitot','unitot-bold','unitot-bold-ita','unitot-light','unitot-light-ita','unitot-medi','unitot-medi-ita','unitot-ita','georgia-ita','georgia-reg'],
            fontNamesIgnoreCheck: ['unitot','unitot-bold','unitot-bold-ita','unitot-light','unitot-light-ita','unitot-medi','unitot-medi-ita','unitot-ita','georgia-ita','georgia-reg']
        });
    });
    
  </script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/upload.js"></script>
</body>
</html>
<?php
}
else{
    header("location:index.php");
}
?>