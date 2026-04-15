<meta charset="UTF-8">
<link rel="stylesheet" href="./styles/css/index.css?v=<?php echo time(); ?>">
<html>
<head>
    <?php
    $target = isset($_GET['target']) ? htmlspecialchars($_GET['target']) : '';
    include 'includes/sample_data.php';
    $has_player = !empty($target);
    $player_data = $has_player ? $sample_player : null;
    ?>
    <title>Fusion Gaming - <?php echo $has_player ? htmlspecialchars($player_data['name']) : 'New User'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<style>
#player-avatar{
	width: 150px;
	height: 150px;
}

span{
	color: #dddddd;
	font-size: 17px;
	font-weight: 400;
}

table{
	background-color: transparent !important;
}

@media screen and (max-height: 350px){
	#player-avatar{
		width: 80px;
		height: 70px;
	}

	#skill-level{
		line-height: 9px;
		font-size: 9px !important;
	}

	td{
		font-weight: bold;
		font-size: 10px;
	}
	
	#table-player-stats td{
		line-height: 12px;
	}

	strong{
		font-size: 10px;
	}

	#star1, #star2, #star3, #star4, #star5{
		font-size: 10px !important;
	}
}
</style>
<body>
<?php include 'includes/header.php'; ?>

</div>

	<div>
		<?php if (!$has_player): ?>
			<h2 style="text-align: center;color: white;margin-top: 2rem">There are no records</h2>
		<?php else: ?>
		<table style="margin-top: 10px;">
    		<tbody>
        		<tr>
            		<td style="text-align: center; vertical-align: top; padding: 10px;">
                		<img id="player-avatar" src="<?php echo $player_data['avatar']; ?>" alt="avatar" />
                		<br />
                		<div style="margin-top: 5px">
                    		<img src="./styles/img/countries/<?php echo $player_data['country']; ?>.png" id="container-player_country" alt="country" style="margin-right: 5px;vertical-align: middle" />
                    		<span style="font-size: 20px;font-weight: 600"><?php echo htmlspecialchars($player_data['name']); ?></span>
                		</div>
            		</td>
            		<td id="divisor"></td>
            		<td style="vertical-align: top; padding: 10px;">
                		<table id="table-player-stats" style="color: #ddd; font-size: 14px;">
                    		<tr>
                        		<td><strong>Skill Level:</strong></td>
                        		<td id="level">
                            		<div id="skill-level" style="background: <?php echo $player_data['skill_bg']; ?>; 
                                                      color: <?php echo $player_data['skill_color']; ?>; 
                                                      border: 2px solid <?php echo $player_data['skill_border']; ?>;">
                                		<?php echo $player_data['skill']; ?>
                            		</div>
                        		</td>
                    		</tr>
                    		<tr>
                        		<td><strong>Reputation:</strong></td>
                        		<td><?php echo number_format($player_data['reputation']); ?></td>
                    		</tr>
                    		<tr>
                        		<td><strong>Total Jumps:</strong></td>
                        		<td><?php echo number_format($player_data['total_jumps']); ?></td>
                    		</tr>
                    		<tr>
                        		<td><strong>Maps Completed:</strong></td>
                        		<td><?php echo $player_data['maps_completed']; ?></td>
                    		</tr>
                    		<tr>
                        		<td><strong>Time Played:</strong></td>
                        		<td><?php echo $player_data['time_played']; ?></td>
                    		</tr>
                    		<tr>
                        		<td><strong>Last Seen:</strong></td>
                        		<td><?php echo $player_data['last_seen']; ?></td>
                    		</tr>
                		</table>
            		</td>
        		</tr>
    		</tbody>
		</table>
		<table id="players-table">
			<tr id="table-header">
				<th>#</th>
				<th>Maps</th>
				<th>Time</th>
				<th>Date</th>
				<th>Difficulty</th>
			</tr>
			<?php foreach ($player_data['records'] as $record): ?>
			<tr style="border-top: 1px solid #ddd;">
				<td id="player-pos_td">
					<?php if ($record['pos'] <= 3): ?>
						<img src="./styles/img/rank<?php echo $record['pos']; ?>.png" id="player-pos" alt="position" />
					<?php else: ?>
						<?php echo $record['pos']; ?>
					<?php endif; ?>
				</td>
				<td><a id="player-name" href="index.php?map=<?php echo $map; ?>&player=<?php echo $player; ?>&fmap=<?php echo $record['map']; ?>"><?php echo $record['map']; ?></a></td>
				<td><?php 
					$time_parts = explode('.', $record['time']);
					echo $time_parts[0] . ".<span style='color: #2852d3;font-size: 11px;font-weight: 500'>" . $time_parts[1] . "</span>";
				?></td>
				<td><?php echo $record['date']; ?></td>
				<td>
            		<div id="stars">
                		<?php for ($i = 1; $i <= 5; $i++): ?>
                			<span style='font-size: 20px; color: <?php echo ($i <= $record['stars']) ? 'yellow' : 'lightgray'; ?>; display: inline-block; margin-right: 3px;' id='star<?php echo $i; ?>'>★</span>
                		<?php endfor; ?>
            		</div>
				</td>
			</tr>
			<?php endforeach; ?>
		</table>
		<?php endif; ?>
	</div>
	<?php include 'includes/footer.php'; ?>
</body>
</html>
