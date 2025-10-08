<?php
error_reporting(0);
$callback = $_REQUEST['callback'];
if ( ! $callback ) {
	$callback = explode("?",end(explode("/",$_SERVER['REQUEST_URI'])));
	$callback = $callback[0];
}
$json = $_REQUEST['json'];
// Handle json parameter embedded in path (e.g., /???json=1)
if ( ! $json && strpos($_SERVER['REQUEST_URI'], 'json=1') !== false ) {
	$json = '1';
}
if($json) {
	echo $callback . '([ {"name": "John", "age": 21}, {"name": "Peter", "age": 25 } ])';
} else {
	echo $callback . '({ "data": {"lang": "en", "length": 25} })';
}
?>
