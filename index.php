<?php

$endpoints = array_diff(scandir("./public/"), array('..', '.'));

function returnImage(mixed $folder_name)
{
	$images_dir = "./public/" . $folder_name . "/";
	//echo $images_dir;
	//echo "<br>";
	$images = glob($images_dir . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
	if (empty($images))
	{
		echo "No images yet...";
		return ;
	}
	$file_out = $images[array_rand($images)];
	if (!file_exists($file_out))
		return header($_SERVER["SERVER_PROTOCOL"] . " 404 Not Found");
	$image_info = getimagesize($file_out);
	//echo filesize($file_out);
	//exit();
	header('Content-Type: ' . $image_info['mime']);
	header('Content-Length: ' . filesize($file_out));
	//echo $file_out;
	readfile($file_out);
}

function checkValidEndpoint(mixed $request)
{
	global $endpoints;
	//$endpoints = array("hug", "kiss", "kill");
	//print_r($request);
	$parsed_string = str_replace('/','',$request);
	if (in_array($parsed_string, $endpoints))
		returnImage($parsed_string);
	else
		echo "Ups, error...";
}


$request = $_SERVER['REQUEST_URI'];
switch ($request)
{
case '':
case'/':

	echo "VALID ENDPOINTS:<br>";
	foreach($endpoints as $key => $value)
		echo '<a href="' . $value .'">'. $value . '</a><br>';
	//print_r(explode($request, "/"));
	//echo explode($request, "/");
	break ;
default:
	checkValidEndpoint($request);
}
?>
