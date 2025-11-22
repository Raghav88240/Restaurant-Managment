
<?php
header('Content-Type: application/json');
$host='127.0.0.1'; $db='restaurantpro'; $user='root'; $pass=''; $charset='utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try { $pdo = new PDO($dsn,$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); } catch(Exception $e){ echo json_encode(['error'=>'DB connection: '.$e->getMessage()]); exit; }
$action = $_GET['action'] ?? '';
if($action=='fetch_categories'){ $stmt=$pdo->query('SELECT id,name FROM categories ORDER BY name'); echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); exit; }
if($action=='fetch_menu'){ $stmt=$pdo->query('SELECT m.*, c.name as category_name FROM menu_items m LEFT JOIN categories c ON m.category_id=c.id ORDER BY m.name'); echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); exit; }
if($action=='add_item'){ $name=$_POST['name']??''; $price=floatval($_POST['price']??0); $image=$_POST['image']??''; $category=intval($_POST['category']??0); $sql='INSERT INTO menu_items (category_id,name,description,price,image,status) VALUES (?,?,?,?,?,"available")'; $stmt=$pdo->prepare($sql); $stmt->execute([$category,$name,'',$price,$image]); echo json_encode(['success'=>true]); exit; }
if($action=='edit_item'){ $id=intval($_POST['id']??0); $name=$_POST['name']??''; $price=floatval($_POST['price']??0); $image=$_POST['image']??''; $category=intval($_POST['category']??0); $sql='UPDATE menu_items SET category_id=?, name=?, price=?, image=? WHERE id=?'; $stmt=$pdo->prepare($sql); $stmt->execute([$category,$name,$price,$image,$id]); echo json_encode(['success'=>true]); exit; }
if($action=='delete_item'){ $id=intval($_POST['id']??0); $stmt=$pdo->prepare('DELETE FROM menu_items WHERE id=?'); $stmt->execute([$id]); echo json_encode(['success'=>true]); exit; }
if($action=='place_order'){ $items_json=$_POST['items']??'[]'; $table_id=intval($_POST['table_id']??0); $items=json_decode($items_json,true); $total=0; foreach($items as $it) $total+=$it['price']*$it['qty']; $pdo->beginTransaction(); $stmt=$pdo->prepare('INSERT INTO orders (table_id,total_amount) VALUES (?,?)'); $stmt->execute([$table_id,$total]); $order_id=$pdo->lastInsertId(); $stmt=$pdo->prepare('INSERT INTO order_items (order_id,menu_id,quantity,price) VALUES (?,?,?,?)'); foreach($items as $it){ $stmt->execute([$order_id,intval($it['id']),intval($it['qty']),floatval($it['price'])]); } $pdo->commit(); echo json_encode(['success'=>true,'order_id'=>$order_id]); exit; }
if($action=='fetch_orders'){ $stmt=$pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 10'); echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); exit; }
echo json_encode(['error'=>'unknown action']);
?>