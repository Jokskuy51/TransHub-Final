<?php
$tanggal = $_GET['tanggal'] ?? null;
$moda    = $_GET['moda'] ?? null;

if (!$tanggal || !$moda) {
  echo json_encode(["error" => "Parameter kurang"]);
  exit;
}

$cmd = "python predict.py $tanggal \"$moda\" 2>&1";
$output = shell_exec($cmd);

header("Content-Type: application/json");
echo $output;
