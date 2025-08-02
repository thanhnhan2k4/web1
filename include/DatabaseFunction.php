<?php
function totalquestion($pdo){
    $query = $pdo->prepare('SELECT COUNT(*) FROM question');
    $query->execute();
    $row = $query->fetch();
    return $row[0];    
}
function totaluser($pdo){
    $query = $pdo->prepare('SELECT COUNT(*) FROM users');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}
function totalmodule($pdo){
    $query = $pdo->prepare('SELECT COUNT(*) FROM module');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}
function query($qdo,$sql,$parameters=[]){
    $query = $qdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}
function  getquestion($pdo,$id){
    $parameters = [':id'=>$id];
    $query = query($pdo,'SELECT*FROM question WHERE id=:id',$parameters);
    return $query->fetch();
}
function updatequestion($pdo, $questiontext, $id,$moduleid,$filetoUpload) {
    $query = 'UPDATE question 
              SET questiontext = :questiontext, 
                  moduleid = :moduleid, 
                  `image` = :filetoUpload 
              WHERE id = :id'; // dấu : là placeholder có nghĩa là giá trị sẽ được thay thế sau này
    $parameters = [
        ':questiontext' => $questiontext,
        ':id' => $id,
        ':moduleid' =>$moduleid,
        ':filetoUpload' => $filetoUpload

    ]; //parameters là mảng chứa các giá trị sẽ thay thế cho các placeholder trong câu lệnh SQL
    query($pdo, $query, $parameters);
}
function  getuser($pdo,$id){
    $parameters = [':id'=>$id];
    $query = query($pdo,'SELECT*FROM users WHERE id=:id',$parameters);
    return $query->fetch();
}
function updateuser($pdo,$nametext, $emailtext, $id) {
    $query = 'UPDATE users SET name = :name, email = :email WHERE id = :id'; 
    $parameters = [
        ':name' => $nametext,
        ':email' => $emailtext,
        ':id' => $id

    ]; 
    query($pdo, $query, $parameters);
}
function deleteuser($pdo,$id){
    $parameters = [':id'=>$id];
    query($pdo,'DELETE FROM users WHERE id=:id',$parameters);
}
function updatemodule($pdo, $nametext, $id) {
    $query = 'UPDATE module SET name = :nametext WHERE id = :id'; 
    $parameters = [
        ':nametext' => $nametext,
        ':id' => $id

    ]; 
    query($pdo, $query, $parameters);
}
function  getmodule($pdo,$id){
    $parameters = [':id'=>$id];
    $query = query($pdo,'SELECT*FROM module WHERE id=:id',$parameters);
    return $query->fetch();
}
function deletemodule($pdo,$id){
    $parameters = [':id'=>$id];
    query($pdo,'DELETE FROM module WHERE id=:id',$parameters);
}
function deletequestion($pdo,$id){
    $parameters = [':id'=>$id];
    query($pdo,'DELETE FROM question WHERE id=:id',$parameters);
}
function insertquestion($pdo, $questiontext, $userid, $moduleid, $authorname, $filetoUpload) {
    $query = 'INSERT INTO question (questiontext, questiondate, userid, moduleid, authorname, `image`)
            VALUES (:questiontext, CURDATE(), :userid, :moduleid, :authorname, :filetoUpload)';

    // Nếu không chọn user thì để null
    if (empty($userid)) {
        $userid = null;
    }

    $parameters = [
        ':questiontext' => $questiontext,
        ':userid' => $userid,
        ':moduleid' => $moduleid,
        ':authorname' => $authorname,
        ':filetoUpload' => $filetoUpload
    ];
    query($pdo,$query,$parameters);
}
function insertuser($pdo, $name, $email,$password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $query = 'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)';
    $parameters = [':name' => $name, ':email' => $email,':password'=>$hashedPassword];
    query($pdo, $query, $parameters);
}
function insertmodule($pdo, $name) {
    $query = 'INSERT INTO module (name) VALUES (:name)';
    $parameters = [':name' => $name];
    query($pdo, $query, $parameters);
}

##AUTHOR FUNCTIONS##

function alluser($pdo) {
    $users = query($pdo, 'SELECT id, name, email, password FROM users');
    return $users->fetchAll();
}

##CATEGORY FUNCTIONS##

function allmodule($pdo) {
    $modules = query($pdo, 'SELECT * FROM module');
    return $modules->fetchAll();
}
function allquestion($pdo) {
    $questions = query($pdo, 'SELECT question.id, questiontext, questiondate, image, users.name as usname, module.name as modname, email FROM question
    LEFT JOIN users ON userid = users.id
    LEFT JOIN module ON moduleid = module.id');
    return $questions->fetchAll();
}

function allmessage($pdo) {
    $messages = query($pdo, '
        SELECT message.id, messagetext, users.name AS username, users.email
        FROM message
        JOIN users ON message.userid = users.id
    ');
    return $messages->fetchAll();
}


function totalmessage($pdo){
    $query = $pdo->prepare('SELECT COUNT(*) FROM message');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}
function insertmessage($pdo, $userid, $messagetext) {
    $query = 'INSERT INTO message (userid, messagetext) VALUES (:userid, :messagetext)';
    $parameters = [':userid' => $userid, ':messagetext' => $messagetext];
    query($pdo, $query, $parameters);
}


function deletelistcontact($pdo, $id) {
    $sql = 'DELETE FROM message WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
}

function getuserbyemail($pdo, $email) {
    $stmt = query($pdo, 'SELECT * FROM users WHERE email = ?', [$email]);
    return $stmt->fetch(); 
}

function insertregister($pdo, $name,$email,$hashedPassword,$role = 'user') {
    $query = 'INSERT INTO users (name,email,password,role) VALUES (:name,:email,:password,:role)';
    $parameters = [':name' => $name,':email'=> $email,':password' => $hashedPassword,':role'=> $role];
    query($pdo, $query, $parameters);
}
?>