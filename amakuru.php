<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elayono</title>
    <link rel="icon" href="images/sdalogo.png" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="header.css" rel="stylesheet">
    <link href="footer.css" rel="stylesheet">
    <link href="amakuru.css" rel="stylesheet">
    <style>
        :root {
            --color-primary: #38306f;
            --color-secondary: #003366;
            --color-accent: #36454F;
            --color-background: #FFFFFF;
            --color-highlight: #FF4500;
        }
        .section {
            padding: 4rem 0;
            background-color: var(--color-background);
        }

        .section-title {
            color: var(--color-primary);
            margin-bottom: 2rem;
            font-weight:bold;
            font-size:3rem;
        }

        .event-card {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .event-card img {
            height: 200px;
            object-fit: cover;
            object-position: center;
        }

        .event-card .card-title {
            color: var(--color-secondary);
        }

        .event-card .card-text {
            color: var(--color-accent);
        }

        .upcoming-events {
            list-style-type: none;
            padding: 0;
        }

        .upcoming-event {
            display: flex;
            margin-bottom: 1.5rem;
            align-items: center;
        }

        .event-date {
            background-color: var(--color-primary);
            color: var(--color-background);
            text-align: center;
            padding: 0.5rem;
            border-radius: 5px;
            margin-right: 1rem;
            min-width: 60px;
        }

        .event-month {
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .event-day {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .event-info {
            flex-grow: 1;
        }

        .event-name {
            font-weight: bold;
            color: var(--color-secondary);
        }

        .event-time {
            color: var(--color-accent);
            font-size: 0.9rem;
        }
        .login-button{
            padding: 10px;
            background-color: #007BFF;
            font-size: 14px;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer; 
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <div class="main-wrapper">
            <?php
            include('header.php');
            ?>

            <main class="container-fluid mt-3">
                <section class="section" id="events">
                    <h2 class="section-title text-center mb-5">Amakuru</h2>
                    <main id="amakuru-container">
                        <!-- JavaScript izuzuza hano amakuru -->
                    </main>
                </section>
            </main>
            <?php
            include('footer.php');
            ?>
        </div>
        <?php
        include('aside.php');
        ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
<script src="amakuru.js"></script>
</html>