<?php

// ---ПОДКЛЮЧЕНИЕ К БД--
$host = '127.0.0.1';
$db = 'kino';
$user = 'root';
$pass = '';
$charset = 'utf8'; 

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$opt = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opt);
} catch (\PDOException $e) {
    die("Ошибка подключения к БД");
}
// --- КОНЕЦ ПОДКЛЮЧЕНИЯ ---


// --- POST. ВНЕСЕНИЕ ДАННЫХ ИЗ ФОРМЫ В ТАБЛИЦУ ---
if($_POST !== null){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $passworld = $_POST['password'];
    $povpass = $_POST['povpass'];

    print_r($_POST);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, phone, password, povpass) VALUES(?, ?, ?, ?, ?)");
    $stmt->bindParam(1, $username);
    $stmt->bindParam(2, $email);
    $stmt->bindParam(3, $phone);
    $stmt->bindParam(4, $passworld);
    $stmt->bindParam(5, $povpass);

    $stmt->execute();
} 


// --- GET. ВЫВОД КАТАЛОГА ---
if($_GET !== null){

    $id = intval($_GET['id']);
    
    $stmt = $pdo->prepare("SELECT users FROM catalog WHERE id=?");
    $stmt->bindParam(1, $id);
    $stmt->execute();

    $results = $stmt->fetchAll();
    print_r($results);

}else{
     return false;
}