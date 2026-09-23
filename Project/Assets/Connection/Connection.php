<?php
$Servername ="localhost";
$Username ="root";
$Password ="";
$Database ="db_shopping";
$Con=mysqli_connect($Servername,$Username,$Password,$Database);
if(!$Con)
{
	echo "connection failed";
	
}
?>