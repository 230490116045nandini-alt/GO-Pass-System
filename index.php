<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Online Bus Pass System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Online Bus Pass System</h1>
        <p>Your digital gateway to easy commuting</p>
    </header>

    <div class="container">
        <div class="hero-section">
            <img src="https://aleksandrow-lodzki.pl/wp-content/uploads/2023/12/www_grafika-1152x380_komunikacja.jpg no-repeat center center/cover;" alt="Modern Bus" class="main-bus-img">
        </div>

        <div class="selection-container">
            <div class="card admin-card">
                <div class="icon">🔑</div>
                <h2>Administrator</h2>
                <p>Verify documents, manage routes, and issue bus passes.</p>
                <button onclick="portalRedirect('admin')" class="btn">Admin Login</button>
            </div>

            <div class="card student-card">
                <div class="icon">🎓</div>
                <h2>Student</h2>
                <p>Apply for a new pass, renew, or track your application status.</p>
                <button onclick="portalRedirect('student')" class="btn">Student Login</button>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Online Bus Pass System | Secure & Reliable</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>