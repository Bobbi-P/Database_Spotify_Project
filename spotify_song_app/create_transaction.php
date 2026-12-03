<?php
require_once __DIR__ . '/db.php';

$selectedEmail = trim($_POST['user_email'] ?? '');
$method = trim($_POST['method'] ?? '');
$message = '';
$messageType = '';
$users = [];
$allowedMethods = ['Credit/Debit Card (Demo)', 'PayPal (Demo)', 'Gift Card (Demo)'];

try {
    $pdo = getDatabaseConnection();
    $users = $pdo->query('SELECT Email, Username FROM `User` ORDER BY Username')->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!filter_var($selectedEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Choose a valid account email.');
        }
        if (!in_array($method, $allowedMethods, true)) {
            throw new InvalidArgumentException('Choose one of the demo payment methods.');
        }

        // This is a classroom transaction record only. No card or bank details are collected.
        $pdo->beginTransaction();
        $transaction = $pdo->prepare(
            'INSERT INTO `Transaction` (Amount, Method, Status, TxnDate)
             VALUES (:amount, :method, :status, CURRENT_TIMESTAMP)'
        );
        $transaction->execute([
            'amount' => '9.99',
            'method' => $method,
            'status' => 'Completed',
        ]);
        $transactionId = (int) $pdo->lastInsertId();

        $link = $pdo->prepare(
            'INSERT INTO UserTransaction (TxnID, UserEmail) VALUES (:txn_id, :email)'
        );
        $link->execute(['txn_id' => $transactionId, 'email' => $selectedEmail]);
        $pdo->commit();

        $message = "Demo transaction #{$transactionId} recorded for $9.99 using {$method}.";
        $messageType = 'success';
        $selectedEmail = '';
        $method = '';
    }
} catch (InvalidArgumentException $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $message = $exception->getMessage();
    $messageType = 'error';
} catch (PDOException $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $message = 'The demo transaction could not be saved. Make sure the account exists and the Transaction tables are set up.';
    $messageType = 'error';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Demo Membership Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="music-app subpage">
<?php require __DIR__ . "/navigation.php"; ?>
<main class="container narrow">
    <a class="back-link" href="index.php">← Song Library</a>
    <h1>Demo transaction</h1>
    <p class="intro">Record a sample $9.99 membership transaction. Choose a payment method; this class demo does not process real payments or collect card details.</p>
    <?php if ($message !== ''): ?><p class="status <?= h($messageType) ?>"><?= h($message) ?></p><?php endif; ?>

    <?php if (count($users) === 0): ?>
        <p class="status error">There are no user accounts in the User table yet. Add a demo account before recording a transaction.</p>
    <?php else: ?>
    <form class="form" method="post" action="create_transaction.php">
        <label for="user_email">Account</label>
        <select id="user_email" name="user_email" required>
            <option value="">Choose an account</option>
            <?php foreach ($users as $user): ?>
                <option value="<?= h($user['Email']) ?>" <?= $selectedEmail === $user['Email'] ? 'selected' : '' ?>><?= h($user['Username']) ?> — <?= h($user['Email']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="amount_display">Demo amount</label>
        <input id="amount_display" type="text" value="$9.99" readonly>

        <label for="method">Payment method</label>
        <select id="method" name="method" required>
            <option value="">Choose a demo method</option>
            <?php foreach ($allowedMethods as $option): ?>
                <option value="<?= h($option) ?>" <?= $method === $option ? 'selected' : '' ?>><?= h($option) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Record demo transaction</button>
    </form>
    <?php endif; ?>
</main></div><footer class="player"><div class="player-track"><span class="mini-cover heart">♫</span><div><strong>Music library</strong><small>Class demo · no audio streaming</small></div></div><a class="play-control" href="record_song_view.php" aria-label="Record a play">▶</a><a class="player-right" href="view_playlist_songs.php">View playlists</a></footer>
</body>
</html>
