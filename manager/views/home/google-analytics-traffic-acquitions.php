<?php
if (isset($error)) {
    echo "<li>" . $errorMsg . "</li>";
    exit;
}
if (empty($statsInfo)) {
    echo "<div class='no-record-found text-center'>" . Label::getLabel('LBL_NO_RECORD_FOUND') . "</div>";
    exit;
}
echo '<ul class="list list--graph">';
$eventCountLbl = ['Direct' => ['txt' => 'Direct', 'cls' => 'color-4'], 'Referral' => ['txt' => 'Referral', 'cls' => 'color-5'], 'Unassigned' => ['txt' => 'Unassigned', 'cls' => 'color-6']];
$labels = [];
$series = [];
foreach ($statsInfo as $key => $row) {
    if (!in_array(str_replace('_', ' ', $key), ['Direct', 'Referral', 'Unassigned'])) {
        continue;
    }
    $labels[] = ucwords(str_replace('_', ' ', $key));
    $series[] = $row;
    echo '<li class="' . $eventCountLbl[$key]['cls'] . '">' . ucwords(str_replace('_', ' ', $key)) . ' <span class="count">' . $row . '</span></li>';
}
echo '</ul>';
?>
<script>
    chartTrafficData = {
        labels: <?php echo json_encode($labels); ?>,
        series: <?php echo json_encode($series); ?>
    }
</script>