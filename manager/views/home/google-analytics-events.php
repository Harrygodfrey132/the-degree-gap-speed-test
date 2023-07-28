<?php
if (isset($error)) {
    echo "<li>" . $errorMsg . "</li>";
    exit;
}
if (empty($statsInfo)) {
    echo "<div class='no-record-found text-center'>" . Label::getLabel('LBL_NO_RECORD_FOUND') . "</div>";
    exit;
}
$eventCountLbl = ['page_view' => ['txt' => 'Views', 'cls' => 'color-1'], 'confirm_order' => ['txt' => 'Conversions', 'cls' => 'color-2'], 'first_visit' => ['txt' => 'User', 'cls' => 'color-3'], 'book_lesson' => ['txt' => 'User', 'cls' => 'color-4'], 'book_class' => ['txt' => 'User', 'cls' => 'color-5'], 'book_course' => ['txt' => 'User', 'cls' => 'color-6'], 'book_trial_lesson' => ['txt' => 'User', 'cls' => 'color-7'], 'book_trial_course' => ['txt' => 'User', 'cls' => 'color-8']];
echo '<ul class="list list--graph">';
$labels = [];
$series = [];
foreach ($statsInfo as $key => $row) {
    if ($key == 'page_view') {
        continue;
    }
    $labels[] = ucwords(str_replace('_', ' ', $key));
    $series[] = $row;
    echo '<li class="' . $eventCountLbl[$key]['cls'] . '">' . ucwords(str_replace('_', ' ', $key)) . ' <span class="count">' . $row . '</span></li>';
}
echo '</ul>';
?>
<script>
    chartEventData = {
        labels: <?php echo json_encode($labels); ?>,
        series: <?php echo json_encode($series); ?>
    }
</script>