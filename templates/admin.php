<?php

use Inc\Base\SnippetsListTable;

$snippets_table = new SnippetsListTable();
$snippets_table->prepare_items();

?>

<div class="wrap">
    <h1 class="wp-heading-inline"><?php _e('Code Snippets', 'code-snippets-ultimate'); ?></h1>
    <form method="post">
        <input type="hidden" name="page" value="csu_snippets">
        <?php
        $snippets_table->display();
        ?>
    </form>
</div>
