<?php
header('Content-Type: application/json');
$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!$input) {
  echo json_encode(['success'=>false,'message'=>'Invalid JSON']);
  exit;
}
foreach(['item','price','cash','quantity'] as $f){
  if(empty($input[$f]) && $input[$f]!==0){
    echo json_encode(['success'=>false,'message'=>"Missing field: $f"]);
    exit;
  }
}
$item=$input['item'];
$price=floatval($input['price']);
$cash=floatval($input['cash']);
$qty=intval($input['quantity']);
if($price<=0||$cash<0||$qty<=0){
  echo json_encode(['success'=>false,'message'=>'Invalid numeric values']);
  exit;
}
$total=$price*$qty;
if($cash<$total){
  echo json_encode(['success'=>false,'message'=>'Insufficient funds']);
  exit;
}
$change=$cash-$total;
echo json_encode(['success'=>true,'message'=>"Purchase of $qty x $item successful! Total ₱$total","total"=>$total,'change'=>$change]);
?>

