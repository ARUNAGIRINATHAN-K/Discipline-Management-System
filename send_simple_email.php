<?php
/**
 * send_simple_email.php
 * Compact single-function email sender with native SMTP (STARTTLS/SSL)
 * Falls back to PHP mail() when SMTP fails.
 */

function send_simple_email($to, $subject, $body, $opts = []){
    $from_email = $opts['from_email'] ?? '927623bit120@mkce.ac.in';
    $from_name  = $opts['from_name']  ?? 'KR CONNECT - MKCE';
    $isHtml     = array_key_exists('isHtml',$opts) ? (bool)$opts['isHtml'] : true;

    $smtp_host   = $opts['smtp_host'] ?? 'smtp.gmail.com';
    $smtp_port   = $opts['smtp_port'] ?? 587;
    $smtp_user   = $opts['smtp_username'] ?? $opts['username'] ?? 'manojsrinivasan333@gmail.com';
    $smtp_pass   = $opts['smtp_password'] ?? $opts['password'] ?? 'jhomtplzgavsbfls';
    $smtp_secure = $opts['smtp_secure'] ?? ($opts['secure'] ?? 'tls');

    // Native SMTP (no external libs)
    $transport = ($smtp_secure === 'ssl' || (int)$smtp_port === 465) ? 'ssl://' : 'tcp://';
    $remote = $transport . $smtp_host . ':' . $smtp_port;
    $ctx = stream_context_create(['ssl'=>['verify_peer'=>false,'verify_peer_name'=>false]]);
    $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);

    if ($fp) {
        stream_set_timeout($fp, 15);
        $read = function() use($fp){ return rtrim(fgets($fp, 515), "\r\n"); };
        $write = function($s) use($fp){ fwrite($fp, $s . "\r\n"); };

        $read(); $write('EHLO localhost'); while (substr($line = $read(), 3, 1) === '-') {}
        if ($smtp_secure === 'tls') {
            $write('STARTTLS'); if (strpos($read(), '220') === 0) { @stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT); $write('EHLO localhost'); while (substr($line = $read(), 3, 1) === '-') {} }
        }

        if ($smtp_user) {
            $write('AUTH LOGIN'); $r = $read();
            if (strpos($r, '334') === 0) { $write(base64_encode($smtp_user)); $read(); $write(base64_encode($smtp_pass)); $auth = $read(); if (strpos($auth, '235') !== 0) error_log('[send_simple_email] SMTP auth failed: ' . $auth); }
        }

        $write('MAIL FROM: <' . $from_email . '>'); $read();
        $write('RCPT TO: <' . $to . '>'); $read();
        $write('DATA'); $d = $read();
        if (strpos($d, '354') === 0) {
            $hdr = "From: {$from_name} <{$from_email}>\r\nTo: {$to}\r\nSubject: {$subject}\r\n";
            $hdr .= $isHtml ? "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n" : "Content-Type: text/plain; charset=UTF-8\r\n";
            $hdr .= "\r\n";
            $write($hdr . $body . "\r\n."); $resp = $read();
            if (strpos($resp, '250') === 0) { $write('QUIT'); fclose($fp); return true; }
            error_log('[send_simple_email] SMTP DATA failed: ' . $resp);
        } else {
            error_log('[send_simple_email] SMTP DATA refused: ' . $d);
        }
        $write('QUIT'); fclose($fp);
    } else {
        error_log('[send_simple_email] socket connect failed: ' . $errstr);
    }

    // Fallback to PHP mail()
    $headers = "From: {$from_name} <{$from_email}>\r\n";
    $headers .= $isHtml ? "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n" : "Content-Type: text/plain; charset=UTF-8\r\n";
    $ok = @mail($to, $subject, $body, $headers);
    if (!$ok) error_log("[send_simple_email] mail() failed for: {$to}");
    return $ok;
}
