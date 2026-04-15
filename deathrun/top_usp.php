<meta charset="UTF-8">
<link rel="stylesheet" href="./styles/css/index.css?v=<?php echo time(); ?>">
<html>
<head>
    <title>Fusion Gaming - Top USP Players</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<style>
#skill-level{
	width: max-content;
	margin-inline: auto;
}

#divisor{
    height: 85px;
    width: 2px;
    background: white;
    margin-left: 35px;
    margin-right: 35px;
}

p, span{
	color: white;
}
</style>
<body>
<?php include 'includes/header.php'; ?>

    <?php
    $page_title = '';
    $star_rating = 0;
    include 'includes/stars.php';
    ?>

</div>

<?php include 'includes/sample_data.php'; ?>

	<div>
		<table id="players-table">
			<tr id="table-header">
				<th>#</th>
				<th>Name</th>
				<th>Time</th>
				<th>Date</th>
				<th>Skill Level</th>
			</tr>
			<?php foreach ($sample_top15 as $row): ?>
			<tr style="<?php echo ($row['pos'] > 1) ? 'border-top: 1px solid #ddd;' : ''; ?>">
				<td id="player-pos_td">
					<?php if ($row['pos'] <= 3): ?>
						<img src="./styles/img/rank<?php echo $row['pos']; ?>.png" id="player-pos" alt="position" />
					<?php else: ?>
						<?php echo $row['pos']; ?>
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
			<?php endforeach; ?>
		</table>
	</div>
	<div style="padding: 20px;font-size: 13px;">
		<h1>Rules for USP Top 15:</h1>
		<p>1. Use USP Only</p>
		<p>2. Do not use Knife during the Run</p>
		<p>3. Do not start Timer with more than 280 Speed</p>
		<p>4. Do not use Double Jump</p>
		<p>5. Do not use VIP Menu</p>
		<br>
		<p>You can disable DJ and VIP Menu for making USP Top 15: /uspfocus</p>
		<br>
		<span>Breaking these rules will save your Run into Regular Top 15</span>
	</div>
	<?php include 'includes/footer.php'; ?>
</body>
</html>
