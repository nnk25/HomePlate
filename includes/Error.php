<?php 

class AppError {
    public static function log($error) {
        $logFile = __DIR__ .'/homeplate.logs';
        
        // Create logs directory if it doesn't exist
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        // Format the error message with timestamp
        $timestamp = date('Y-m-d H:i:s');
        $message = "[{$timestamp}] {$error}" . PHP_EOL;
        
        // Write to log file
        $file = fopen($logFile, 'a');
        if ($file) {
            fwrite($file, $message);
            fclose($file);
        } else {
            error_log("Failed to open log file: {$logFile}");
        }
    }
}
?>