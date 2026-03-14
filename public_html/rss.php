<?php
header('Content-Type: application/rss+xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8" ?>';
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
  <title>Astroyds Blog</title>
  <link>https://astroyds.com/blog/</link>
  <description>Thoughts, dispatches, and updates from the vanguard of progress.</description>
  <atom:link href="https://astroyds.com/rss.php" rel="self" type="application/rss+xml" />

  <item>
    <title>The Genesis of BulletPROOF</title>
    <link>https://astroyds.com/blog/posts/sample-post-1.php</link>
    <description>Why physical and digital security are two sides of the same coin...</description>
    <pubDate><?= date('r', strtotime('-1 month')) ?></pubDate>
    <guid>https://astroyds.com/blog/posts/sample-post-1.php</guid>
  </item>

  <item>
    <title>Bridging the Atmosphere</title>
    <link>https://astroyds.com/blog/posts/sample-post-2.php</link>
    <description>RIFT's latest milestone in tensile composites pushes us closer to economically viable near-Earth orbits.</description>
    <pubDate><?= date('r', strtotime('-2 months')) ?></pubDate>
    <guid>https://astroyds.com/blog/posts/sample-post-2.php</guid>
  </item>

  <item>
    <title>The Architecture of Silence</title>
    <link>https://astroyds.com/blog/posts/sample-post-3.php</link>
    <description>A meditation on IDLE's commitment to silent operation...</description>
    <pubDate><?= date('r', strtotime('-3 months')) ?></pubDate>
    <guid>https://astroyds.com/blog/posts/sample-post-3.php</guid>
  </item>
</channel>
</rss>
