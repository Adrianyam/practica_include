<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <meta name="descripcion" content="Descripcion del sitio web">
  <title>Document</title>
</head>
<body>
  <!-- header logo con nombre  y el menu-->
<?php 
include("cabeza.php");
?>

<!-- 
  aqui debe ir el contenido de la pagina  
-->

<!-- poner fondo/css -->
<div class="padreimg ancho margen">
  <div class="textimg">
    <h2>Relaxation</h2>
    <p>come to us right now</p>
<br>
    <a href="#">Book now</a>
  </div>
</div>

<!-- texto bajo imagen slide -->
<div class="margen ancho">
  <div class="con1">
    <p class="mas">Plunge into the word of relaxation with us</p>
    <br><br>
    <p>We invite you to visit the spa paradise and feel the power of relaxation.</p>
    <p>The unique experts will do their you best of you.</p>
  </div>
</div>

<!-- imagenes de modelo -->
  <div class="margen ancho2">

      <div class="img1">
        <img src="imagenes/foto1.jpg">
        <br><br>
        <h2>High-quality services</h2>
        <br>
        <p>The best receptionists will put you through the  world of potiteness, professionalism, deep calmness and high-quality services</p>
      </div>

      <div class="img1">
        <img src="imagenes/foto2.jpg">
        <br><br>
        <h2>Paradise atmosphere</h2>
        <br>
        <p>Feel the wonderfull atmosphere of beauty, pleasant colors, tasty aromas and feel free to have a relax</p>
      </div>

      <div class="img1">
        <img src="imagenes/foto3.jpg">
        <br><br>
        <h2>Massage to any taste</h2>
        <br>
        <p>Get the qualified treatment in most preferable way. Trust our experts and experience the best massage.</p>
      </div>
 </div>

 <!-- pie de pagina -->
 <?php 
 include("pie.php");
 ?>

</body>
</html>