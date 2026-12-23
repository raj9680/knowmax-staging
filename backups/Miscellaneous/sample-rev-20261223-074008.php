<?php
// Sample page for the Miscellaneous folder. Plain PHP, not a WordPress template.
$page_title = 'Sample page';
$updated    = date( 'j F Y', filemtime( __FILE__ ) );
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Knowmax · Miscellaneous · <?php echo htmlspecialchars( $page_title ); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;600&amp;display=swap" rel="stylesheet">
<style>
body{margin:0;background:#FFFFFF;color:#0B1533;font-family:Geist,Inter,system-ui,sans-serif;font-size:17px;line-height:1.5;-webkit-font-smoothing:antialiased}
.ms-wrap{max-width:1240px;margin:0 auto;box-sizing:border-box;padding:clamp(72px,9vw,136px) clamp(20px,4vw,48px)}
.ms-label{margin:0 0 18px;color:#2B4CF0;font-weight:600}
.ms-title{margin:0 0 18px;font-weight:600;font-size:clamp(42px,5.2vw,74px);line-height:1.02;letter-spacing:-.04em}
.ms-lead{margin:0;max-width:600px;font-size:19px;color:#46506B}
.ms-date{margin:48px 0 0;padding-top:20px;border-top:1px solid #E1E5EF;color:#46506B}
</style>
</head>
<body>
<main class="ms-wrap">
<p class="ms-label">Miscellaneous</p>
<h1 class="ms-title"><?php echo htmlspecialchars( $page_title ); ?></h1>
<p class="ms-lead">This is a placeholder page in the Miscellaneous folder. Replace this text with the real content.</p>
<p class="ms-date">Last updated: <?php echo $updated; ?></p>
</main>
</body>
</html>
