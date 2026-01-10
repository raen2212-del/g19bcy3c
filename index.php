<?php
include 'includes/header.inc.php';
include 'includes/navbar.inc.php';

$avaible_page = ['login','register'];

if(isset($_GET['page']) ) {

$page = $_GET['page'];
if (in_array($page , $avaible_page)) {
  

include './pages/' . $page .'.php';}
}  else  {
  echo'<h1> 404 page not found<h1>';
}  
include 'includes/footer.inc.php';

?>