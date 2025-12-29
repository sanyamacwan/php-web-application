

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title>Assign2 - Single Painting</title>
<link rel="stylesheet" href="css/reset.css" />
<link rel="stylesheet" href="css/text.css" />
<link rel="stylesheet" href="css/960.css" />

<link rel="stylesheet" href="css/assign2.css" />
</head>

<body>

<div class="container_12">
	<?php require_once("header.php"); ?>
</div>
<div class="container_12 contentWhite">	
	<div class="grid_3">
		<?php require_once("navigation.php"); ?>		
	</div>
	<div class="grid_9">
		// Write your code to display the web page of single painting	
		<?php
        $paintings = file('paintings.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        $paintingsArray = [];
        foreach ($paintings as $line) {
            $paintingsArray[] = explode('~', $line);
        }
        
        $paintingId = $_GET['id'];
        foreach ($paintingsArray as $painting) {
            if ($painting[0] == $paintingId) {
                echo '<img src="resources/paintings/huge/' . $paintingId . '.jpg" alt="' . $painting[2] . '"><br>';
                echo '<h2>' . $painting[2] . '</h2>';
                echo '<p>Artist: ' . $painting[1] . '</p>';
                echo '<p>Year: ' . $painting[3] . '</p>';
                echo '<p>Dimensions: ' . $painting[4] . ' x ' . $painting[5] . '</p>';
                echo '<p>Genre: ' . $painting[9] . '</p>';
                echo '<p>Description: ' . $painting[7] . '</p>';
                echo '<p><a href="' . $painting[8] . '">More info on Wikipedia</a></p>';
            }
        }
        ?>	
		
	</div>
</div>
</body>
</html>