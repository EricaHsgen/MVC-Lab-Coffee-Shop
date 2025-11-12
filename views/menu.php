<h2>Menu</h2>

<?php if(empty($drinks)): ?>
    <p>No Drinks Found.</p>
<?php else: ?>
    <?php foreach($drinks as $d): ?>
        <?=  htmlspecialchars($d['name']) ?>
            - <?= htmlspecialchars($d['size']) ?>
            - <?= htmlspecialchars($d['price']) ?>

            <?php 
                if($d['available'] == 1){
                    echo(" - available");
                }
                elseif($d['available'] == 0){
                    echo(" - unavailable");
                }
                else{
                    echo("empty");
                }
            ?>
        <br>
    <?php endforeach; ?>
<?php endif; ?>