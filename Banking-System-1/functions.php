<?php

// Make text from the database safe to show on a page.
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Show a message, then optionally open another page.
function show_alert($message, $page = null)
{
    echo '<script>alert(' . json_encode($message) . ');';
    if ($page) {
        echo 'window.location=' . json_encode($page) . ';';
    }
    echo '</script>';
}

// Move money between two users. Returns an error message, or null on success.
function transfer_money($conn, $from, $to, $amount)
{
    if ($amount === false || $amount < 1) {
        return 'Enter a whole amount greater than zero';
    }
    if (!$from || !$to || $from === $to) {
        return 'Choose a different user to receive the money';
    }

    // All steps succeed together, or none of them do.
    mysqli_begin_transaction($conn);
    try {
        // FOR UPDATE stops another transfer changing these balances meanwhile.
        $stmt = mysqli_prepare($conn, 'SELECT id, name, balance FROM users WHERE id IN (?, ?) ORDER BY id FOR UPDATE');
        mysqli_stmt_bind_param($stmt, 'ii', $from, $to);
        mysqli_stmt_execute($stmt);
        $users = array_column(mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC), null, 'id');

        if (!isset($users[$from], $users[$to])) {
            mysqli_rollback($conn);
            return 'User not found';
        }
        if ($amount > $users[$from]['balance']) {
            mysqli_rollback($conn);
            return 'Bad Luck! Insufficient Balance';
        }

        $stmt = mysqli_prepare($conn, 'UPDATE users SET balance = balance + ? WHERE id = ?');
        foreach ([[-$amount, $from], [$amount, $to]] as [$change, $id]) {
            mysqli_stmt_bind_param($stmt, 'ii', $change, $id);
            mysqli_stmt_execute($stmt);
        }

        $stmt = mysqli_prepare($conn, 'INSERT INTO transaction (sender, receiver, balance) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssi', $users[$from]['name'], $users[$to]['name'], $amount);
        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);
        return null;
    } catch (mysqli_sql_exception $error) {
        mysqli_rollback($conn);
        error_log($error->getMessage());
        return 'The transfer failed. No money was moved.';
    }
}
