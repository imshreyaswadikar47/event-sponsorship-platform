<?php
require_once __DIR__ . '/config.php';

$message = '';

// Handle Add Event form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event'])) {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $location = trim($_POST['location']);
    $event_date = $_POST['event_date'];
    $audience = (int) $_POST['audience'];

    if ($title && $category && $location && $event_date && $audience > 0) {
        $stmt = $conn->prepare("INSERT INTO events (title, category, location, event_date, expected_audience) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $category, $location, $event_date, $audience);
        $stmt->execute();
        $message = "Event added successfully!";
    }
}

// Handle Add Sponsorship form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_sponsor'])) {
    $event_id = (int) $_POST['event_id'];
    $sponsor_name = trim($_POST['sponsor_name']);
    $amount = (int) $_POST['amount'];

    if ($event_id > 0 && $sponsor_name && $amount > 0) {
        $stmt = $conn->prepare("INSERT INTO sponsorships (event_id, sponsor_name, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $event_id, $sponsor_name, $amount);
        $stmt->execute();
        $message = "Sponsorship proposal submitted!";
    }
}

$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
$sponsors = $conn->query("
    SELECT s.sponsor_name, s.amount, s.status, e.title AS event_title
    FROM sponsorships s
    JOIN events e ON s.event_id = e.id
    ORDER BY s.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #222; }
        header { background: #1e293b; color: #fff; padding: 20px 40px; }
        main { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .msg { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; }
        input, select, button { padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; }
        button { background: #2563eb; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #1d4ed8; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f1f5f9; }
        footer { text-align: center; padding: 20px; color: #64748b; font-size: 14px; }
    </style>
</head>
<body>
    <header>
        <h1><?= htmlspecialchars(APP_NAME) ?></h1>
        <p>Connecting Business Managers, Event Organizers, and Customers</p>
    </header>

    <main>
        <?php if ($message): ?>
            <div class="msg"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>1. Add a New Event</h2>
            <form method="POST">
                <input type="text" name="title" placeholder="Event Title" required>
                <input type="text" name="category" placeholder="Category (e.g. Tech)" required>
                <input type="text" name="location" placeholder="City" required>
                <input type="date" name="event_date" required>
                <input type="number" name="audience" placeholder="Expected Audience" required>
                <button type="submit" name="add_event">Add Event</button>
            </form>
        </div>

        <div class="card">
            <h2>2. Upcoming Events</h2>
            <table>
                <tr>
                    <th>Event</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Audience</th>
                </tr>
                <?php while ($row = $events->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= htmlspecialchars($row['event_date']) ?></td>
                    <td><?= (int) $row['expected_audience'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div class="card">
            <h2>3. Submit a Sponsorship Proposal</h2>
            <form method="POST">
                <select name="event_id" required>
                    <option value="">Select Event</option>
                    <?php
                    $eventsList = $conn->query("SELECT id, title FROM events ORDER BY event_date ASC");
                    while ($ev = $eventsList->fetch_assoc()):
                    ?>
                        <option value="<?= (int) $ev['id'] ?>"><?= htmlspecialchars($ev['title']) ?></option>
                    <?php endwhile; ?>
                </select>
                <input type="text" name="sponsor_name" placeholder="Company / Sponsor Name" required>
                <input type="number" name="amount" placeholder="Amount (INR)" required>
                <button type="submit" name="add_sponsor">Submit Proposal</button>
            </form>
        </div>

        <div class="card">
            <h2>4. Sponsorship Proposals</h2>
            <table>
                <tr>
                    <th>Sponsor</th>
                    <th>Event</th>
                    <th>Amount (INR)</th>
                    <th>Status</th>
                </tr>
                <?php while ($sp = $sponsors->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($sp['sponsor_name']) ?></td>
                    <td><?= htmlspecialchars($sp['event_title']) ?></td>
                    <td>₹<?= number_format((int) $sp['amount']) ?></td>
                    <td><?= htmlspecialchars($sp['status']) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </main>

    <footer>
        © <?= date('Y') ?> <?= htmlspecialchars(APP_NAME) ?> — Built with PHP, MySQL & Docker by Shreyas Wadikar
    </footer>
</body>
</html>
