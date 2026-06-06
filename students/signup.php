<?php
// استدعاء ملف الاتصال
include "db.php"; 
?>

<!DOCTYPE html>
<html>
    <head>
        <title> Students system </title>
    </head>
    <body>
        <form action="addStudent.php" method="post" enctype="multipart/form-data">

        <label for="name"> name:</label><br>
        <input type="text" id="name" name="name"><br> 

        <label for="email"> email:</label><br>
        <input type="email" id="email" name="email"><br>

        <label for="password"> password:</label><br>
        <input type="password" id="password" name="password"><br>

        <label for="phone"> phone:</label><br>
        <input type="text" id="phone" name="phone"><br>

        <label for="level"> level:</label><br>
        <select name="level" id="level">
            <option value="1"> level 1</option>
            <option value="2"> level 2</option>
            <option value="3"> level 3</option>
            <option value="4"> level 4</option>
            <option value="5"> level 5</option>
            <option value="6"> level 6</option>
        </select><br>

        <label for="major"> major:</label><br>
        <select name="major" id="major">
            <option value="computer science"> Computer science</option>
            <option value="Engineering"> Engineering</option>
            <option value="medicine"> Medicine</option>
        </select><br>

        <label for="image">Your Image</label><br>
        <input type="file" accept="image/*" name="image" id="image">
        <input type="submit" value="submit">

        </form>

    </table>
    </body>
</html>
