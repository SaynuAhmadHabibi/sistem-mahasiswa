<?php
// Error handling configuration
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't show errors to users
ini_set('log_errors', 1);
ini_set('error_log', 'logs/error_log.txt');

// Create logs directory if not exists
if (!file_exists('logs')) {
    mkdir('logs', 0755, true);
}

/**
 * Custom error handler function
 */
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $error_types = [
        E_ERROR => 'Fatal Error',
        E_WARNING => 'Warning',
        E_PARSE => 'Parse Error',
        E_NOTICE => 'Notice',
        E_CORE_ERROR => 'Core Error',
        E_CORE_WARNING => 'Core Warning',
        E_COMPILE_ERROR => 'Compile Error',
        E_COMPILE_WARNING => 'Compile Warning',
        E_USER_ERROR => 'User Error',
        E_USER_WARNING => 'User Warning',
        E_USER_NOTICE => 'User Notice',
        E_STRICT => 'Strict Notice',
        E_RECOVERABLE_ERROR => 'Recoverable Error',
        E_DEPRECATED => 'Deprecated',
        E_USER_DEPRECATED => 'User Deprecated'
    ];
    
    $error_type = isset($error_types[$errno]) ? $error_types[$errno] : 'Unknown Error';
    
    $error_message = sprintf(
        "[%s] %s: %s in %s on line %d",
        date('Y-m-d H:i:s'),
        $error_type,
        $errstr,
        $errfile,
        $errline
    );
    
    // Log error
    error_log($error_message . PHP_EOL, 3, 'logs/error_log.txt');
    
    // Send email to admin for critical errors (optional)
    if (in_array($errno, [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR])) {
        // mail('admin@example.com', 'Critical Error - Sistem Mahasiswa', $error_message);
    }
    
    // Display user-friendly error page for non-AJAX requests
    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || 
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
        
        http_response_code(500);
        
        // Don't show detailed errors in production
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>Error - Development Mode</title>
                <style>
                    body { font-family: Arial; padding: 20px; background: #ffebee; }
                    .error-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                    .error-type { color: #c33; font-size: 24px; margin-bottom: 20px; }
                    .error-details { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; }
                    pre { background: #333; color: white; padding: 15px; border-radius: 5px; overflow-x: auto; }
                </style>
            </head>
            <body>
                <div class="error-container">
                    <div class="error-type">' . $error_type . '</div>
                    <p>' . htmlspecialchars($errstr) . '</p>
                    <div class="error-details">
                        <p><strong>File:</strong> ' . $errfile . '</p>
                        <p><strong>Line:</strong> ' . $errline . '</p>
                        <p><strong>Time:</strong> ' . date('Y-m-d H:i:s') . '</p>
                    </div>
                    <a href="dashboard.php">Kembali ke Dashboard</a> | 
                    <a href="javascript:history.back()">Kembali</a>
                </div>
            </body>
            </html>';
        } else {
            // Production error page
            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>Terjadi Kesalahan</title>
                <style>
                    body { font-family: Arial; padding: 20px; background: #f5f7fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
                    .error-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
                    .error-icon { font-size: 60px; color: #F44336; margin-bottom: 20px; }
                    .error-title { color: #333; margin-bottom: 20px; }
                    .error-message { color: #666; margin-bottom: 30px; }
                    .btn { display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; margin: 0 10px; }
                    .btn:hover { background: #5a67d8; }
                </style>
            </head>
            <body>
                <div class="error-box">
                    <div class="error-icon">⚠️</div>
                    <h1 class="error-title">Terjadi Kesalahan</h1>
                    <p class="error-message">
                        Maaf, terjadi kesalahan dalam sistem. 
                        Tim kami telah diberitahu dan sedang memperbaiki masalah ini.
                    </p>
                    <div>
                        <a href="dashboard.php" class="btn">Dashboard</a>
                        <a href="javascript:history.back()" class="btn">Kembali</a>
                    </div>
                    <p style="margin-top: 30px; color: #999; font-size: 0.9rem;">
                        Error Reference: ' . date('YmdHis') . '-' . uniqid() . '
                    </p>
                </div>
            </body>
            </html>';
        }
    }
    
    return true;
}

/**
 * Custom exception handler
 */
function customExceptionHandler($exception) {
    customErrorHandler(
        E_USER_ERROR,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    );
}

/**
 * Shutdown function for fatal errors
 */
function shutdownHandler() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        customErrorHandler($error['type'], $error['message'], $error['file'], $error['line']);
    }
}

// Set error handlers
set_error_handler('customErrorHandler');
set_exception_handler('customExceptionHandler');
register_shutdown_function('shutdownHandler');

/**
 * Function to handle 404 errors
 */
function show404() {
    http_response_code(404);
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Halaman Tidak Ditemukan</title>
        <style>
            body { font-family: Arial; padding: 20px; background: #f5f7fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
            .error-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
            .error-icon { font-size: 60px; color: #FF9800; margin-bottom: 20px; }
            .error-title { color: #333; margin-bottom: 20px; }
            .error-message { color: #666; margin-bottom: 30px; }
            .btn { display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; margin: 0 10px; }
            .btn:hover { background: #5a67d8; }
        </style>
    </head>
    <body>
        <div class="error-box">
            <div class="error-icon">🔍</div>
            <h1 class="error-title">404 - Halaman Tidak Ditemukan</h1>
            <p class="error-message">
                Halaman yang Anda cari tidak dapat ditemukan. 
                Mungkin telah dipindahkan atau dihapus.
            </p>
            <div>
                <a href="dashboard.php" class="btn">Dashboard</a>
                <a href="mahasiswa.php" class="btn">Data Mahasiswa</a>
            </div>
        </div>
    </body>
    </html>';
    exit();
}

/**
 * Function to handle 403 errors
 */
function show403() {
    http_response_code(403);
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Akses Ditolak</title>
        <style>
            body { font-family: Arial; padding: 20px; background: #f5f7fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
            .error-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
            .error-icon { font-size: 60px; color: #F44336; margin-bottom: 20px; }
            .error-title { color: #333; margin-bottom: 20px; }
            .error-message { color: #666; margin-bottom: 30px; }
            .btn { display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; margin: 0 10px; }
            .btn:hover { background: #5a67d8; }
        </style>
    </head>
    <body>
        <div class="error-box">
            <div class="error-icon">🚫</div>
            <h1 class="error-title">403 - Akses Ditolak</h1>
            <p class="error-message">
                Anda tidak memiliki izin untuk mengakses halaman ini.
                Silakan login dengan akun yang memiliki hak akses.
            </p>
            <div>
                <a href="login.php" class="btn">Login</a>
                <a href="dashboard.php" class="btn">Dashboard</a>
            </div>
        </div>
    </body>
    </html>';
    exit();
}
?>