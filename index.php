<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Notes Sharing Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>

    <!-- Navigation Bar -->
    <header>
    <nav class="navbar">
        <h2 class="logo">Study<span>Share</span></h2>

        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#subjects">Subjects</a></li>
            <li><a href="#notes">Notes</a></li>
            <li><a href="#about">About</a></li>
        </ul>

        <div class="nav-actions">

    <?php if (isset($_SESSION["user_id"])) { ?>

        <span style="color: #2f5d50 !important; font-size: 15px; font-weight: 600;">
    Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
</span>
<a href="upload.php" class="nav-button">Upload Notes</a>
<?php if ($_SESSION["user_role"] == "admin") { ?>

    <a href="admin.php" class="nav-button">
        Admin Dashboard
    </a>

<?php } ?>
        <a href="logout.php" class="nav-button">Logout</a>

    <?php } else { ?>

        <a href="login.php" class="nav-button">Login</a>

        <a href="register.php" class="nav-button">Register</a>

    <?php } ?>

</div>
    </nav>
</header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            

            <h1>Find and Share Your<br>
                <span>Study Notes</span>
            </h1>

        

            <div class="search-box">
                <input type="text" id="searchInput"
                placeholder="Search notes or subjects...">

                <button onclick="searchNotes()">Search</button>
            </div>
        </div>
    </section>

    <!-- Subjects Section -->
    
<!-- Subjects Section -->
<section class="section" id="subjects">
    <h2>Browse Subjects</h2>

    <?php
    require_once "db.php";

    $subjectResult = $conn->query(
        "SELECT * FROM subjects ORDER BY id ASC"
    );
    ?>

    <div class="subject-grid row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-3">

        <?php while ($subject = $subjectResult->fetch_assoc()) { ?>

            <div class="col">
                <div class="subject-card">
                    <h3>
                        <?php echo htmlspecialchars($subject['subject_name']); ?>
                    </h3>
                </div>
            </div>

        <?php } ?>

    </div>
</section>


    <!-- Latest Notes Section -->
    
<!-- Latest Notes Section -->

<!-- Latest Notes Section -->
<!-- Latest Notes Section -->
<section class="section notes-section" id="notes">
    <h2 class="font-bold tracking-tight">Latest Notes</h2>

    <?php
    $notesResult = $conn->query("
        SELECT notes.*, subjects.subject_name
        FROM notes
        INNER JOIN subjects
        ON notes.subject_id = subjects.id
        ORDER BY notes.id DESC
    ");
    ?>

    <div class="notes-grid">

        <?php while ($note = $notesResult->fetch_assoc()) { ?>

            <div class="note-card">
                <div class="pdf-icon">PDF</div>

                <h3>
                    <?php echo htmlspecialchars($note['title']); ?>
                </h3>

                <p>
                    Subject:
                    <?php echo htmlspecialchars($note['subject_name']); ?>
                </p>

                <span>
                    Semester: 6th
                </span>

                <a href="<?php echo htmlspecialchars($note['file_path']); ?>"
                   target="_blank"
                   class="download-btn btn btn-success">
                    View Notes
                </a>
            </div>

        <?php } ?>

    </div>

    <p id="noResults" class="no-results" hidden>
        No matching notes found.
    </p>
</section>



    <!-- About Section -->
    <section class="about" id="about">
        <h2>About StudyShare</h2>
        <p>
            StudyShare is a student focused platform designed
            to organize and share educational notes,
            Our goal is to make learning resources easier to find...
        </p>
    </section>

    <!-- Footer -->
    <footer>
        <p>© StudyShare | Student Notes Sharing Website</p>
    </footer>

    <script src="script.js"></script>
<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
