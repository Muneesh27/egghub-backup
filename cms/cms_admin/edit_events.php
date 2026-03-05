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
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.12/css/dataTables.jqueryui.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.js"></script>
    <script src="https://netdna.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.js"></script>
    <link href="assets/summernote-0.8.12-dist/dist/summernote.css" rel="stylesheet">
    <script src="assets/summernote-0.8.12-dist/dist/summernote.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js">
	</script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.12/js/dataTables.jqueryui.min.js">
	</script>
</head>
<style>
.note-editable{
            height:220px;
        }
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
    width: 100%;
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
            // echo "<script type='text/javascript'>alert('Invalid file')</script>";
            $sql_stmt = "update events set event_type='".$_POST['event_type']."',title='".$_POST['title']."',location1='".addslashes($_POST['location1'])."',location2='".addslashes($_POST['location2'])."',content='".addslashes($_POST['content'])."',link='".$_POST['link']."',status='active' where id='".$_GET['id']."'"; 
            $result = mysqli_query($db,$sql_stmt);
            if($result){
                echo "<script type='text/javascript'>alert('submitted successfully!');</script>";
            }
            else{
                echo "<script type='text/javascript'>alert('Problem in storing data')</script>";
            }
        }    // Validate file input to check if is with valid extension
        else if (! in_array($file_extension, $allowed_image_extension)) {
            echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
        } 
        else{
            $info = pathinfo($_FILES['image']['name']);
            $ext = $info['extension']; // get the extension of the file
            $t=time();
            $newname = $t."events_image.".$ext; 

            $target = 'assets/'.$newname;
            // $target = "image/news/" . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                $image_path = 'cms_admin/'.$target;
                $sql_stmt = "update events set image='".$image_path."',event_type='".$_POST['event_type']."',title='".$_POST['title']."',location1='".addslashes($_POST['location1'])."',location2='".addslashes($_POST['location2'])."',content='".addslashes($_POST['content'])."',link='".$_POST['link']."',status='active' where id='".$_GET['id']."'"; 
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
                        <strong class="card-title">Add Events</strong>
                    </div>
                    <?php
                        $sqlselect = "SELECT * FROM events where id='".$_GET['id']."'";
                        $retval = mysqli_query( $db, $sqlselect );
                        $row=mysqli_fetch_array($retval);
                    ?>
                    <div class="card-body">
                        <form name="news_form" id="news_form" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="input_field">  
                                <label>Select image to change : </label>  
                                    <img src="<?php $img = explode("/",$row[8]); echo implode("/",array_slice($img, 1)); ?>" />              
                                    <input type="file" name="image"/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">  
                                    <label>Type of Event : </label>                              
                                    <input type="text" value="<?php echo $row[1] ?>" name="event_type" required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">    
                                    <label>Title : </label>                            
                                    <input type="text" name="title" value="<?php echo $row[2] ?>" required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Sub Title : </label>                             
                                    <textarea class="summernote" name="location1" rows="4" cols="50" required><?php echo $row[3] ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Location : </label>                             
                                    <textarea class="summernote" name="location2" rows="4" cols="50" required><?php echo $row[4] ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Content : </label>                             
                                    <!-- <input type="text" name="content" /> -->
                                    <textarea class="summernote" name="content" rows="4" cols="50" required><?php echo $row[6] ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field"> 
                                    <label>Link : </label>                               
                                    <input type="text" name="link" value="<?php echo $row[7] ?>" required/>
                                </div>
                            </div>
                            <input type="submit" value="Update" name="submit"/> 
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
</body>
</html>
<?php
}
else{
    header("location:index.php");
}
?>