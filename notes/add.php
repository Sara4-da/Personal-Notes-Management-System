
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create a New Note</title>

    <link rel="stylesheet" href="assets/css.css?v=10">
</head>

<body>

    <div class="layout">

        <aside class="sidebar">

            <div class="sidebar-header">

                <h2 class="sidebar-title">My Notes</h2>

                <nav class="sidebar-nav">
                    <a href="index1.php">Dashboard</a>
                </nav>

            </div>

        </aside>

        <main class="main-content">

            <a href="index1.php" class="back-link">
                ← Back to Dashboard
            </a>

            <div class="container">

                <h1>Create a New Note</h1>

                <form action="saveNote.php" method="POST">

                    <label>Note Title</label>
                    <input type="text" name="title" required>
                   
                    <label>Category</label>

<select name="category" required>

    <option value="">Select a category</option>

    <option value="University">University</option>

    <option value="Personal">Personal</option>

    <option value="Work">Work</option>

    <option value="Exams">Exams</option>

</select>
                    <label>Note Content</label>
                    <textarea name="content" required></textarea>

                    <div class="form-buttons">
                        <button type="submit">Save Note</button>
                    </div>

                </form>

            </div>

        </main>

    </div>

</body>
</html>
