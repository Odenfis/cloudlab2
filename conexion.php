<?php

    function conexion(){

    $host = "host=dpg-d723d44g9agc73afd4q0-a.oregon-postgres.render.com";
    $port = "port=5432";
    $dbname = "dbname=test_sqo9";
    $user = "user=test_sqo9_user";
    $password = "password=aU9MXtMaCzz4LGBwy5Md5TyhkiRQbbsG";

    $db = pg_connect("$host $port $dbname $user $password");

    return $db;
}
?>