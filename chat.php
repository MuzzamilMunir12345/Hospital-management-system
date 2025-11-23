<?php
header('Content-Type: application/json');

// Error show karne ke liye
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['msg'])) {
    $userMsg = strtolower(trim($_POST['msg']));
    $reply = "Samajh nahi aya, dobara likho 🙂";

    if (strpos($userMsg, 'hello') !== false || strpos($userMsg, 'hi') !== false) {
        $reply = "Hello! Mai HMS ka Chatbot hoon 🤖. Apki madad kaisay karun?";
    } 
    elseif (strpos($userMsg, 'appointment') !== false) {
        $reply = "Appointment book karne ke liye apna naam aur doctor ka naam batao.";
    }
    elseif (strpos($userMsg, 'thanks') !== false) {
        $reply = "Apka shukriya! 🌸";
    }

    echo json_encode(["reply" => $reply]);
    exit;
}
?>
