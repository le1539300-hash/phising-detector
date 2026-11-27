<?php
header('Content-Type: application/json');
$text = $_POST['text'] ?? '';
if (empty($text)) { echo json_encode(['error'=>'empty']); exit; }

$ch = curl_init('http://127.0.0.1:5000/predict');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, ['text' => $text]);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
if ($data) {
    // نرجعو بنفس الشكل القديم باش index.php يفهمو
    echo json_encode(['result' => $data['pred'] . '|' . $data['prob']]);
} else {
    echo json_encode(['error'=>'flask error', 'raw'=>$response]);
}
?>

