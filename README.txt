******************************************
**		 	Flyff Earthquake v4.0		**
**				 README.txt				**
**		   Created by Treachery.		**
******************************************
 I. Introduction
 
	Thanks for downloading Flyff Earthquake (previously "Premium Shop") created by
 yours truly, Treachery. This release was because it was partially done and I felt
 like I should finish something once started. There will most likely be no further
 updates to the Flyff Earthquake product. But no one knows exactly what the future
 fortells. ;)

 II. Files Included
	images/
		items/
		--There are too many files here to be listed.--
	inc/
		config.php
		functions.php
	js/
		jquery-1.3.2.min.js
	BackendPanel.php
	ChargeItem.php
	favicon.ico
	GetItemInfo.php
	GetItemList.php
	index.php
	login.php
	PREMIUM_SHOP_TBL.sql
	README.txt
	style.css

 III. Updates
	There are many new updates that have came with this release of Flyff Earthquake.
		- Added an Item Panel. To get to it, your username must be in the $editor_list
			array and $enable_edit must be set to true. You will be able to see it in
			the top right corner of the shop, next to where "Logout/Close Window",
			and "Search Shop" are.
		- Added a Search Shop feature. Enabled by default, the link to open a search
			box is located in the top right corner of the shop window.
		- Updated Security. The shop now uses an updated form of security where PHP
			variables are converted into hex, then used in queries. This has an
			exception for some data values that cannot handle this method, or for
			integer variables, as it's not needed.
		- Created a new form of shop display where upon login (set by default), the
			shop window will appear in a new popup window. There will be a link to
			the only form of the shop if the user cannot open popups or is unaware
			of how to allow them. This can be disabled entirely if undesired by
			setting the $new_window variable to false.
		- Updated the login.php page to allow logging out of an account.
		- Changed the category list display to match how I originally intended it to
			be. Items will now display in ascending order of ID based on which
			category it lies in.
		- Cleaned up the codes on all of the pages. Functions.php is still somewhat
			messy, but it's not like you will need to dumpster dive in there too
			much.

 IV. Upgrading v3 to v4
	If you wish to upgrade version 3 to version 4, you only need to copy in the
 files. There were no SQL changes in this version upgrade. In the images directory,
 fail.psd was added to allow players to be able to change the fail.jpg image to
 place their own currency into that image. As well, the default of fail.jpg was
 changed to dPoints, just like in the config.php file.
 
 V. Installing v4
	New to Flyff Earthquake? Well, installation really isn't that hard! First, you
 should start by executing the PREMIUM_SHOP_TBL.sql into your database. This file
 will do the following:
	- Create the PREMIUM_SHOP_TBL in the CHARACTER_01_DBF database.
	- Populate the PREMIUM_SHOP_TBL with the default items.
	- Create the "shopMessengerList" stored procedure.
	- Create the "shopSendItem" stored procedure.
 After executing the SQL file, you will need to configure your config.php file.
 Don't worry, it's not that hard. First, you need to configure your SQL connection
 information, which is the first five lines. If your SQL server is running on the
 same computer as the website, there's no need to change the host. Just make sure
 that the username and password are correct. You probably won't need to change the
 database name configs, either. The next thing you should configure are:
	$shop_title
	$new_window **
	$editor_list
	$enable_edit **
	$enable_search **
	$client_salt
	$cash_row *
	$cash_name
	$cash_name_min
	$popular **
	$paragraph['notice']
	$paragraph['warning']
	$gift_title
		* You should leave this at the default value unless, in your ACCOUNT_TBL,
			you have a different column for storing donation points/cash/etc.
		** These values are recommended that you keep as their default.
 Please keep in mind that there are more values in this config file that are not
 listed above for you to edit. This is because these values are used by the shop
 to keep things how they should be. Most of them would just mess the display up
 but $shopurl would prevent users from getting into the shop if the value was
 different from that of what was originally index.php.
	If you are wanting to place items into this list, you may need to get more
 shop display images. This release only comes with so little, so you may have to
 find the ones you are wanting. When you make an item, it will fetch the icons
 from images/items/. It then takes the item ID, so lets use 26456 (Perin) as an
 example. If the item is a bundle (the checkbox checked), then it will add
 _bundle to the image name. Lastly, it takes the extension placed in the image
 ext field and attaches it to the end*, like this:
	Layout: images/items/[itemid][(_bundle)?][ext]
	Example: images/items/26456.png [itemid: 26456, bundle: no, ext: .png]
	Example2: images/items/26456_bundle.gif [itemid: 26456, bundle: yes, ext: .gif]
 * Please remember that you MUST include the period before the extension (such
 as ".gif")! *
 
	Flyff Earthquake has been modified so much since its original release that
 you are free to link to it from a website. Although, you are still able to add
 it directly into your client, which is how it was intended to be since the
 beginning. Here's a little information on how to (taken from the original
 thread I made on RaGEZONE):
	"Once you have the shop set up in a directory in your web host and mssql
	functions are enabled, you need to hex edit your 'Neuz.exe'. Find 
	'http://billing.gpotato.com/Charge/FlyffItemList.asp' and replace the
	full URL to the URL of your web shop (for the eFlyff client).
	Open the Premium Shop inside of the client to see your lovely shop."

 VI. Thanks and Final Notes!
	Thanks everyone for supporting me in my creation of Flyff Earthquake. I'm
 glad that it has been such a success in its full release life! Please keep in
 mind that this layout was ripped from the official gPotato Flyff in-game shop!
 There will be no reskins released by myself!
 If you are ever in need of any help with this lovely shop, feel free to leave
 a message in the RaGEZONE thread, just remember that I am not a very active
 user and you may not get a response from me very often, if even at all.
 
							Have fun, and enjoy!
 
 [Flyff Earthquake was completely developed, coded, and released for free, and
 to be free forever by Treachery. It does use a ripped layout from gPotato, so
 that is copyrighted to them. The codes developed by Treachery for this shop
 are solely his, and are not to be sold for any means of gain or to be claimed
 as your own. Thank you for reading, and enjoy Flyff Earthquake v4.]
 
 RaGEZONE Thread URL: http://forum.ragezone.com/f457/premium-shop-660063/
 Demo Site URL: http://quake.flyffdev.co.cc/