    <div id="header" style="text-align: center;white-space: nowrap;">
        <div style="text-align: center; display: inline-block;vertical-align: middle;">
            <h1 id="header-text" style="display: inline-block;"><?php echo isset($page_title) ? $page_title : ''; ?></h1>
            <div id="stars">
                <?php
                $star_count = isset($star_rating) ? $star_rating : 0;
                for ($i = 1; $i <= 5; $i++) {
                    $color = ($i <= $star_count) ? 'yellow' : 'lightgray';
                    echo "<span style='font-size: 26px; color: {$color}; display: inline-block; margin-right: 3px;' id='star{$i}'>★</span>";
                }
                ?>
            </div>
        </div>
    </div>
