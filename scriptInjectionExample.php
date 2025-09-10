<?php
$param = $_GET['param'];
echo "<div>You entered: " . $param . "</div>";

/**
* http://localhost/tests/2.php?param=%3Cscript%3Ealert(%22error%20with%20fff%22)%3C/script%3E
*/
