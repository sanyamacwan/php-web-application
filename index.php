<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title>Assign2-Home Page of Art Gallery</title>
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
		// Write your code to display the web page of Art Gallery
		<?php
        // Define custom array_column function if not available
        if (!function_exists('array_column')) {
            function array_column($input, $columnKey, $indexKey = null) {
                $array = array();
                foreach ($input as $value) {
                    if ( !isset($value[$columnKey])) {
                        continue;
                    }
                    if (is_null($indexKey)) {
                        $array[] = $value[$columnKey];
                    } else {
                        if ( !isset($value[$indexKey])) {
                            continue;
                        }
                        $array[$value[$indexKey]] = $value[$columnKey];
                    }
                }
                return $array;
            }
        }

        $paintingsFile = 'paintings.txt';
        $artistsFile = 'artists.txt';
        
        // Check if files exist before attempting to read them
        if (file_exists($paintingsFile) && file_exists($artistsFile)) {
            $paintings = file($paintingsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $artists = file($artistsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            $paintingsArray = [];
            foreach ($paintings as $line) {
                $paintingsArray[] = explode('~', $line);
            }
            
            $artistsArray = [];
            foreach ($artists as $line) {
                $artistsArray[] = explode('~', $line);
            }

            $genreFilter = isset($_GET['genre']) ? $_GET['genre'] : '';
            
            echo '<h2>Paintings</h2>';
            foreach ($paintingsArray as $painting) {
                if ($genreFilter == '' || $painting[9] == $genreFilter) {
                    echo '<div>';
                    $artistIndex = array_search($painting[1], array_column($artistsArray, 1));
                    echo '<a href="singlePainting.php?id=' . $painting[0] . '">' . $painting[2] . '</a><br>';
                    if ($artistIndex !== false) {
                        echo '<a href="singleArtist.php?id=' . $artistsArray[$artistIndex][0] . '">' . $painting[1] . '</a>';
                    }
                    echo '</div>';
                }
            }
        } else {
            echo '<p>Data files not found. Please ensure that paintings.txt and artists.txt are in the same directory as this script.</p>';
        }
        ?>
	</div>
	<div class="clear"> </div>
</div>
</body>
</html>