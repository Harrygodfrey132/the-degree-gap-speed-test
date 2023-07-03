<?php
if (isset($error)) {
    echo "<li>" . $errorMsg . "</li>";
    exit;
}
if (empty($statsInfo)) {
    echo "<li>" . Label::getLabel('LBL_NO_RECORD_FOUND') . "</li>";
    exit;
}
echo '<ul class="list list--vertical theme--txtcolor theme--hovercolor">';
$labels = [];
$series = [];
foreach ($statsInfo as $key => $row) {
    $labels[] = ucwords(str_replace('_', ' ', $key));
    $series[] = $row;
    echo '<li>' . ucwords(str_replace('_', ' ', $key)) . ' <span class="count">' . $row . ' USER</span></li>';
}
echo '</ul>';
?>
<script>
    chartTrafficData = {
        labels: <?php echo json_encode($labels); ?>,
        series: <?php echo json_encode($series); ?>
    }
</script>
