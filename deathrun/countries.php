<meta charset="UTF-8">
<link rel="stylesheet" href="./styles/css/index.css?v=<?php echo time(); ?>">
<html>
<head>
    <title>Fusion Gaming - Top Countries</title>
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

</div>

<?php include 'includes/sample_data.php'; ?>

	<div>
		<table id="players-table">
			<tr id="table-header">
				<th>#</th>
				<th>Country</th>
				<th>Reputation</th>
			</tr>
			<?php foreach ($sample_countries as $row): ?>
			<tr style="<?php echo ($row['pos'] > 1) ? 'border-top: 1px solid #ddd;' : ''; ?>">
				<td id="player-pos_td">
					<?php if ($row['pos'] <= 3): ?>
						<img src="./styles/img/rank<?php echo $row['pos']; ?>.png" id="player-pos" alt="position" />
					<?php else: ?>
						<?php echo $row['pos']; ?>
					<?php endif; ?>
				</td>
				<td style="text-align: center">
					<a class="flex justify-center" href="top_country.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>&country=<?php echo $row['code']; ?>">
						<img src="./styles/img/countries/<?php echo $row['code']; ?>.png" id="container-player_country" alt="country" style="margin-right: 5px" />
						<span id="player-name"><?php echo htmlspecialchars($row['country']); ?></span>
					</a>
				</td>
				<td><?php echo number_format($row['reputation']); ?></td>
			</tr>
			<?php endforeach; ?>
		</table>
	</div>
	<?php include 'includes/footer.php'; ?>
</body>
</html>
