<?php

require_once("db.php");

class user extends db
{
    function checkuser($userid, $username)
    {
        $sql = "CALL sp_checkusername('{$userid}','{$username}')";
        return $sql->getData()->rowCount();
    }

    function saveuser($userid, $username, $firstname, $lastname, $userpassword, $salt, $mobile, $email, $systemadmin)
    {
        // Check if the user exists
        if ($this->checkuser($userid, $username)) {
            return ["status" => "exists", "message" => "user exists"];
        } else {
            $sql = "CALL sp_saveuser('{$userid}', '{$username}', '{$firstname}', '{$lastname}', '{$userpassword}', '{$salt}', '{$mobile}', '{$email}', {$systemadmin}, {$addedby})";
            $this->getData($sql);
            return ["status" => "success", "message" => "user was saved successfully"];
        }
    }

    function getusers()
    {
        $sql = "CALL sp_getallusers()";
        return $this->getJSON($sql);
    }

    function getuserdetails($userid)
    {
        $sql = "CALL sp_getuserdetails({$userid})";
        return $this->getJSON($sql);
    }
}

?>