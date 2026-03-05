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
        $countfiles = count($_FILES['image']['name']);
        $all_file_name = "";
        for($i=0;$i<$countfiles;$i++){
            $info = pathinfo($_FILES['image']['name'][$i]);
            $file_extension = $info['extension']; // get the extension of the file
            
            // Validate file input to check if is not empty
            if (! file_exists($_FILES["image"]["tmp_name"][$i])) {
                echo "<script type='text/javascript'>alert('Invalid file')</script>";
            }    // Validate file input to check if is with valid extension
            else if (! in_array($file_extension, $allowed_image_extension)) {
                echo "<script type='text/javascript'>alert('Upload valid image(PNG,JPG,JPEG)')</script>";
            } 
            else{
                $info = pathinfo($_FILES['image']['name'][$i]);
                $ext = $info['extension']; // get the extension of the file
                $t=time();
                $newname = $t."quiz_image".$i.".".$ext; 

                $target = 'assets/'.$newname;
                // $target = "image/news/" . basename($_FILES["image"]["name"]);
                if (move_uploaded_file($_FILES["image"]["tmp_name"][$i], $target)) {
                    
                    $image_path = 'cms_admin/'.$target;
                    $all_file_name .= $image_path."#";
                    // echo "<script type='text/javascript'>alert('Image Uploaded.')</script>";
                } else {
                    echo "<script type='text/javascript'>alert('Problem in uploading image files.')</script>";
                }
            }
        }
        $sql_stmt = "insert into quiz set option_images='".$all_file_name."',question='".$_POST['question']."',options='".$_POST['options']."',answer='".addslashes($_POST['answer'])."',explanation='".addslashes($_POST['explanation'])."',order_id='".addslashes($_POST['order'])."'"; 
        $result = mysqli_query($db,$sql_stmt);
        if($result){
            echo "<script type='text/javascript'>alert('submitted successfully!');</script>";
        }
        else{
            echo "<script type='text/javascript'>alert('Problem in storing data')</script>";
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
                        <strong class="card-title">Add Quiz</strong>
                    </div>
                    <div class="card-body">
                        <form name="quiz_form" id="quiz_form" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="input_field">   
                                    <label>Question : </label>                             
                                    <textarea class="summernote" name="question" rows="4" cols="50" required></textarea>
                                </div>
                            </div>
                            <p>Add multiple options with # seperated</p>
                            <div class="row">
                                <div class="input_field">  
                                    <label>Option : </label> 
                                                                
                                    <input type="text" name="options" id="options" required/>
                                </div>
                            </div>
                            <p>Choose file in same order as options</p>
                            <p>Press ctrl to select multiple files</p>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Select image : </label>                             
                                    <input type="file" name="image[]" multiple required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">    
                                    <label>Correct Answer : </label>                            
                                    <input type="text" name="answer" required/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">   
                                    <label>Explanation : </label>                             
                                    <!-- <input type="text" name="content" /> -->
                                    <textarea class="summernote" name="explanation" rows="4" cols="50" required></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input_field">    
                                    <label>Order : </label>                            
                                    <input type="text" name="order" required/>
                                </div>
                            </div>
                            <input type="submit" value="Submit" name="submit"/> 
                        </form>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Quiz Details</strong>
                    </div>
                    <div class="card-body">
                        <table id="event_table">
                            <thead>
                                <tr>
                                    <th>S.No</th><th>Question</th><th>Options</th><th>Option Images</th><th>Answer</th><th>Explanation</th><th>Edit</th><th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $fetch_query = "SELECT * FROM quiz ORDER BY order_id ASC"; 
                                    $resultz = $db->query($fetch_query);
                                    $i = 0;
                                    while($row = $resultz->fetch_assoc())
                                        {
                                            $images = explode("#",$row['option_images']);
                                ?>
                                <tr>
                                    <td><?php echo $i+1 ?></td>
                                    <td><?php echo $row['question'] ?></td>
                                    <td><?php echo str_replace("#",",",$row['options']); ?></td>
                                    <td><?php foreach ( $images as $value) {
                                        $img = explode("/",$value);
                                        ?> <img src = "<?php echo implode("/",array_slice($img, 1)); ?>"/> <?php
                                            }
                                        ?>
                                    </td>
                                    <td><?php echo $row['answer']?></td>
                                    <td><?php echo $row['explanation'] ?></td>
                                    <td><a target="_blank" href="edit_quiz.php?id=<?php echo $row['id'] ?>">Edit</a></td>
                                    <td><button class="del_but" quiz_id="<?php echo $row['id'] ?>" >Delete</button></td>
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
        var quiz_id = $(this).attr("quiz_id");
        $.ajax({
            type: "POST",
            data: {id:quiz_id,quiz:1,act:2},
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