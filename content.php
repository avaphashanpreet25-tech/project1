<?php
$page=isset($_GET["page"])?$_GET["page"]:"h";
$links=array("login"=>"login.php", "register"=>"register.php","h"=>"homecontent.php","a"=>"aboutus.php","c"=>"contactus.php","f"=>"faq.php");
include($links["$page"]);

/*echo $page;
switch($page)
{
	case "login":
			include("login.php");
			break;
	case "register":
			include("register.php");
			break;
	case "h":
			include("homecontent.php");
			break;
	case "a":
			include("aboutus.php");
			break;
	case "c":
			include("contactus.php");
			break;
	case "f":
			include("faq.php");
			break;
}
*/
?>