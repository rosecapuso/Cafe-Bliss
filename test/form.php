<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	// primary validate function
	function validate($str) {
		return trim(htmlspecialchars($str));
	}
   //name validation
	if (empty($_POST['name'])) {
		$nameError = '*Name should be filled';
	} else {
		$name = validate($_POST['name']);
		if (!preg_match('/^[a-zA-Z0-9\s]+$/', $name)) {
			$nameError = '*Name can only contain letters, numbers and white spaces';
		}
	}
     //email validation
	if (empty($_POST['email'])) {
		$emailError = '*Please enter your email';
	} else {
		$email = validate($_POST['email']);
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$emailError = '*Invalid Email';
		}
	}
   //password validation
	if (empty($_POST['password'])) {
		$passwordError = '*Password cannot be empty';
	} else {
		$password = validate($_POST['password']);
		if (strlen($password) < 6) {
			$passwordError = '*Please should be longer than 6 characters';
		}
	}
	   $subject=$_POST['subject'];
   //description validation
	if (empty($_POST['description'])) {
		$descriptionError = '*Description cannot be empty';
	} else {
		$description = validate($_POST['description']);
		if (strlen($description) > 127) {
			$descriptionError = '*Does not support more than 127 characters';
		}
	}
    //gender validation
	if (empty($_POST['gender'])) {
		$genderError = '*Please enter your gender';
	} else {
		$gender = $_POST['gender'];
	}
   //hobbies validation
	if(!empty($_POST['hobbies'])){
	  foreach($_POST['hobbies'] as $checked){
		  $hobbies[]=$checked;
	  }
	} 
	else {
		  $hobbiesError = '*Checkbox is not selected!';
		}
	
	if (empty($nameError) && 
	    empty($emailError) && 
		empty($passwordError) &&
		empty($descriptionError) &&
		empty($hobbiesError) && 
		empty($genderError)
		) {
		echo "<font color='red' size='5+'>
		    <fieldset>
			<legend>Program Query Form</legend>
		    You have filled the form successfully!<br>
			Name: $name <br>
			Email: $email <br>
			Password: $password <br>
			Subjects: $subject<br>
			Description: $description <br>
			Gender: $gender <br>
			Hobbies:";
			foreach($hobbies as $values){
			echo $values.",";
	       }
		   echo "</font></fieldset>";
	} 
}
?>
<html>
<head>
	<title>Complete Form</title>
	<style type="text/css">
		.error {
			color:red;
		}
	</style>
</head>
<body>
<fieldset>
<legend>Program Query Form</legend>
    <form method="POST" action="#">
	<table border="0">
	<tr>
	  <td>Name:</td> 
	  <td><input type="text" name="name" value="<?php if (isset($name)) echo $name ?>"></td> 
	  <td><span class="error"><?php if (isset($nameError)) echo $nameError ?></span></td>
	</tr>
	<tr>
	   <td>Email</td>  
	   <td><input type="text" name="email" value="<?php if (isset($email)) echo $email ?>"></td> 
	   <td><span class="error"><?php if (isset($emailError)) echo $emailError ?></span></td> 
	</tr>
	<tr>
	  <td>Password:</td>
	  <td><input type="password" name="password"></td>
	  <td><span class="error"><?php if (isset($passwordError)) echo $passwordError ?></span></td>
    </tr>
	<tr>
	  <td>Select Subjects:</td>
	  <td>
	   <select name="subject">
	    <option value="BCA" >BCA</option>
	    <option value="BIM" Selected>BIM</option> 
	    <option value="BBA">BBA</option> 
	   </select>
	  </td>
	  <td><span class="error"></span></td> 
	</tr>
	<tr>
		<td>Description:</td> 
	    <td><textarea name="description" rows="4" cols="20"><?php if (isset($description)) echo $description ?></textarea> </td>
		<td><span class="error"><?php if (isset($descriptionError)) echo $descriptionError ?></span></td> 
	</tr>
	<tr>
		<td>Gender:</td> 
		<td>Male<input type="radio" name="gender" value="male"<?php if (isset($gender) && $gender === "male") echo "checked" ?>>
		    Female<input type="radio" name="gender" value="female" <?php if (isset($gender) && $gender === "female") echo "checked" ?>>
		</td>
		<td><span class="error"><?php if (isset($genderError)) echo $genderError ?></span> </td>
	</tr>	

	<tr>
	   <td>Hobbies:</td>
	   <td>Music<input type="checkbox" value="Music" name="hobbies[]" <?php if(!empty($hobbies[0]))  echo "checked" ?>>
	       Game<input type="checkbox" value="Game" name="hobbies[]"<?php if(!empty($hobbies[1]))  echo "checked" ?> >
	   </td>
	   <td><span class="error"><?php if (isset($hobbiesError)) echo $hobbiesError ?></span></td> 
	</tr>
	<tr>
	 <td colspan="3" align="center"><input type="submit" name="submit"></td>
	</tr>
</form>
	</fieldset>
</body>
</html>