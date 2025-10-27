
<?php include("ABC.html")
?>
<body>
<div class="e">
<div class="register">
<form action="Connect.php" method="post">

<label for="name">Name</label><br>
<input type="text" size="40" placeholder="enter your name" name="a" required /><br><br>
<label for="name">Age</label><br>
<input type="number" name="b" required /><br><br>
<label for="name">DOB</label><br>
<input type="date" name="c" required /><br><br>
<label for="name">gender</label><br>
<input type="radio" name="d"   value="male"/>Male
<input type="radio" name="d"   value="female"/>FeMale<br><br>
<label for="name">email</label><br>
<input type="email" size="40" placeholder="enter your mail" name="e" required /><br><br>
<label for="name">Mobile No</label><br>
<input type="number" min="8" maxlength="10" name="f" required /><br><br>
<label for="name">Dept</label><br>
<select name="g">
<option value="cse">CSE</option>
<option value="ece">ECE</option>
<option value="eee">EEE</option>
</select>
<br><br>
<input type="submit" value="register" />
<input type="reset" value="reset" />
</form>
</div>
</div>
</body>
<?php include("Foot.html")
?>

