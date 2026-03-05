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
.input_field input[type="text"], .input_field select{
    /* border: none; */
    border: 1px solid #e78524;
    border-radius: 6px;
    background: none;
    /* width: 100%; */
}
.input_field label{
    width:200px;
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
            echo "<script type='text/javascript'>alert('Invalid file')</script>";
        }    // Validate file input to check if is with valid extension
        else if (! in_array($file_extension, $allowed_image_extension)) {
            echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
        } 
        else{
            $info = pathinfo($_FILES['image']['name']);
            $ext = $info['extension']; // get the extension of the file
            $t=time();
            $newname = $t."blurb_image.".$ext; 

            $target = 'assets/'.$newname;
            // $target = "image/news/" . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                // $res_info = pathinfo($_FILES['res_image']['name']);
                // $res_ext = $res_info['extension'];
                // $res_newname = $t."blurb_res_image.".$res_ext; 

                // $res_target = 'images/blurb/'.$res_newname;
                // $info = pathinfo($_FILES['res_image']['name']);
                // $file_extension = $info['extension']; 
                // if (in_array($file_extension, $allowed_image_extension)) {
                //     move_uploaded_file($_FILES["res_image"]["tmp_name"], $res_target);
                // } 
                
                // $image_path = "https://egghub.org/cms_admin/".$target;
                // $res_image_path = "https://egghub.org/cms_admin/".$res_target;
                $target = 'cms_admin/'.$target;
                $tags_split = implode(" ", explode(",",$_POST['tags']));
                $sql_stmt = "insert into explore set post_image='".$target."',res_image='".$target."',post_title='".$_POST['post_title']."',post_head='".$_POST['post_head']."',router_link='/Explore',page='".$_POST['page']."',post_content='".$_POST['content']."',post_display_content='".$_POST['display_content']."',paper_link='".$_POST['link']."',tags='$tags_split',blurb_tags='".$_POST['tags']."',status='inactive'"; 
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
                        <strong class="card-title">Add Page Blurb</strong>
                    </div>
                    <div class="card-body">
                        <form name="news_form" id="news_form" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="input_field">   
                                        <label>Select Blurb image : </label>                             
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10">
                                    <div class="input_field"> 
                                        <input type="file" name="image" required/>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="row">
                                <div class="input_field">   
                                    <label>Select Explore image : </label>                             
                                    <input type="file" name="res_image" required/>
                                </div>
                            </div> -->
                            <!-- <div class="row">
                                <div class="input_field">   
                                    <label>Image Type : </label>                             
                                    <select name="image_type" required>
                                        <option value="horizontal" selected>Horizontal</option>
                                        <option value="vertical" >Vertical</option>
                                        <option value="egg" >Placeholder Image</option>
                                    </select>
                                </div>
                            </div> -->
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="input_field">  
                                        <label>Type of Blurb : </label> 
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10">
                                    <div class="input_field">
                                    <input type="text" name="post_title" required/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="input_field">    
                                        <label>Title : </label> 
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10">
                                    <div class="input_field">
                                    <input type="text" name="post_head" required/>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="input_field">   
                                        <label>Content : </label>                             
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10">
                                    <div class="input_field">
                                    <textarea class="summernote" name="content" rows="4" cols="50" required></textarea>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="input_field">   
                                        <label>Display Content : </label> 
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10">
                                <div class="input_field">
                                <textarea class="summernote" name="display_content" rows="4" cols="50" required></textarea>
                                </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="input_field"> 
                                        <label>Tags : </label> 
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10">
                                    <div class="input_field">
                                    <input type="text" name="tags" required/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="input_field"> 
                                        <label>Link : </label>                               
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10">
                                    <div class="input_field">
                                    <input type="text" name="link"/>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-sm-2 col-md-2 col-lg-2">
                                    <div class="input_field">    
                                        <label>Page: </label>                            
                                        
                                    </div>
                                </div>
                                <div class="col-sm-10 col-md-10 col-lg-10">
                                    <div class="input_field">
                                    <select name="page" required>
                                        
                                        <option value="supply" >Supply</option>
                                        <option value="demand" >Demand</option>
                                        <option value="Science" >Science</option>
                                        <option value="environment" >Environment</option>
                                        <option value="animal" >Animal Welfate</option>
                                        <option value="economics" >Ourwork</option>
                                        <option value="egghub" >Ourwork->Egghub</option>
                                        <option value="egg_powder" >Ourwork->Egg Powder</option>
                                    </select>
                                    </div>
                                </div>
                                
                            </div>
                            
                            
                            <input type="submit" value="Submit" name="submit"/> 
                        </form>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Blurb Details</strong>
                    </div>
                    <div class="card-body">
                        <table id="blurb_table">
                            <thead>
                                <tr>
                                    <th>S.No</th><th>Type</th><th>Title</th><th>Content</th><th>Edit</th><th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $fetch_query = "SELECT * FROM explore where router_link='/Explore' ORDER BY id DESC"; 
                                    $resultz = $db->query($fetch_query);
                                    $i = 0;
                                    while($row = $resultz->fetch_assoc())
                                        {
                                        
                                ?>
                                <tr>
                                    <td><?php echo $i+1 ?></td>
                                    <td><?php echo $row['post_title'] ?></td>
                                    <td><?php echo $row['post_head'] ?></td>
                                    <td><?php echo $row['post_display_content'] ?></td>
                                    <td><a target="_blank" href="edit_blurb.php?id=<?php echo $row['id'] ?>">Edit</a></td>
                                    <td><button class="del_but" blurb_id="<?php echo $row['id'] ?>" del_sta="<?php echo $row['status'] ?>">Delete</button></td>
                                </tr>
                                <?php $i++;} ?>
                            </tbody>
                        </table>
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
    $(document).ready(function() {
	$('#blurb_table').DataTable();
} );
$(document).ready(function() {
    $(".act_but").click(function(){
        var blurb_id = $(this).attr("blurb_id");
        var act = $(this).attr("act");
        
        $.ajax({
            type: "POST",
            data: {id:blurb_id,act:act,blurb:1},
            dataType: "json",
            url: "service.php",
            success: function(data){
                if(data == 1){
                    alert("Status Successfully Updated");
                    location.reload();
                }
                else{
                    alert("Error in status updation");
                    
                }
                }
            });
        
    })
    $(".del_but").click(function(){
        var blurb_id = $(this).attr("blurb_id");
        var del_sta = $(this).attr("del_sta");
        if(del_sta == "active"){
            alert("You can only delete inactive events.")
        }
        else{
            
        $.ajax({
            type: "POST",
            data: {id:blurb_id,blurb:1,act:2},
            dataType: "json",
            url: "service.php",
            success: function(data){
                if(data == 1){
                    alert("Status Successfully Updated");
                    location.reload();
                }
                else{
                    alert("Error in status updation");
                    
                }
                }
            });
        }
        
    })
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