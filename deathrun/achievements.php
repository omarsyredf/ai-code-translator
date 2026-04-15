<meta charset="UTF-8">
<link rel="stylesheet" href="./styles/css/index.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="./styles/css/achievements.css?v=<?php echo time(); ?>">
<html>
<head>
    <?php
    $target = isset($_GET['target']) ? htmlspecialchars($_GET['target']) : '';
    include 'includes/sample_data.php';
    $has_player = !empty($target);
    ?>
    <title>Fusion Gaming - <?php echo $has_player ? 'Achievements' : 'New User'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body>
<?php include 'includes/header.php'; ?>

</div>

	<div style="margin-top: 10px">
		<center>
		<table class="player_achievement_list" cellspacing="0">
			<colgroup>
				<col span="1" width="40px">
				<col span="1">
				<col span="1" width="25%">
				<col span="1" width="20%">
			</colgroup>
			<tbody>
			<?php foreach ($sample_achievements as $achievement): ?>
			<?php
				$is_locked = ($achievement['status'] === 'locked');
				$locked_class = $is_locked ? ' player_achievement--locked' : '';
				$progress_pct = ($achievement['total'] > 0) ? round(($achievement['progress'] / $achievement['total']) * 100) : 0;
			?>
			<tr>
				<td class="player_achievement<?php echo $locked_class; ?> player_achievement_icon_column">
					<?php if ($is_locked): ?>
						<img src="./img/padlock.png" alt="Locked" class="player_achievement_icon">
					<?php else: ?>
						&nbsp;
					<?php endif; ?>
				</td>
				<td class="player_achievement<?php echo $locked_class; ?>">
					<?php echo htmlspecialchars($achievement['name']); ?>
					<div class="achievement_progress">
						<div class="achievement_progress_fill" style="width: <?php echo $progress_pct; ?>%;">&#8203;</div>
					</div>
					<div class="achievement_progress_amount">
						<?php if ($achievement['total'] > 0): ?>
							<?php echo $achievement['progress']; ?>/<?php echo $achievement['total']; ?>
						<?php endif; ?>
					</div>
				</td>
				<td class="player_achievement<?php echo $locked_class; ?><?php echo $is_locked ? ' player_achievement_text--locked' : ''; ?>">
					<?php echo $is_locked ? 'LOCKED' : '&nbsp;'; ?>
				</td>
				<td class="player_achievement<?php echo $locked_class; ?> achievement_rewards_column">
					<ul class="achievement_rewards">
						<?php foreach ($achievement['rewards'] as $reward_name => $reward_value): ?>
						<li>
							<img src="./img/star.png" alt="Reward" class="achievement_reward_icon">
							<span class="achievement_reward_name"><?php echo $reward_name; ?></span>
							<span class="achievement_reward_value"><?php echo $reward_value; ?></span>
						</li>
						<?php endforeach; ?>
					</ul>
				</td>
			</tr>
			<tr><td colspan="100" height="5"></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		</center>
	</div>
	<?php include 'includes/footer.php'; ?>
</body>
</html>
