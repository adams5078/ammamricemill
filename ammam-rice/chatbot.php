<?php
// chatbot.php

header('Content-Type: text/plain');

$message = strtolower(trim($_POST['message'] ?? ''));

// Basic keyword-based responses
if(!$message){
    echo "Hi! How can I assist you today?";
    exit;
}

if(strpos($message,'price') !== false || strpos($message,'cost') !== false){
    echo "Our rice prices depend on quantity. Please contact our sales team for detailed pricing.";
}
elseif(strpos($message,'location') !== false || strpos($message,'address') !== false){
    echo "We are located in Kano State, Nigeria. You can see the exact location on our Contact page map.";
}
elseif(strpos($message,'products') !== false || strpos($message,'rice') !== false){
    echo "We offer premium quality rice varieties. Visit our Products page to explore them.";
}
elseif(strpos($message,'whatsapp') !== false){
    echo "You can chat with us directly on WhatsApp here: https://wa.me/2349031740606";
}
elseif(strpos($message,'hello') !== false || strpos($message,'hi') !== false){
    echo "Hello 👋 Welcome to Ammam Rice! How can I help you today?";
}
elseif(strpos($message,'shipping') !== false || strpos($message,'delivery') !== false){
    echo "We offer nationwide shipping across Nigeria. For large orders, contact our sales team for logistics.";
}
else{
    echo "Thanks for your message! Our team will respond shortly. You can also reach us via WhatsApp or email.";
}