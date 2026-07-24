<?php
/*****************************************
**		 	Flyff Earthquake v4.0		**
**			  	 login.php				**
**		   Created by Treachery.		**
*****************************************/
require_once("inc/config.php");

function clean($var)
{
	if (is_int($var))
	{
		$var = $var;
	}
	else
	{
		$unpacked = unpack('H*hex',$var);
		$hex = '0x'.$unpacked['hex'];
		$var = $hex;
	}
	
	return $var;
}

session_start();

$mssql_con = mssql_connect($mssql_server, $mssql_username, $mssql_password);
if (!$mssql_con)
	die("Cannot connect to MSSQL Server.");

$account=clean(strtolower($_POST['account']));
$passwd=md5($client_salt.$_POST['password']);
$player=clean($_POST['character']);

if (isset($_GET['error']))
	$error=error($_GET['error']);

if (isset($_POST['account']))
{
	if ($account)
	{
		$account_query=mssql_query("SELECT * FROM [{$mssql_db['account']}].dbo.[ACCOUNT_TBL] WHERE account = {$account}");
		$account_row=mssql_fetch_array($account_query);
		if (mssql_num_rows($account_query)) {
			if ($account_row['password']==$passwd)
			{
				$character_query=mssql_query("SELECT * FROM [{$mssql_db['character']}].dbo.[CHARACTER_TBL] WHERE m_szName = {$player} AND isblock != 'D' AND account = {$account}");
				$character_row=mssql_fetch_array($character_query);
				if (mssql_num_rows($character_query))
				{
					$_SESSION['ifs_account'] = $_POST['account'];
					$_SESSION['ifs_player'] = $character_row['m_idPlayer'];
					$_SESSION['ifs_sindex'] = $character_row['serverindex'];
					$_SESSION['ifs_passwd'] = $passwd;
					
					if ($new_window)
						$open=true;
					else					
						header("Location: ".$shopurl);
				}
				else
					$error=error(4);
			}
			else
				$error=error(3);
		}
		else
			$error=error(2);
	}
	else
		$error=error(1);
}

if (isset($_GET['logout']))
{
	session_destroy();
	header("Location: login.php");
}

function error($id)
{
	switch($id)
	{
	case 1:
		$error = "No was account entered.";
	break;
	case 2:
		$error = "Invalid Account";
	break;
	case 3:
		$error = "Invalid Password.";
	break;
	case 4:
		$error = "Character does not exist or does not belong to you.";
	break;
	}
	
	return $error;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" 	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html>
<head>
	<title><?php echo $shop_title; ?></title>
	<link rel="stylesheet" type="text/css" href="style.css" />
	<script src="/js/jquery-1.3.2.min.js" type="text/javascript"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			$("input").focus(function() {
				$(this).addClass("input_sel");
			});
			$("input").blur(function() {
				$(this).removeClass("input_sel");
			});
			$("#account").focus();
		});
		
		<?php if (isset($_SESSION['ifs_account']))
		{
			if ($open)
				echo "openShop();";
		?>
		
		function openShop()
		{
			window.open('<?php echo $shopurl; ?>','<?php echo $shop_title; ?>','width=790,height=572,menubar=no,status=no,location=no,toolbar=no,scrollbars=no');
		}
		<?php } ?>
		document.oncontextmenu=new Function('return false;');
		document.ondragstart=new Function('return false;');
		document.onselectstart=new Function('return false;');
	</script>
</head>
<body>
    <div id="wrapper">
		<div id="header">
			<a id="logo" href="<?php echo $shopurl; ?>?nopopup"><img src="images/logo.png" alt="Flyff Cash Shop" /></a>
			<div id="menu">
				<div class="menublock">
				</div>
			</div>
		</div>
		<div id="content">
			<div id="left">
				<div id="list_outer">
					<div id="list">
						<?php if (isset($_SESSION['ifs_account'])) { ?>
						<div id="item_cat"><b class="title">Logged In</b></div>
						<div id="item_content">
							<div class="pagetitle warn"><img src="images/bullet.jpg" />Logged In</div>
							<div id="message">
								<p style="float: right;"><a href="?logout">Logout</a></p>
								<p>You are currently logged in as <b><?php echo $_SESSION['ifs_account']; ?></b>.</p>
								<p style="margin-top: 20%; text-align: center;"><b style="font-size: 200%;"><a href="<?php echo $new_window ? "javascript:openShop();" : $shopurl; ?>">Open Shop</a></b><?php if ($new_window) { ?><br/>No popups? <a href="<?php echo $shopurl; ?>?nopopup">Click here!</a><?php } ?></p>
							</div>
						</div>
						<?php } else { ?>
						<div id="item_cat"><b class="title">Login Below</b></div>
						<div id="item_content">
							<div class="pagetitle warn"><img src="images/bullet.jpg" />Login</div>
							<div id="message">
								<form method="post" style="margin: auto; margin-top: 10px; width: 400px;" action="login.php">
									<table>
										<tr>
											<td class="field"><label for="account">Account:</label></td>
											<td class="input"><input name="account" type="text" maxlength="16" id="account" /></td>
										</tr>
										<tr>
											<td class="field"><label for="password">Password:</label></td>
											<td class="input"><input name="password" type="password" maxlength="30" id="password" /></td>
										</tr>
										<tr>
											<td class="field"><label for="character">Character:</label></td>
											<td class="input"><input name="character" type="text" maxlength="16" id="character" /></td>
										</tr>
										<tr>
											<td colspan="2" class="submit"><input type="submit" value="Login" /></td>
										</td>
									</table>
									<?php if (isset($error)) { echo "<br/><span style='color: #ff0000;'>".$error."</span>"; } ?>
								</form>
							</div>
						</div>
						<?php } ?>
						<p id="page_nav"></p>
					</div>
				</div>
				<div id="bottom_menu">
				</div>
			</div>
			<div id="right">
				
            </div>
			<div class="clear"></div>
		</div>
		</div>
	</div>
    <div id="action" style="display:none;"></div>
</body>
</html>
</body>
</html>