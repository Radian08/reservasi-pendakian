<?php

function base_url($path = ''){
    return 'http://localhost/reservasi-pendakian/' . ltrim($path, '/');
}

function set_notif($type, $message){
    $_SESSION['flashdata'] = [
        "type" => $type,
        "message" => $message
    ];
}

function get_notif(){
    if(isset($_SESSION['flashdata'])){
        $flashdata = $_SESSION['flashdata'];
        unset($_SESSION['flashdata']);
        return $flashdata;
    }
    return null;
}