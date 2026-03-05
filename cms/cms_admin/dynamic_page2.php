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
            "jpeg",
            "svg"
        );
        
        $info = pathinfo($_FILES['image']['name']);
        $file_extension = $info['extension']; 
        $info1 = pathinfo($_FILES['related_image1']['name']);
        $file_extension1 = $info1['extension'];
        $info2 = pathinfo($_FILES['related_image2']['name']);
        $file_extension2 = $info2['extension'];
        
        if (!file_exists($_FILES["image"]["tmp_name"])) {
            if ((!file_exists($_FILES["related_image1"]["tmp_name"])) && (!file_exists($_FILES["related_image2"]["tmp_name"]))) {
                // $target1 = $row[11];
                $sql_stmt = "update country_details set country_name='".$_POST['country_name']."',country_desc='".addslashes($_POST['content'])."',comp_profile_desc='".addslashes($_POST['detail'])."',related_country1='".$_POST['related_country1']."',related_country2='".$_POST['related_country2']."' where parent_link='".$_GET['page']."' and country_name='".$_GET['country']."'"; 
            }
            else if ((file_exists($_FILES["related_image1"]["tmp_name"])) && (!file_exists($_FILES["related_image2"]["tmp_name"]))) {
                $sql_stmt = "update country_details set country_name='".$_POST['country_name']."',related_image1='".$target1."',country_desc='".addslashes($_POST['content'])."',comp_profile_desc='".addslashes($_POST['detail'])."',related_country1='".$_POST['related_country1']."',related_country2='".$_POST['related_country2']."' where parent_link='".$_GET['page']."' and country_name='".$_GET['country']."'"; 
            }
            else if ((!file_exists($_FILES["related_image1"]["tmp_name"])) && (file_exists($_FILES["related_image2"]["tmp_name"]))) {
                $sql_stmt = "update country_details set country_name='".$_POST['country_name']."',related_image2='".$target2."',country_desc='".addslashes($_POST['content'])."',comp_profile_desc='".addslashes($_POST['detail'])."',related_country1='".$_POST['related_country1']."',related_country2='".$_POST['related_country2']."' where parent_link='".$_GET['page']."' and country_name='".$_GET['country']."'"; 
            }
            else{
                $sql_stmt = "update country_details set country_name='".$_POST['country_name']."',country_desc='".addslashes($_POST['content'])."',comp_profile_desc='".addslashes($_POST['detail'])."',related_country1='".$_POST['related_country1']."',related_country2='".$_POST['related_country2']."' where parent_link='".$_GET['page']."' and country_name='".$_GET['country']."'"; 
            }
            $result = mysqli_query($db,$sql_stmt);
            if($result){
                echo "<script type='text/javascript'>alert('submitted successfully');</script>";
            }
            else{
                echo "<script type='text/javascript'>alert('Problem in storing data')</script>";
            }
        }
        if(file_exists($_FILES["image"]["tmp_name"])){
            if (! in_array($file_extension, $allowed_image_extension)) {
                echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
            } 
            $info = pathinfo($_FILES['image']['name']);
            $ext = $info['extension']; 
            $t=time();
            $newname = $t."page_image.".$ext; 
            $target = 'assets/'.$newname;
        }
        if(file_exists($_FILES["related_image1"]["tmp_name"])){
            if (! in_array($file_extension1, $allowed_image_extension)) {
                echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
            } 
            $info1 = pathinfo($_FILES['related_image1']['name']);
            $ext1 = $info1['extension']; 
            $t1=time();
            $newname1 = $t1."page_image.".$ext1; 
            $target1 = 'assets/'.$newname1;
        }
        if(file_exists($_FILES["related_image2"]["tmp_name"])){
            if (! in_array($file_extension2, $allowed_image_extension)) {
                echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
            } 
            $info2 = pathinfo($_FILES['related_image2']['name']);
            $ext2 = $info2['extension']; 
            $t2=time();
            $newname2 = $t2."page_image.".$ext2; 
            $target2 = 'assets/'.$newname2;
        }
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
            $target = 'cms_admin/'.$target;
            if (! file_exists($_FILES["related_image1"]["tmp_name"])) {
                $target1 = $row[11];
            }
            else{
                move_uploaded_file($_FILES["related_image1"]["tmp_name"], $target1);
                $target1 = 'cms_admin/'.$target1;
            }
            if (! file_exists($_FILES["related_image2"]["tmp_name"])) {
                $target2 = $row[12];
            }
            else{
                move_uploaded_file($_FILES["related_image2"]["tmp_name"], $target2);
                $target2 = 'cms_admin/'.$target2;
            }
            $target = 'cms_admin/'.$target;
            $sql_stmt = "update country_details set country_name='".$_POST['country_name']."',country_image='".$target."',related_image1='".$target1."',related_image2='".$target2."',country_desc='".addslashes($_POST['content'])."',comp_profile_desc='".addslashes($_POST['detail'])."',related_country1='".$_POST['related_country1']."',related_country2='".$_POST['related_country2']."' where parent_link='".$_GET['page']."' and country_name='".$_GET['country']."'"; 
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
                    <form method="post" action="" id="contentform" enctype="multipart/form-data">
                        <div class="contents">
                            <?php
                                $sqlselect = "SELECT * FROM country_details where parent_link='".$_GET['page']."' and country_name='".$_GET['country']."'";
                                $retval = mysqli_query( $db, $sqlselect );
                                $row=mysqli_fetch_array($retval);
                            ?>
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                    <label>Country Image </label>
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
                            <div class="row">
                                <div class="input_field">   
                                    <label>Country Name : </label>                             
                                    <input type="text" name="country_name", id="country_name" value="<?php echo $row[1] ?>" required/>
                                </div>
                            </div>
                            
                            <label>Content</label>
                            <textarea class="summernote" rows="10" cols="90" name="content" form="contentform">
                                <?php
                                    echo $row[4];
                                ?>
                            </textarea><br/><br/>
                            <label>Details</label>
                            <textarea class="summernote" rows="10" cols="90" name="detail" form="contentform">
                                <?php
                                    echo $row[6];
                                ?>
                            </textarea><br/><br/>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Related Country Name1 : </label>                             
                                    <input type="text" name="related_country1" value="<?php echo $row[9] ?>" required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                    <label>Related Country Image1 </label>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 form-div">
                                    <!-- <a href="profiles.php">View all profiles</a> -->
                                    <!-- <form action="" method="post" enctype="multipart/form-data"> -->
                                    <h2 class="text-center mb-3 mt-3">Select Image</h2>
                                    
                                    <div class="form-group text-center" style="position: relative;">
                                        <span class="img-div">
                                        <div class="text-center img-placeholder"  onClick="triggerClick()">
                                            <h4>Update image</h4>
                                        </div>
                                        <img src="<?php $img = explode("/",$row[11]); echo implode("/",array_slice($img, 1)); ?>" onClick="triggerClick()" id="related_display1" form="contentform">
                                        </span>
                                        <input type="file" name="related_image1" onChange="displayImage(this)" id="related_image1" class="form-control" style="display: none;">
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
                            <div class="row">
                                <div class="input_field">   
                                    <label>Related Country Name2 : </label>                             
                                    <input type="text" name="related_country2" value="<?php echo $row[10] ?>" required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                    <label>Related Country Image2 </label>
                                </div>
                                <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 form-div">
                                    <h2 class="text-center mb-3 mt-3">Select Image</h2>
                                    
                                    <div class="form-group text-center" style="position: relative;" >
                                        <span class="img-div">
                                        <div class="text-center img-placeholder"  onClick="triggerClick()">
                                            <h4>Update image</h4>
                                        </div>
                                        <img src="<?php $img = explode("/",$row[12]); echo implode("/",array_slice($img, 1)); ?>" onClick="triggerClick()" id="related_display2" form="contentform">
                                        </span>
                                        <input type="file" name="related_image2" onChange="displayImage(this)" id="related_image2" class="form-control" style="display: none;">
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
                        </div>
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
    //     $('.summernote').summernote({
    //         fontSizes: ['8', '9', '10', '11', '12', '14', '18', '24', '36', '48' , '64', '82', '150']
    //     });
        // $('.summernote').summernote({
        //     toolbar: [
        //         // [groupName, [list of button]]
        //         ['style', ['bold', 'italic', 'underline', 'clear']],
        //         ['font', ['strikethrough', 'superscript', 'subscript']],
        //         ['fontsize', ['fontsize']],
        //         ['color', ['color']],
        //         ['para', ['ul', 'ol', 'paragraph']],
        //         ['height', ['height']]
        //     ]
        // });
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