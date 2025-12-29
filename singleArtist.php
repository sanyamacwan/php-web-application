

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title>Assign2 - Single Artist</title>
<link rel="stylesheet" href="css/reset.css" />
<link rel="stylesheet" href="css/text.css" />
<link rel="stylesheet" href="css/960.css" />

<link rel="stylesheet" href="css/assign2.css" />
</head>

<body>

<div class="container_12">
	<?php require_once("header.php"); ?>
	<div class="grid_3">
		<?php require_once("navigation.php"); ?>		
	</div>
	<div class="grid_9">
		// Write your code to display the web page of individual artist
		<?php
		$artists = file('artists.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		$paintings = file('paintings.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		
		$artistsArray = [];
		foreach ($artists as $line) {
		    $artistsArray[] = explode('~', $line);
		}
		
		$paintingsArray = [];
		foreach ($paintings as $line) {
		    $paintingsArray[] = explode('~', $line);
		}
		
		$artistId = $_GET['id'];
		foreach ($artistsArray as $artist) {
		    if ($artist[0] == $artistId) {
		        echo '<img src="resources/artists/large/' . $artistId . '.jpg" alt="' . $artist[1] . '"><br>';
		        echo '<h2>' . $artist[1] . '</h2>';
		        echo '<p>Nationality: ' . $artist[2] . '</p>';
		        echo '<p>Born: ' . $artist[3] . '</p>';
		        echo '<p>Died: ' . $artist[4] . '</p>';
		        echo '<p>Description: ' . $artist[5] . '</p>';
		        echo '<p><a href="' . $artist[6] . '">More info on Wikipedia</a></p>';
		        echo '<h3>Paintings:</h3>';
		        foreach ($paintingsArray as $painting) {
		            if ($painting[1] == $artist[1]) {
		                echo '<p><a href="singlePainting.php?id=' . $painting[0] . '">' . $painting[2] . '</a></p>';
		            }
		        }
		    }
		}
		?>	
	</div>
	<div class="clear"> </div>
</div>
</body>
</html>