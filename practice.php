<?php 
$name='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']??'');
}

    ?>


<!DOCTYPE html>
<html>
<body>
    <h1>Enter Your name: </h1>

   <form action="" method="POST">
    <label for="name">Name</label>
    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name,ENT_QUOTES,'UTF-8')?>">
    <br>
    <button type="submit">Send</button>
   </form>

   <?php
   if ($_SERVER['REQUEST_METHOD']==='POST'){
    echo "<h3>";
    echo  "Your Name is:";
    echo "</h3>";
    echo "<p>";
    echo htmlspecialchars($name,ENT_QUOTES,'UTF-8');
    echo "</p>";

    
   
   }
   ?>


</body>
</html>