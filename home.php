<html>
<head>
<style type="text/css">
body
{
	background-color:gray;
}
#container
{
	width:800px;
	min-height:700px;
	border:solid 2px red;
	background-color:white;
	margin:0px auto;
}
.header
{
	height:100px;
	width:100%;
	border-bottom:solid 2px red;
}
.menu
{
	height:20px;
	width:100%;
	border-bottom:solid 2px red;
}
.left
{
	height:580px;
	width:150px;
	border-right:solid 2px red;
	float:left;
}
.content
{
	height:580px;
	/*border:solid 2px red;*/
	margin-left:150px;
}
.footer
{
	border-top:solid 2px red;
}
.loginbar
{
	text-align:right;
}
.menu ul
{
	margin:0px;
}
.menu li
{
	list-style:none;
	display:inline;
	margin:0px 50px;om
}
</style>
<?php
echo "<pre>";
print_r($_GET);
echo "</pre>";
?>
</head>
<body>
<div id="container">
<div class="header"><?php include("header.php") ?></div>
<div class="menu"><?php include("menu.php") ?></div>
<div class="left"><?php include("left.php") ?></div>
<div class="content"><?php include("content.php") ?></div>
<div class="footer"><?php include("footer.php") ?></div>
</div>
</body>
</html>