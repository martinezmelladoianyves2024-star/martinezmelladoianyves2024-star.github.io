<?php

$entradas = [

    [
        "imagen" => "imagenes/cannabis-hanf-mariuhana-cannabisgesetz-weed-600nw-2509819063.webp",
        "titulo" => "¿Qué es el cannabis?",
        "texto" => "El cannabis es una sustancia que puede afectar la salud física y mental."
    ],

    [
        "imagen" => "imagenes/images.jpg",
        "titulo" => "Consecuencias del consumo",
        "texto" => "El consumo frecuente puede provocar problemas de memoria y concentración."
    ],

    [
        "imagen" => "imagenes/images (1).jpg",
        "titulo" => "Prevención",
        "texto" => "La información y el apoyo ayudan a prevenir el consumo."
    ],

    [
        "imagen" => "imagenes/cannabis-y-esquizofrenia.jpg",
        "titulo" => "Ayuda psicológica",
        "texto" => "Buscar ayuda profesional puede mejorar la salud emocional."
    ],

    [
        "imagen" => "imagenes/images (2).jpg",
        "titulo" => "Vida saludable",
        "texto" => "El deporte y actividades sanas ayudan a prevenir adicciones."
    ],

   

];

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Prevención del Cannabis</title>

<style>



*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#e8f5e9;
    font-family:Arial, Helvetica, sans-serif;
}



header{
    background:#2e7d32;
    padding:20px;
    position:sticky;
    top:0;
    z-index:1000;
}

.navbar{
    width:90%;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:relative;
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;
    color:white;
}

.logo h2{
    font-size:35px;
    font-family:cursive;
}

.logo img{
    width:60px;
    height:60px;
    border-radius:50%;
}



.menu{
    display:flex;
    gap:20px;
}

.menu a{
    color:white;
    text-decoration:none;
    font-size:18px;
}



#menu-toggle{
    display:none;
}

.hamburguesa{
    display:none;
    font-size:35px;
    color:white;
    cursor:pointer;
}



.banner{
    height:400px;
    background:url('imagenes/images (3).jpg') center/cover;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.banner h1{
    background:rgba(0,0,0,0.6);
    color:white;
    padding:20px;
    border-radius:10px;
    font-size:50px;
}



.cards{
    width:90%;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(300px,1fr));
    gap:25px;
    padding:40px 0;
}

.card{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card-content{
    padding:20px;
}

.card-content h2{
    color:#1b5e20;
    margin-bottom:10px;
}

.card-content p{
    color:#444;
}

.boton{
    display:inline-block;
    margin-top:15px;
    background:#43a047;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}



.mapa{
    width:90%;
    margin:auto;
}

.mapa h2{
    text-align:center;
    margin:20px 0;
    color:#1b5e20;
    font-size:35px;
}

iframe{
    width:100%;
    height:400px;
    border:none;
    border-radius:15px;
}

/* ===== FOOTER ===== */

footer{
    background:#2e7d32;
    color:white;
    text-align:center;
    padding:30px;
    margin-top:40px;
}

footer h2{
    margin-bottom:15px;
}

footer p{
    margin:8px 0;
}



@media(max-width:768px){

    .hamburguesa{
        display:block;
    }

    .menu{
        display:none;
        flex-direction:column;
        position:absolute;
        top:70px;
        right:0;
        background:#2e7d32;
        width:200px;
        padding:20px;
        border-radius:10px;
    }

    #menu-toggle:checked ~ .menu{
        display:flex;
    }

    .banner h1{
        font-size:30px;
    }
}

</style>

</head>

<body>



<header>

    <div class="navbar">

        <div class="logo">
            <h2>Cannabis</h2>
            <img src="imagenes/images (1).png">
        </div>

        <input type="checkbox" id="menu-toggle">

        <label for="menu-toggle" class="hamburguesa">☰</label>

        <nav class="menu">
            <a href="#">Inicio</a>
            <a href="ayuda.php">Ayuda</a>
            <a href="prevencion.php">Prevención</a>
            <a href="contacto.php">Contacto</a>
        </nav>

    </div>

</header>



<section class="banner">
    <h1>Prevención del Cannabis</h1>
</section>



<div class="cards">

    <div class="card">
        <img src="<?php echo $entradas[0]['imagen']; ?>">
        <div class="card-content">
            <h2><?php echo $entradas[0]['titulo']; ?></h2>
            <p><?php echo $entradas[0]['texto']; ?></p>
            <a href="quees.php" class="boton">Leer más</a>
        </div>
    </div>

    <div class="card">
        <img src="<?php echo $entradas[1]['imagen']; ?>">
        <div class="card-content">
            <h2><?php echo $entradas[1]['titulo']; ?></h2>
            <p><?php echo $entradas[1]['texto']; ?></p>
            <a href="consecuencias.php" class="boton">Leer más</a>
        </div>
    </div>

    <div class="card">
        <img src="<?php echo $entradas[2]['imagen']; ?>">
        <div class="card-content">
            <h2><?php echo $entradas[2]['titulo']; ?></h2>
            <p><?php echo $entradas[2]['texto']; ?></p>
            <a href="prevencion.php" class="boton">Leer más</a>
        </div>
    </div>

    <div class="card">
        <img src="<?php echo $entradas[3]['imagen']; ?>">
        <div class="card-content">
            <h2><?php echo $entradas[3]['titulo']; ?></h2>
            <p><?php echo $entradas[3]['texto']; ?></p>
            <a href="ayuda.php" class="boton">Leer más</a>
        </div>
    </div>

    <div class="card">
        <img src="<?php echo $entradas[4]['imagen']; ?>">
        <div class="card-content">
            <h2><?php echo $entradas[4]['titulo']; ?></h2>
            <p><?php echo $entradas[4]['texto']; ?></p>
            <a href="vida.php" class="boton">Leer más</a>
        </div>
    </div>

   

</div>



<div class="mapa">

    <h2>Ubicación del plantel</h2>

    <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1651.8041289536525!2d-97.85526348834894!3d22.279499009834446!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d7f998dd067989%3A0x83406ca2aebfc61c!2sCBTis%20N%C2%BA%20103!5e0!3m2!1ses!2smx!4v1779662878374!5m2!1ses!2smx"
    allowfullscreen=""
    loading="lazy">
    </iframe>

</div>



<footer>

    <h2>CBTis No. 103</h2>

    <p>Prevención del Cannabis</p>

    <p>© 2026 Todos los derechos reservados.</p>

    <p>Centro de Bachillerato Tecnológico industrial y de servicios No. 103</p>

    <p>Tampico, Tamaulipas, México.</p>

</footer>

</body>
</html>