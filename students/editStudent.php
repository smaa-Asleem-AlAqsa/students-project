<?php
// استدعاء ملف الاتصال
include "db.php"; 

if(isset($_GET["id"])){
  $id = $_GET["id"];
  $sql = "SELECT * FROM users WHERE id = $id";
  $result =  $conn->query($sql);
  $row = $result->fetch_assoc();
  $name = $row["name"];
  $email = $row["email"];
  $phone = $row["phone"];
  $level = $row["level"];
  $major = $row["major"];
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title> Students system </title>
    </head>
    <body>
        <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>" > <br> 
        <label for="name"> name:</label><br>
        <input type="text" id="name" name="name" value="<?php echo $name; ?>"><br> 

        <label for="email"> email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>"><br>

        <label for="phone"> phone:</label><br>
        <input type="text" id="phone" name="phone" value="<?php echo $phone; ?>"><br>

        <label for="level"> level:</label><br>
        <select name="level" id="level">
            <option value="1" <?php if($level == 1) echo 'selected'; ?> > level 1</option>
            <option value="2" <?php if($level == 2) echo 'selected'; ?>> level 2</option>
            <option value="3" <?php if($level == 3) echo 'selected'; ?>> level 3</option>
            <option value="4" <?php if($level == 4) echo 'selected'; ?>> level 4</option>
            <option value="5" <?php if($level == 5) echo 'selected'; ?>> level 5</option>
            <option value="6" <?php if($level == 6) echo 'selected'; ?>> level 6</option>
        </select><br>

        <label for="major"> major:</label><br>
        <select name="major" id="major">
            <option value="computer science" <?php if($major == "computer science") echo 'selected'; ?>> Computer science</option>
            <option value="Engineering" <?php if($major == "Engineering") echo 'selected'; ?>> Engineering</option>
            <option value="medicine" <?php if($major == "medicine") echo 'selected'; ?> > Medicine</option>
        </select><br>
        <input type="submit" value="submit">

        </form>

    </table>
    </body>
</html>