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
            echo "<script type='text/javascript'>alert('Invalid file')</script>";
        }    // Validate file input to check if is with valid extension
        else if (! in_array($file_extension, $allowed_image_extension)) {
            echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
        } 
        else{
            $info = pathinfo($_FILES['image']['name']);
            $ext = $info['extension']; // get the extension of the file
            $t=time();
            $newname = $t."team_image.".$ext; 

            $target = 'assets/'.$newname;
            // $target = "image/news/" . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                $image_path = 'cms_admin/'.$target;
                $sql_stmt = "insert into team set image='".$image_path."',priority='".addslashes($_POST['order'])."',name='".$_POST['name']."',designation='".$_POST['designation']."',description='".addslashes($_POST['description'])."',social='".addslashes($_POST['link'])."',social_type='".addslashes($_POST['social_icon'])."'"; 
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
                        <strong class="card-title">Add Team Member</strong>
                    </div>
                    <div class="card-body">
                        <form name="news_form" id="news_form" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="input_field">   
                                    <label>Select image : </label>                             
                                    <input type="file" name="image" required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">  
                                    <label>Name : </label>                              
                                    <input type="text" name="name" required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">    
                                    <label>Designation : </label>                            
                                    <input type="text" name="designation" required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Description : </label>                             
                                    <textarea class="summernote" name="description" rows="4" cols="50" required></textarea>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="input_field"> 
                                    <label>Social Media Link : </label>                               
                                    <input type="text" name="link" required/>
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="input_field"> 
                                    <label>Social Media : </label>  
                                    <input type="radio" id="twitter" name="social_icon" value="twitter">
                                    <label for="twitter">Twitter</label><br>
                                    <input type="radio" id="linked" name="social_icon" value="linked-in">
                                    <label for="linked">Linked In</label><br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field"> 
                                    <label>Order No : </label>                               
                                    <input type="text" name="order" required/>
                                </div>
                            </div>
                            <input type="submit" value="Submit" name="submit"/> 
                        </form>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Team Details</strong>
                    </div>
                    <div class="card-body">
                        <table id="event_table">
                            <thead>
                                <tr>
                                    <th>S.No</th><th>Image</th><th>Name</th><th>Designation</th><th>Description</th><th>Social Media Link</th><th>Social Media Name</th><th>Edit</th><th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $fetch_query = "SELECT * FROM team ORDER BY priority DESC"; 
                                    $resultz = $db->query($fetch_query);
                                    $i = 0;
                                    while($row = $resultz->fetch_assoc())
                                        {
                                            
                                ?>
                                <tr>
                                    <td><?php echo $i+1 ?></td>
                                    <td><img src="<?php echo $row['image'] ?>"/></td>
                                    <td><?php echo $row['name'] ?></td>
                                    <td><?php echo $row['designation'] ?></td>
                                    <td><?php echo $row['description'] ?></td>
                                    <td><?php echo $row['social'] ?></td>
                                    <td><?php echo $row['social_type'] ?></td>
                                    <td><a target="_blank" href="edit_team.php?id=<?php echo $row['id'] ?>">Edit</a></td>
                                    <td><button class="del_but" team_id="<?php echo $row['id'] ?>" >Delete</button></td>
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
	$('#event_table').DataTable();
} );
$(document).ready(function() {
    
    $(".del_but").click(function(){
        var team_id = $(this).attr("team_id"); 
        $.ajax({
            type: "POST",
            data: {id:team_id,team:1,act:2},
            dataType: "json",
            url: "service.php",
            success: function(data){
                if(data == 1){
                    alert("Successfully Deleted");
                    location.reload();
                }
                else{
                    alert("Error");
                    
                }
                }
            });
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