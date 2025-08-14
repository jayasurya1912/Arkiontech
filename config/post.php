<?php 

include('connect.php');

if (isset($_POST['content']) && !empty($_POST['content'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $blogcontent = mysqli_real_escape_string($con, $_POST['blogcontent']);
    $content = mysqli_real_escape_string($con, $_POST['content']);

    $imgname = $_FILES['blogimg']['name'];
    $tmpname = $_FILES['blogimg']['tmp_name'];

    $uploadDir = '../uploadsblogs/';
    $uniqueImgName = time() . '_' . basename($imgname); 
    $targetPath = $uploadDir . $uniqueImgName;

    if (move_uploaded_file($tmpname, $targetPath)) {
    
        $query = "INSERT INTO blogs (title, blogcontent, content, blogimg, created_at) 
                  VALUES ('$title', '$blogcontent', '$content', '$uniqueImgName', NOW())";

        if (mysqli_query($con, $query)) {
            echo json_encode(['status' => 'success', 'message' => 'Blog saved with image!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database insert failed.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Image upload failed.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Content is required.']);
}


 if(isset($_POST['checking_delete'])){

     $deleteid = $_POST['delete_id'];


       $query = "DELETE from blogs  where ID = '$deleteid'";

       $query_run = mysqli_query($con,$query);

       if($query_run){

         echo $return = "Data successfully deleted";
       }
       else{
         
         echo $return = "Data not deleted";
       }

       
     }

     

?>