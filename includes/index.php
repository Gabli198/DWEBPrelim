<?php
$username = "John Paul";
$pagbati = "Welcome to your Coffee Shop!";
$offer = ["Americano", 3, 90, 60];

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        @import url("https://fonts.googleapis.com/css?family=Playfair+Display:900|Raleway:500,700");

        html, body {
        height: 100%;
        }

        body {
        font-family: "Raleway", sans-serif;
        background-color: #1a1818;
        color: #fbccbf;
        margin: 0px;
        background-image: url("../img/coffee-bg.jpeg");
        background-size: 245px 380px;
        background-position: right top;
        background-repeat: repeat-y;
        }

        h1 {
        font-family: "Playfair Display", serif;
        padding: 10px 20px 12px 20px;
        margin: 0px;
        color: #fcba63;
        }

        h2 {
        font-weight: 700;
        font-size: 1em;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 20px;
        margin: 0px;
        }

        p {
        padding: 6px 20px 6px 20px;
        margin: 0px;
        }

        table {
        background-color: #161213;
        margin: 10px;
        padding: 5px;
        border: 1px solid #fbccbf;
        border-spacing: 0px;
        }
        
        th {
        text-transform: uppercase;
        text-align: left;
        font-size: 0.75em;
        letter-spacing: 0.2em;
        padding: 5px 10px;
        background-color: #fbccbf;
        color: #e9b2bf;
        }
        
        td {
        padding: 5px 10px;
        }

        a {
        color: #fbccbf;
        letter-spacing: 1px;
        font-weight: 600;
        font-style: normal;
        text-decoration: none;
        }

        nav {
        padding: 0.5em;
        background-color: #575757;
        }

        nav a {
        text-transform: uppercase;
        padding: .5em;
        }
        nav a:hover {
        color: #fff;
        }
        
        .button {
        background-color: #fbccbf;
        color: #575757;
        border-color: #fbccbf;
        border-radius: 300px;
        -webkit-transition: .3s background-color linear;
        -moz-transition: .3s background-color linear;
        -o-transition: .3s background-color linear;
        transition: .3s background-color linear;
        display: inline-block;
        padding: 10px 20px;
        margin-top: 10px;
        font-weight: 600;
        font-style: normal;
        letter-spacing: 1px;
        text-align: center;
        text-decoration: none;
        text-transform: uppercase;
        }

        .button:hover {
        background-color: #fcba63;
        border-radius: 300px;
        -webkit-transition: .1s background-color linear;
        -moz-transition: .1s background-color linear;
        -o-transition: .1s background-color linear;
        transition: .1s background-color linear;
        color: #850825;
        }
        
        .offer {
        text-transform: uppercase;  
        }

        footer {
        background-color: #730720;
        padding: 10px;
        width: 100%;
        position: fixed;
        bottom: 0;
        }
    </style>
    <title>Your Coffee Shop</title>
</head>
<body>
    <?php include "header.php" ?>
    
    <p>Hello <?php echo $username?> . <?php echo $pagbati ?></p>
    <p>Save $ <?php echo $saving ?></p>
    <p>We are serving <?php echo $offer[0] ?>  , where as you can get a discount for buying it <?php echo $offer[1] ?> times <br>and it would then cost <?php echo $offer[3]?></p>

    <p>Casual price $ <?php echo $offer[2] ?></p>
</body>
</html>