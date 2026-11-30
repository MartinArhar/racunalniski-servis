
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moj Spletni Servis</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #333;
        }

        header {
            background: #222;
            color: white;
            padding: 25px;
            text-align: center;
        }

        nav {
            background: #444;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 15px;
        }

        .hero {
            text-align: center;
            padding: 70px 20px;
            background: #007bff;
            color: white;
        }

        .hero h1 {
            font-size: 35px;
        }

        .gumb {
            background: white;
            color: #007bff;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
        }

        section {
            padding: 40px 20px;
            text-align: center;
        }

        .storitev {
            background: white;
            padding: 20px;
            margin: 15px auto;
            max-width: 400px;
            border-radius: 10px;
        }

        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<header>
    <h1>Moj Spletni Servis</h1>
    <p>Hitro, kakovostno in zanesljivo!</p>
</header>

<nav>
    <a href="#domov">Domov</a>
    <a href="#storitve">Storitve</a>
    <a href="#kontakt">Kontakt</a>
</nav>

<div class="hero" id="domov">
    <h1>Dobrodošli!</h1>
    <p>Vaš zanesljiv spletni servis.</p>
    <a href="#kontakt" class="gumb">Kontaktirajte nas</a>
</div>

<section id="storitve">
    <h2>Naše storitve</h2>

    <div class="storitev">
        <h3>Popravila</h3>
        <p>Hitro in kakovostno popravilo.</p>
    </div>

    <div class="storitev">
        <h3>Vzdrževanje</h3>
        <p>Redno vzdrževanje in pregled.</p>
    </div>

    <div class="storitev">
        <h3>Svetovanje</h3>
        <p>Pomagamo vam najti pravo rešitev.</p>
    </div>
</section>

<section id="kontakt">
    <h2>Kontakt</h2>
    <p>Telefon: 040 123 456</p>
    <p>Email: info@mojservis.si</p>
</section>

<footer>
    <p>© 2026 Moj Spletni Servis. Vse pravice pridržane.</p>
</footer>

</body>
</html>
