<?php
// Helper untuk simulasi email di localhost

function sendBookVerseEmail($to, $subject, $message) {
    // XAMPP gak punya mail server, jadi notifnya kita tulis ke file log aja biar gak error.
    // Kalau udah deploy ke hosting beneran, ganti isi fungsi ini pake mail() asli.
    
    $log_file = __DIR__ . '/../uploads/email_log.txt';
    
    $log_text = "====================================================\n";
    $log_text .= "TIMESTAMP : " . date('Y-m-d H:i:s') . "\n";
    $log_text .= "KEPADA    : " . $to . "\n";
    $log_text .= "SUBJEK    : " . $subject . "\n";
    $log_text .= "PESAN     : \n" . $message . "\n\n";
    
    // Tulis ke file (Mode append biar log lama gak ketimpa)
    file_put_contents($log_file, $log_text, FILE_APPEND);
    
    return true;
}
?>