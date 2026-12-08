<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div class="container">
	<h1 class="text-center mt-5"> Word Counter </h1>
	<form method="POST">
		<div class="row">
			<div class="col-12">
				<textarea class="input" id='subject' required name="text" rows="10" cols="80" placeholder="Enter your text here........"></textarea><br>
				<input type="submit" name="word-counter" value="Submit" class="btn btn-success py-2 px-3 mb-4">	
			</div>	
		</div>
	</form>
	<div class="my-3">
		<div class="row">
			<div class="col-12">
					<?php
					if (isset($_POST['word-counter']))
					{
						$text = $_POST['text'];
						$word = str_word_count($text);
						echo "The words you typed: ".$text;
						echo "<br>";
						echo "No of words:- ".$word;
					}
					?>
			</div>
		</div>
	</div>
</div>
</body>
</html>
