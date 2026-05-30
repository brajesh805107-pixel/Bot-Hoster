<?php
// This file can be used as a template for your bot files
// Users will upload their own bot files with their logic

// Example bot structure:
/*
<?php
// Get update from Telegram
$update = json_decode(file_get_contents('php://input'), true);

if (isset($update['message'])) {
    $chat_id = $update['message']['chat']['id'];
    $text = $update['message']['text'];
    
    // Handle commands
    if ($text === '/start') {
        sendMessage($chat_id, 'Hello! I am a bot hosted on <?php echo SITE_NAME; ?>!');
    }
}

function sendMessage($chat_id, $text) {
    global $bot_token;
    
    $data = [
        'chat_id' => $chat_id,
        'text' => $text
    ];
    
    file_get_contents("https://api.telegram.org/bot$bot_token/sendMessage?" . http_build_query($data));
}
*/
?>