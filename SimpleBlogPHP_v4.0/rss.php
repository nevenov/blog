<?php 
namespace SimpleBlogPHP30;
header("Content-type: text/xml"); 
$installed = '';
include("configs.php");

$sql = "SELECT * FROM ".$TABLE["Options"];
$sql_result = sql_result($sql);
$Options = mysqli_fetch_assoc($sql_result);

echo '<?xml version="1.0" encoding="utf-8"?>';
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
	<atom:link href="<?php echo $CONFIG["full_url"]; ?>rss.php" rel="self" type="application/rss+xml" />
	<title>Blog RSS Feed</title>
	<description>Latest 10 posts from the blog</description>
	<link><?php echo $CONFIG["full_url"]; ?></link>
	<language>en-us</language>
	<lastBuildDate><?php echo date("D, d M Y H:i:s O"); ?></lastBuildDate>
	<ttl>60</ttl>
<?php
	$sql = "SELECT p.*, c.cat_name 
			FROM ".$TABLE["Posts"]." p 
			LEFT JOIN ".$TABLE["Categories"]." c ON p.cat_id = c.id 
			WHERE p.status='Posted' 
			ORDER BY p.publish_date DESC 
			LIMIT 0,10";
	$sql_result = sql_result($sql);
	while ($Post = mysqli_fetch_assoc($sql_result)) {
		$isPermaLink = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFG1234567890'), 0, 30);
		
		// Strip HTML and limit description length
		$description = ReadDB($Post["post_text"]);
		$description = preg_replace('/<iframe.*?\/iframe>/i','', $description);
		$description = strip_tags($description, '<a><strong><em><br><p>');
		if (strlen($description) > 500) {
			$description = substr($description, 0, 500) . '...';
		}
		
		// Get post link
		$postLink = (trim($Options["items_link"])!='') 
			? ReadDB($Options["items_link"])."?pid=".$Post['id'] 
			: $CONFIG["full_url"]."preview.php?pid=".$Post["id"];
?>
	<item>
		<guid isPermaLink='false'><?php echo $isPermaLink.$Post["id"]; ?></guid>
		<title><![CDATA[<?php echo ReadDB($Post["post_title"]); ?>]]></title>
        <link><?php echo $postLink; ?></link>
		<description><![CDATA[<?php echo $description; ?>]]></description>
        <pubDate><?php echo date("D, d M Y H:i:s O",strtotime($Post["publish_date"])); ?></pubDate>
		<?php if (!empty($Post["cat_name"])) { ?>
		<category><![CDATA[<?php echo ReadDB($Post["cat_name"]); ?>]]></category>
		<?php } ?>
		<?php if (!empty($Post["image"])) { 
			$imageUrl = $CONFIG["full_url"].$CONFIG["upload_folder"].ReadDB($Post["image"]);
			$imagePath = $CONFIG["server_path"].$CONFIG["upload_folder"].ReadDB($Post["image"]);
			if (file_exists($imagePath)) {
				$imageSize = filesize($imagePath);
				$imageMime = 'image/jpeg'; // default
				if (function_exists('mime_content_type')) {
					$imageMime = mime_content_type($imagePath);
				} elseif (function_exists('finfo_file')) {
					$finfo = finfo_open(FILEINFO_MIME_TYPE);
					$imageMime = finfo_file($finfo, $imagePath);
				}
		?>
		<enclosure url="<?php echo $imageUrl; ?>" length="<?php echo $imageSize; ?>" type="<?php echo $imageMime; ?>" />
		<?php 
			}
		} ?>
	</item>
<?php } ?>
</channel>
</rss>