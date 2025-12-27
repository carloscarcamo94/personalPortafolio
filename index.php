<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Andrea Turcios - Portfolio</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #1F2937;
            color: white;
        }
        nav {
            background-color: #111827;
            padding: 1rem;
        }
        nav ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
        }
        nav ul li a:hover {
            color: #EC4899;
        }
        .logo {
            color: #EC4899;
            font-weight: bold;
            font-size: 1.5rem;
        }
        main {
            text-align: center;
            padding: 2rem;
        }
        .profile-img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            border: 4px solid #F9A8D4;
        }
        h1 {
            margin-top: 1rem;
        }
        .job-title {
            color: #9CA3AF;
        }
        .social-links {
            margin-top: 1rem;
        }
        .social-links a {
            display: inline-block;
            margin: 0 0.5rem;
            background-color: white;
            border-radius: 50%;
            padding: 0.5rem;
        }
        .background-code {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.1;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li class="logo">&lt;.aT&gt;</li>
            <?php
            $navItems = ['INICIO', 'SOBRE MI', 'SKILLS', 'CURRICULUM', 'CERTIFICADOS', 'CONTACTO'];
            foreach ($navItems as $item) {
                echo "<li><a href='#'>$item</a></li>";
            }
            ?>
        </ul>
    </nav>

    <main>
        <img src="https://placeholder.com/200x200" alt="Profile" class="profile-img">
        <h1>Andrea Turcios</h1>
        <p class="job-title">Programadora / Tec. Arquitectura</p>
        <div class="social-links">
            <a href="#"><img src="https://placeholder.com/24x24" alt="GitHub"></a>
            <a href="#"><img src="https://placeholder.com/24x24" alt="LinkedIn"></a>
            <a href="#"><img src="https://placeholder.com/24x24" alt="Other"></a>
        </div>
    </main>

    <div class="background-code">
        <pre>
function() {
    var form = n!
    if (document.
        // More code...
    )
}
        </pre>
    </div>
</body>
</html>