<?php

if (empty($statsInfo)) {
    echo "<div class='no-record-found text-center'>" . Label::getLabel('LBL_NO_RECORD_FOUND') . "</div>";
    exit;
}
?>
<ul class="list list--table">
    <?php
    foreach ($statsInfo as $row) {
        echo '<li>' . $row['language'] . ' <span class="count">' . $row['totalsold'] . ' sold</span></li>';
    }
    ?>
</ul>