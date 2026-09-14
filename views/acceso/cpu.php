<?php
header('Content-Type: application/json');

function getCpuUsageLinux() {
    $stat1 = file_get_contents("/proc/stat");
    usleep(500000); // 0.5 segundos para que no sea tan lento
    $stat2 = file_get_contents("/proc/stat");

    $cpu1 = sscanf($stat1, "cpu  %d %d %d %d %d %d %d");
    $cpu2 = sscanf($stat2, "cpu  %d %d %d %d %d %d %d");

    if (!$cpu1 || !$cpu2) {
        return null;
    }

    $idle1 = $cpu1[3];
    $idle2 = $cpu2[3];

    $total1 = array_sum($cpu1);
    $total2 = array_sum($cpu2);

    $totalDiff = $total2 - $total1;
    $idleDiff = $idle2 - $idle1;

    if ($totalDiff === 0) return null;

    $cpuUsage = (1 - ($idleDiff / $totalDiff)) * 100;
    return round($cpuUsage, 2);
}

$cpu = getCpuUsageLinux();

echo json_encode([
    "cpu" => $cpu !== null ? $cpu : "error"
]);

?>
