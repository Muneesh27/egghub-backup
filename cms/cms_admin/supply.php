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
        // Get image file extension
        $info = pathinfo($_FILES['image']['name']);
        $file_extension = $info['extension']; // get the extension of the file
        
        // Validate file input to check if is not empty
        if (! file_exists($_FILES["image"]["tmp_name"])) {
            echo "<script type='text/javascript'>alert('Invalid file')</script>";
        }    // Validate file input to check if is with valid extension
        else if (! in_array($file_extension, $allowed_image_extension)) {
            echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
        } 
        else{
            $info = pathinfo($_FILES['image']['name']);
            $ext = $info['extension']; // get the extension of the file
            $t=time();
            $newname = $t."news_image.".$ext; 

            $target = 'assets/'.$newname;
            // $target = "image/news/" . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                $target = 'cms_admin/'.$target;
                $sql_stmt = "insert into news set image='".$target."',news_date='".$_POST['date']."',title='".$_POST['title']."',content='".$_POST['content']."',link='".$_POST['link']."'"; 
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
                        <strong class="card-title">Edit Supply</strong>
                    </div>
                    <div class="card-body">
                    <div class="contents">
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                    <label>Banner Image </label>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 form-div">
                                    <!-- <a href="profiles.php">View all profiles</a> -->
                                    <!-- <form action="" method="post" enctype="multipart/form-data"> -->
                                        <h2 class="text-center mb-3 mt-3">Select Image</h2>
                                        
                                        <div class="form-group text-center" style="position: relative;" >
                                            <span class="img-div">
                                            <div class="text-center img-placeholder"  onClick="triggerClick()">
                                                <h4>Update image</h4>
                                            </div>
                                            <img src="/images/egghub/Sight and Life_Eggciting Innovations_035.jpg" onClick="triggerClick()" id="profileDisplay" form="contentform">
                                            </span>
                                            <input type="file" name="profileImage" form="contentform" onChange="displayImage(this)" id="profileImage" class="form-control" style="display: none;">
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
                            <textarea rows="10" cols="90" name="headline" form="contentform">
                                <?php
                                    $sqlselect = "SELECT * FROM page where page='supply'";
                                    $retval = mysqli_query( $db, $sqlselect );
                                    $row=mysqli_fetch_array($retval);
                                    echo $row[3];
                                ?>
                            </textarea><br/><br/>
                            <label>Body</label>
                            <textarea rows="10" cols="90" name="body" form="contentform">
                                <?php
                                    echo $row[5];
                                ?>
                            </textarea><br/><br/>
                            
                            <label>Tagline</label>
                            <textarea rows="10" cols="90" name="tagline" form="contentform">
                                <?php
                                    echo $row[6];
                                ?>
                            </textarea><br/><br/>
                        </div>
                        <form method="post" action="" id="contentform" enctype="multipart/form-data">
                            <p id="submission"><input class="submit" type="submit" value="Update" name="save_profile"></p>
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