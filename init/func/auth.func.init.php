<?php
   

   function usernameExists($username){
    global $db;
    $query = $db->prepare('SELECT * from tbl_users WHERE username = ?');
    $query->bind_param('s',$username);
    $query->execute();
    $result = $query->get_result();
    if($result->num_rows){
        return true;
    }
    return false;
}
function registerUser($name, $username, $Passwd){
    global $db;

    if(usernameExists($username)){
        return false;
    }

    $query = $db->prepare("INSERT INTO tbl_users (name, username, passwd) VALUES (?, ?, ?)");
    $query->bind_param("sss", $name, $username, $Passwd);
    $query->execute();

    if ($db->affected_rows > 0){ 
        return true;
    }
    return false;
}
function logUserIn($username,$passwd){
    global $db;
    $query = $db->prepare('SELECT * FROM tbl_users WHERE username = ? AND passwd = ?');
    $query->bind_param('ss', $username , $passwd);
    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows)
        return $result ->fetch_object();
    return false;


}


?>