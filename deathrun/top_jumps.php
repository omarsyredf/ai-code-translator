<meta charset="UTF-8">
<link rel="stylesheet" href="./styles/css/index.css?v=<?php echo time(); ?>">
<html>
<head>
    <title>Fusion Gaming - Top Jumps</title>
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
				<th>Jumps</th>
				<th>Skill Level</th>
			</tr>
			<?php foreach ($sample_top_jumps as $row): ?>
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
				<td><?php echo number_format($row['jumps']); ?></td>
				<td>
					<div id="skill-level" style="background: <?php echo $row['skill_bg']; ?>;color: <?php echo $row['skill_color']; ?>;border: 2px solid <?php echo $row['skill_border']; ?>"><?php echo $row['skill']; ?></div>
				</td>
			</tr>
			<?php endforeach; ?>
		</table>
	</div>
	<?php include 'includes/footer.php'; ?>
</body>
</html>
