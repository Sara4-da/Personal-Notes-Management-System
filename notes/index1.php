<?php

require_once __DIR__ . "/config/datab.php";

// Get note data for editing
$editNote = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $sql = "SELECT id, title, content,category
            FROM note
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $editNote = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all notes from the database
$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';

if ($search !== '' && $category !== '') {

    $sql = "SELECT id, title, content, category
            FROM note
            WHERE title LIKE :search
            AND category = :category
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':search' => '%' . $search . '%',
        ':category' => $category
    ]);

} elseif ($search !== '') {

    $sql = "SELECT id, title, content, category
            FROM note
            WHERE title LIKE :search
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':search' => '%' . $search . '%'
    ]);

} elseif ($category !== '') {

    $sql = "SELECT id, title, content, category
            FROM note
            WHERE category = :category
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':category' => $category
    ]);

} else {

    $sql = "SELECT id, title, content, category,crear
            FROM note
            ORDER BY id DESC";

    $stmt = $pdo->query($sql);
}

$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Notes</title>

    <link rel="stylesheet" href="assets/css.css?v=18">

</head>

<body>

<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-header">

            <h2 class="sidebar-title">My Notes</h2>

            <nav class="sidebar-nav">
                <a href="index1.php">Dashboard</a>
                <a href="add.php"> Add A New Note</a>

    <h3 class="sidebar-heading">Categories</h3>

    <a href="index1.php?category=University">University</a>

    <a href="index1.php?category=Personal">Personal</a>

    <a href="index1.php?category=Work">Work</a>

    <a href="index1.php?category=Exams">Exams</a>

            </nav>

        </div>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <!-- Your Notes Header -->
        <div class="container">

            <h1>Your Notes</h1>

            <h5>Write your thoughts</h5>

            <a href="add.php" class="add-button">
                + Add Note
            </a>

        </div>


        <!-- Edit Note Form -->
        <?php if ($editNote): ?>

            <div class="edit-container">

                <h2>Edit Note</h2>

                <form action="update.php" method="POST" class="edit-form">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= htmlspecialchars($editNote['id'], ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <label>Title</label>

                    <input
                        type="text"
                        name="title"
                        value="<?= htmlspecialchars($editNote['title'], ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >

                    <label>Content</label>

                    <textarea name="content" required><?= htmlspecialchars($editNote['content'], ENT_QUOTES, 'UTF-8') ?></textarea>

                    <button type="submit" class="save-button">
                        Save Changes
                    </button>

                </form>

                <a href="index1.php" class="back-button">
                    Cancel
                </a>

            </div>

        <?php endif; ?>


        <!-- Search -->
        <div class="search-card">

            <form action="index1.php" method="GET" class="search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Search notes..."
                    value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit">
                    Search
                </button>

            </form>

        </div>


        <!-- Notes Cards -->
        <div class="notes-grid">

            <?php if (count($notes) > 0): ?>

                <?php foreach ($notes as $note): ?>

                    <div class="note-card">

                       <h3>
    <?= htmlspecialchars($note['title'], ENT_QUOTES, 'UTF-8') ?>
</h3>

<span class="category-badge">
  <?= htmlspecialchars($note['category'] ?? 'Personal', ENT_QUOTES, 'UTF-8') ?>
</span>

<p>
    <?= nl2br(htmlspecialchars($note['content'], ENT_QUOTES, 'UTF-8')) ?>
</p>

                        <!-- Edit and Delete Buttons -->
                        <div class="note-actions">

                            <a
                                href="index1.php?edit=<?= urlencode($note['id']) ?>"
                                class="edit-button"
                            >
                                ✎ Edit
                            </a>

                            <form action="delete.php" method="POST">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= htmlspecialchars($note['id'], ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <button type="submit" class="delete-button">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="empty-state">

                    <?php if ($search !== ''): ?>

                        No notes found for
                        "<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>".

                    <?php else: ?>

                        No notes yet. Click Add Note to create your first note.

                    <?php endif; ?>

                </p>

            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html>

