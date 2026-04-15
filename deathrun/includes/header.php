<?php
$base_url = '';
$map = isset($_GET['map']) ? htmlspecialchars($_GET['map']) : '';
$player = isset($_GET['player']) ? htmlspecialchars($_GET['player']) : '';
$target = isset($_GET['target']) ? htmlspecialchars($_GET['target']) : '';
?>
<div id="container-header">
    <div id="container-header_img">
        <a href="<?php echo $base_url; ?>index.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>" id="top-btn">
            <img src="./styles/img/knife.png" style="width: 15px;" />
            <span>Top 15</span>
        </a>
        <a href="<?php echo $base_url; ?>top_usp.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>" id="top_usp-btn">
            <img src="./styles/img/usp.png" style="width: 15px;" />
            <span>Top 15 USP</span>
        </a>
        <a href="<?php echo $base_url; ?>top_jumps.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>" id="top_jumps-btn">
            <img src="./styles/img/jumps.png" style="width: 15px;" />
            <span>Top Jumps</span>
        </a>
        <a href="<?php echo $base_url; ?>countries.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>" id="countries-btn">
            <img src="./styles/img/country.png" style="width: 15px;" />
            <span>Top Countries</span>
        </a>
        <a href="<?php echo $base_url; ?>player.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>&target=<?php echo $target; ?>" id="stats-btn">
            <img src="./styles/img/stats.png" style="width: 15px;" />
            <span>My Statistics</span>
        </a>
        <a href="<?php echo $base_url; ?>achievements.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>&target=<?php echo $target; ?>" id="stats-btn">
            <img src="./styles/img/achievements.png" style="width: 15px;" />
            <span>My Achievements</span>
        </a>
    </div>
