<h1>index.php</h1>
<?php
//get mathod
?>
<!--
<form action="home.php" method="get">
<input type="text" name="username" placeholder="Username"/><br>
<input type="password" name="password" placeholder="Password"/><br>
<input type="submit"/>
</form> -->

<?php
//post mathod
?>
<!--
<form action="home.php" method="post">
<input type="text" name="user" placeholder="Username"/><br>
<input type="password" name="password" placeholder="Password"/><br>
<input type="submit"/>
</form>-->

<?php
//file upload
?>
<!--
<form action="profile.php?user=Abdur Rahman&password=123456" method="post" enctype="multipart/form-data">
<input type="file" name="file"/><br>
<input type="submit"  value="Upload"/>
</form>-->

<?php
//get time
?>

<form action="profile.php" method="post">
Date of birth : <input type="date" name="d" value="<?php echo date("d-m-Y") ?>"/><br>
<input type="submit"  value="Upload"/>