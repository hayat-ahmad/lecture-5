<?php
$name='';
$age='';
$email='';
$semester='';
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['submit'])){
    $name=trim($_POST['name']??'');
    $email=trim($_POST['email']??'');
    $age=trim($_POST['age']??'');
    $semester=trim($_POST['semester']??'');
    if ($name==''){
        $errors[]='Name Field is Required';
    }
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errors[]="email Field is Required";
    }
    if (empty($errors)){
        echo "the form is valid";
    }
    if (!empty($errors)){
        echo "<ul>";
        foreach($errors as $error){
            echo "<li>". htmlspecialchars($error). "</li>";

        }
        echo "</ul>";
    }

}
?>


<!DOCTYPE html>
<html>
    <body>
        <form action="" method="post">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name)     ?>" ><br>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email)?>"     ><br>
            <label for="age">Age</label>
            <input type="number" min="1" max="100" id="age" name="age"><br>
            <label for="semester">Semester</label>
            <input type="number" min="1" max="8" id="semester" name="semester"><br>
            <button type="submit" name="submit">Submit</button>
        </form>
    </body>
</html>