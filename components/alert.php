<?php
function showAlert($messages, $type){
    foreach ($messages as $msg){
        // Dùng json_encode để escape các ký tự đặc biệt
        echo '<script>swal('.json_encode($msg).', "", "'.$type.'");</script>';
    }
}

if(isset($success_msg)){
    showAlert($success_msg, "success");
}

if(isset($warning_msg)){
    showAlert($warning_msg, "warning");
}

if(isset($info_msg)){
    showAlert($info_msg, "info");
}

if(isset($error_msg)){
    showAlert($error_msg, "error");
}
?>
