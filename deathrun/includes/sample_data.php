<?php
// Sample data for demonstration - replace with database queries in production

$sample_top15 = [
    ['pos' => 1, 'name' => 'Stefan Cirovic', 'time' => '00:03.137', 'date' => '20. January 2026 - 20:37', 'skill' => 'GOAT', 'skill_bg' => '#5c00e6', 'skill_color' => '#290066', 'skill_border' => '#3d0099', 'country' => 'rs', 'steam' => 'STEAM_0:1:437987819'],
    ['pos' => 2, 'name' => 'ProRunner', 'time' => '00:04.521', 'date' => '18. January 2026 - 15:12', 'skill' => 'Professional', 'skill_bg' => '#ff0000', 'skill_color' => '#660000', 'skill_border' => '#660000', 'country' => 'bg', 'steam' => 'STEAM_0:0:544855658'],
    ['pos' => 3, 'name' => 'SpeedDemon', 'time' => '00:05.339', 'date' => '15. January 2026 - 22:05', 'skill' => 'Skilled', 'skill_bg' => '#00ffff', 'skill_color' => '#005ce6', 'skill_border' => '#005ce6', 'country' => 'us', 'steam' => 'STEAM_0:0:597749530'],
    ['pos' => 4, 'name' => 'NightHawk', 'time' => '00:06.112', 'date' => '14. January 2026 - 19:33', 'skill' => 'Experienced', 'skill_bg' => '#ffcc99', 'skill_color' => '#ff8c1a', 'skill_border' => '#ff8c1a', 'country' => 'gb', 'steam' => 'STEAM_0:0:587110545'],
    ['pos' => 5, 'name' => 'FlashPoint', 'time' => '00:07.845', 'date' => '12. January 2026 - 14:20', 'skill' => 'Beginner', 'skill_bg' => '#ffff99', 'skill_color' => '#ffc34d', 'skill_border' => '#ffc34d', 'country' => 'de', 'steam' => 'STEAM_0:0:536460992'],
    ['pos' => 6, 'name' => 'ShadowFx', 'time' => '00:08.201', 'date' => '10. January 2026 - 11:45', 'skill' => 'Noob', 'skill_bg' => '#e6e6e6', 'skill_color' => '#808080', 'skill_border' => '#808080', 'country' => 'rs', 'steam' => 'STEAM_0:0:441414171'],
    ['pos' => 7, 'name' => 'PixelKing', 'time' => '00:09.654', 'date' => '8. January 2026 - 09:15', 'skill' => 'Noob', 'skill_bg' => '#e6e6e6', 'skill_color' => '#808080', 'skill_border' => '#808080', 'country' => 'ua', 'steam' => 'STEAM_0:0:631223031'],
    ['pos' => 8, 'name' => 'TurboBlaze', 'time' => '00:10.102', 'date' => '6. January 2026 - 20:50', 'skill' => 'Experienced', 'skill_bg' => '#ffcc99', 'skill_color' => '#ff8c1a', 'skill_border' => '#ff8c1a', 'country' => 'pk', 'steam' => 'STEAM_0:1:184588183'],
    ['pos' => 9, 'name' => 'VortexPro', 'time' => '00:11.229', 'date' => '5. January 2026 - 18:30', 'skill' => 'Skilled', 'skill_bg' => '#00ffff', 'skill_color' => '#005ce6', 'skill_border' => '#005ce6', 'country' => 'tn', 'steam' => 'STEAM_0:0:79973208'],
    ['pos' => 10, 'name' => 'AlphaStrike', 'time' => '00:12.084', 'date' => '4. January 2026 - 16:22', 'skill' => 'Beginner', 'skill_bg' => '#ffff99', 'skill_color' => '#ffc34d', 'skill_border' => '#ffc34d', 'country' => 'ma', 'steam' => 'STEAM_1:0:317436716'],
    ['pos' => 11, 'name' => 'ZeroGravity', 'time' => '00:13.501', 'date' => '3. January 2026 - 14:10', 'skill' => 'Noob', 'skill_bg' => '#e6e6e6', 'skill_color' => '#808080', 'skill_border' => '#808080', 'country' => 'dz', 'steam' => 'STEAM_1:0:926583458'],
    ['pos' => 12, 'name' => 'ThunderBolt', 'time' => '00:14.859', 'date' => '2. January 2026 - 12:05', 'skill' => 'Professional', 'skill_bg' => '#ff0000', 'skill_color' => '#660000', 'skill_border' => '#660000', 'country' => 'hr', 'steam' => 'STEAM_0:0:613958566'],
    ['pos' => 13, 'name' => 'IceBreaker', 'time' => '00:15.220', 'date' => '1. January 2026 - 10:00', 'skill' => 'Experienced', 'skill_bg' => '#ffcc99', 'skill_color' => '#ff8c1a', 'skill_border' => '#ff8c1a', 'country' => 'ro', 'steam' => 'STEAM_1:0:561299117'],
    ['pos' => 14, 'name' => 'BlazeMaster', 'time' => '00:16.445', 'date' => '31. December 2025 - 08:30', 'skill' => 'Noob', 'skill_bg' => '#e6e6e6', 'skill_color' => '#808080', 'skill_border' => '#808080', 'country' => 'jo', 'steam' => 'STEAM_1:0:625817434'],
    ['pos' => 15, 'name' => 'StarRunner', 'time' => '00:17.890', 'date' => '30. December 2025 - 06:15', 'skill' => 'Beginner', 'skill_bg' => '#ffff99', 'skill_color' => '#ffc34d', 'skill_border' => '#ffc34d', 'country' => 'ps', 'steam' => 'STEAM_0:1:760029452'],
];

$sample_top_jumps = [
    ['pos' => 1, 'name' => 'Stefan Cirovic', 'jumps' => 3958713, 'skill' => 'GOAT', 'skill_bg' => '#5c00e6', 'skill_color' => '#290066', 'skill_border' => '#3d0099', 'country' => 'rs', 'steam' => 'STEAM_0:1:437987819'],
    ['pos' => 2, 'name' => 'JumpKing', 'jumps' => 3200450, 'skill' => 'Professional', 'skill_bg' => '#ff0000', 'skill_color' => '#660000', 'skill_border' => '#660000', 'country' => 'bg', 'steam' => 'STEAM_0:0:544855658'],
    ['pos' => 3, 'name' => 'AirWalker', 'jumps' => 2850100, 'skill' => 'Skilled', 'skill_bg' => '#00ffff', 'skill_color' => '#005ce6', 'skill_border' => '#005ce6', 'country' => 'us', 'steam' => 'STEAM_0:0:597749530'],
    ['pos' => 4, 'name' => 'BounceHero', 'jumps' => 2500800, 'skill' => 'Experienced', 'skill_bg' => '#ffcc99', 'skill_color' => '#ff8c1a', 'skill_border' => '#ff8c1a', 'country' => 'gb', 'steam' => 'STEAM_0:0:587110545'],
    ['pos' => 5, 'name' => 'SkyLeaper', 'jumps' => 2100300, 'skill' => 'Beginner', 'skill_bg' => '#ffff99', 'skill_color' => '#ffc34d', 'skill_border' => '#ffc34d', 'country' => 'de', 'steam' => 'STEAM_0:0:536460992'],
    ['pos' => 6, 'name' => 'HighFlyer', 'jumps' => 1900200, 'skill' => 'Experienced', 'skill_bg' => '#ffcc99', 'skill_color' => '#ff8c1a', 'skill_border' => '#ff8c1a', 'country' => 'rs', 'steam' => 'STEAM_0:0:441414171'],
    ['pos' => 7, 'name' => 'CloudJumper', 'jumps' => 1750100, 'skill' => 'Noob', 'skill_bg' => '#e6e6e6', 'skill_color' => '#808080', 'skill_border' => '#808080', 'country' => 'ua', 'steam' => 'STEAM_0:0:631223031'],
    ['pos' => 8, 'name' => 'HopMaster', 'jumps' => 1650500, 'skill' => 'Noob', 'skill_bg' => '#e6e6e6', 'skill_color' => '#808080', 'skill_border' => '#808080', 'country' => 'pk', 'steam' => 'STEAM_0:1:184588183'],
    ['pos' => 9, 'name' => 'SpringFoot', 'jumps' => 1593470, 'skill' => 'Skilled', 'skill_bg' => '#00ffff', 'skill_color' => '#005ce6', 'skill_border' => '#005ce6', 'country' => 'tn', 'steam' => 'STEAM_0:0:79973208'],
    ['pos' => 10, 'name' => 'LeapFrog', 'jumps' => 1500200, 'skill' => 'Beginner', 'skill_bg' => '#ffff99', 'skill_color' => '#ffc34d', 'skill_border' => '#ffc34d', 'country' => 'ma', 'steam' => 'STEAM_1:0:317436716'],
];

$sample_countries = [
    ['pos' => 1, 'country' => 'Serbia', 'code' => 'rs', 'reputation' => 11938],
    ['pos' => 2, 'country' => 'Bulgaria', 'code' => 'bg', 'reputation' => 6248],
    ['pos' => 3, 'country' => 'United States', 'code' => 'us', 'reputation' => 3529],
    ['pos' => 4, 'country' => 'United Kingdom', 'code' => 'gb', 'reputation' => 3167],
    ['pos' => 5, 'country' => 'Pakistan', 'code' => 'pk', 'reputation' => 2109],
    ['pos' => 6, 'country' => 'Tunisia', 'code' => 'tn', 'reputation' => 1540],
    ['pos' => 7, 'country' => 'Morocco', 'code' => 'ma', 'reputation' => 1458],
    ['pos' => 8, 'country' => 'Germany', 'code' => 'de', 'reputation' => 1358],
    ['pos' => 9, 'country' => 'Ukraine', 'code' => 'ua', 'reputation' => 1079],
    ['pos' => 10, 'country' => 'Algeria', 'code' => 'dz', 'reputation' => 925],
    ['pos' => 11, 'country' => 'Hashemite Kingdom of Jordan', 'code' => 'jo', 'reputation' => 744],
    ['pos' => 12, 'country' => 'Palestine', 'code' => 'ps', 'reputation' => 669],
    ['pos' => 13, 'country' => 'Croatia', 'code' => 'hr', 'reputation' => 614],
    ['pos' => 14, 'country' => 'South Africa', 'code' => 'za', 'reputation' => 540],
    ['pos' => 15, 'country' => 'Romania', 'code' => 'ro', 'reputation' => 242],
];

$sample_player = [
    'name' => 'Stefan Cirovic',
    'avatar' => 'https://avatars.steamstatic.com/fef49e7fa7e1997310d705b2a6158ff8dc1cdfeb_full.jpg',
    'country' => 'rs',
    'country_name' => 'Serbia',
    'skill' => 'GOAT',
    'skill_bg' => '#5c00e6',
    'skill_color' => '#290066',
    'skill_border' => '#3d0099',
    'reputation' => 10000,
    'total_jumps' => 3958713,
    'maps_completed' => 310,
    'time_played' => '6,068.00 h',
    'last_seen' => '15. April 2026 - 15:58',
    'steam' => 'STEAM_0:1:437987819',
    'records' => [
        ['pos' => 2, 'map' => 'deathrun_simpsons_world', 'time' => '00:03.137', 'date' => '20. January 2026 - 20:37', 'stars' => 2],
        ['pos' => 1, 'map' => 'deathrun_italy', 'time' => '00:05.339', 'date' => '20. January 2026 - 01:08', 'stars' => 2],
        ['pos' => 1, 'map' => 'deathrun_badblood_v2', 'time' => '00:11.229', 'date' => '15. February 2026 - 01:51', 'stars' => 2],
        ['pos' => 2, 'map' => 'deathrun_winter2011_final', 'time' => '00:12.084', 'date' => '7. February 2026 - 00:32', 'stars' => 2],
        ['pos' => 3, 'map' => 'deathrun_gb_winter_final4', 'time' => '00:12.302', 'date' => '20. January 2026 - 20:25', 'stars' => 2],
    ],
];

$sample_achievements = [
    ['name' => 'Jump 50 Times', 'progress' => 0, 'total' => 50, 'status' => 'unlocked', 'rewards' => ['XP' => 10, 'Gold' => 2, 'Tokens' => 1, 'Points' => 3]],
    ['name' => 'Duck 20 Times', 'progress' => 0, 'total' => 20, 'status' => 'locked', 'rewards' => ['XP' => 10, 'Gold' => 2, 'Tokens' => 1, 'Points' => 3]],
    ['name' => 'Kill 2 Times', 'progress' => 0, 'total' => 2, 'status' => 'locked', 'rewards' => ['XP' => 10, 'Gold' => 2, 'Tokens' => 1, 'Points' => 3]],
    ['name' => 'Finish 1 Map', 'progress' => 0, 'total' => 1, 'status' => 'locked', 'rewards' => ['XP' => 10, 'Gold' => 2, 'Tokens' => 1, 'Points' => 3]],
    ['name' => 'Deal 100 Damage', 'progress' => 0, 'total' => 100, 'status' => 'locked', 'rewards' => ['XP' => 10, 'Gold' => 2, 'Tokens' => 1, 'Points' => 3]],
    ['name' => 'Play 1 Hour', 'progress' => 0, 'total' => 1, 'status' => 'locked', 'rewards' => ['XP' => 10, 'Gold' => 2, 'Tokens' => 1, 'Points' => 3]],
    ['name' => 'Jump 500 Times', 'progress' => 0, 'total' => 500, 'status' => 'locked', 'rewards' => ['XP' => 100, 'Gold' => 10, 'Tokens' => 3, 'Points' => 20]],
    ['name' => 'Duck 200 Times', 'progress' => 0, 'total' => 200, 'status' => 'locked', 'rewards' => ['XP' => 100, 'Gold' => 10, 'Tokens' => 3, 'Points' => 20]],
    ['name' => 'Kill 20 Times', 'progress' => 0, 'total' => 20, 'status' => 'locked', 'rewards' => ['XP' => 100, 'Gold' => 10, 'Tokens' => 3, 'Points' => 20]],
    ['name' => 'Finish 10 Maps', 'progress' => 0, 'total' => 10, 'status' => 'locked', 'rewards' => ['XP' => 100, 'Gold' => 10, 'Tokens' => 3, 'Points' => 20]],
    ['name' => 'Kill 500 Times', 'progress' => 0, 'total' => 500, 'status' => 'locked', 'rewards' => ['XP' => 8000, 'Gold' => 250, 'Tokens' => 30, 'Points' => 200]],
    ['name' => 'Deal 200,000 Damage', 'progress' => 0, 'total' => 200000, 'status' => 'locked', 'rewards' => ['XP' => 8000, 'Gold' => 250, 'Tokens' => 30, 'Points' => 200]],
    ['name' => 'Travel 1,000 Kilometer', 'progress' => 0, 'total' => 1000, 'status' => 'locked', 'rewards' => ['XP' => 8000, 'Gold' => 250, 'Tokens' => 30, 'Points' => 200]],
    ['name' => 'Play 3,000 Hours', 'progress' => 0, 'total' => 3000, 'status' => 'locked', 'rewards' => ['XP' => 8000, 'Gold' => 250, 'Tokens' => 30, 'Points' => 200]],
    ['name' => 'Finish 320 Maps', 'progress' => 0, 'total' => 320, 'status' => 'locked', 'rewards' => ['XP' => 8000, 'Gold' => 250, 'Tokens' => 30, 'Points' => 200]],
    ['name' => 'Finish All Maps', 'progress' => 0, 'total' => 0, 'status' => 'locked', 'rewards' => ['XP' => 10000, 'Gold' => 300, 'Tokens' => 40, 'Points' => 250]],
];
