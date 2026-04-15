<meta charset="UTF-8">
<link rel="stylesheet" href="./styles/css/index.css?v=<?php echo time(); ?>">
<html>
<head>
    <?php
    $country_code = isset($_GET['country']) ? htmlspecialchars($_GET['country']) : '';
    include 'includes/sample_data.php';
    
    $country_name = '';
    foreach ($sample_countries as $c) {
        if ($c['code'] === $country_code) {
            $country_name = $c['country'];
            break;
        }
    }
    ?>
    <title>Fusion Gaming - Top Players from <?php echo $country_name; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<style>
#skill-level{
	width: max-content;
	margin-inline: auto;
}
</style>
<body>
<?php include 'includes/header.php'; ?>

    <?php
    $page_title = $country_name;
    $star_rating = 0;
    include 'includes/stars.php';
    ?>

</div>

	<div>
		<table id="players-table">
			<tr id="table-header">
				<th>#</th>
				<th>Name</th>
				<th>Time</th>
				<th>Date</th>
				<th>Skill Level</th>
			</tr>
			<?php
			$filtered = array_filter($sample_top15, function($row) use ($country_code) {
				return $row['country'] === $country_code;
			});
			$pos = 1;
			foreach ($filtered as $row):
			?>
			<tr style="<?php echo ($pos > 1) ? 'border-top: 1px solid #ddd;' : ''; ?>">
				<td id="player-pos_td">
					<?php if ($pos <= 3): ?>
						<img src="./styles/img/rank<?php echo $pos; ?>.png" id="player-pos" alt="position" />
					<?php else: ?>
						<?php echo $pos; ?>
					<?php endif; ?>
				</td>
				<td style="text-align: center">
					<a class="flex" href="player.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>&target=<?php echo $row['steam']; ?>">
						<img src="./styles/img/countries/<?php echo $row['country']; ?>.png" id="container-player_country" alt="country" style="margin-right: 5px" />
						<span id="player-name"><?php echo htmlspecialchars($row['name']); ?></span>
					</a>
				</td>
				<td><?php echo $row['time']; ?></td>
				<td><?php echo $row['date']; ?></td>
				<td>
					<div id="skill-level" style="background: <?php echo $row['skill_bg']; ?>;color: <?php echo $row['skill_color']; ?>;border: 2px solid <?php echo $row['skill_border']; ?>"><?php echo $row['skill']; ?></div>
				</td>
			</tr>
			<?php $pos++; endforeach; ?>
			<?php if (empty($filtered)): ?>
			<tr><td colspan="5" style="text-align: center; color: white; padding: 20px;">No players found for this country</td></tr>
			<?php endif; ?>
		</table>
	</div>
	<?php include 'includes/footer.php'; ?>
</body>
</html>
