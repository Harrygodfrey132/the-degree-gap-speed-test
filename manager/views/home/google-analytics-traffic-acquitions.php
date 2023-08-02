<?php
if (isset($error)) {
    echo "<li>" . $errorMsg . "</li>";
    exit;
}
if (empty($statsInfo)) {
    echo "<div class='no-record-found text-center'>" . Label::getLabel('LBL_NO_RECORD_FOUND') . "</div>";
    exit;
}

$eventCountLbl = ['Direct' => ['txt' => 'Direct', 'cls' => 'color-4'], 'Referral' => ['txt' => 'Referral', 'cls' => 'color-5'], 'Unassigned' => ['txt' => 'Unassigned', 'cls' => 'color-6']];
$chartTrafficData = [];
array_push($chartTrafficData, ['Task', 'Traffic Data']);
foreach ($statsInfo as $key => $row) {
    $series = [];
    if (!in_array(str_replace('_', ' ', $key), ['Direct', 'Referral', 'Unassigned'])) {
        continue;
    }
    $series[] = ucwords(str_replace('_', ' ', $key));
    $series[] = (int)$row;
    $chartTrafficData[] = $series;  
}
?>
<script>
    chartTrafficData = <?php echo json_encode($chartTrafficData); ?>
</script>