<?php

if (isset($_GET['button'])){
    $category=$_GET["category"];
$sortBy=$_GET["sort"];
    echo "Your Choosen Category is $category and you sorted it by $sortBy";
};


?>


<!DOCTYPE html>
<html>
    <body>
        <form action="" method="get">
            <label for="category">Select a Category</label>
            <select name="category" id="category">
                <option value="Books">Books</option>
                <option value="Social Media">Social media</option>
            </select><br>
            <label for="sort">Sort By</label>
            <select name="sort" id="sort">
                <option value="Price">Price</option>
                <option value="Date">Date</option>
            </select>
            <button type="submit" name="button">Submit</button>
        </form>
        
    </body>
</html>