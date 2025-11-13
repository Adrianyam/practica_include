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

<div class="cab ancho margen">
  <h1>Request now</h1>
</div>


<div class="contactos ancho margen">
  <h2>Beautifully designed, print-ready massage gitf certificate</h2>
  <br>
  <p>Leave your personal data, phone, select the desirable service <br>
    and suitable time. Leave a request and check the email.</p>
</div>

<div class="contform">
  <form action="enviar.html" method="post" enctype="multipart/form-data">
    <div>
      <div class="continp">
        <input type="email" placeholder="Enter your email: " class="label">
        <input type="number" min="0" max="9" placeholder="Enter your phone: " class="label">
      </div>

      <div>
        <div class="top">
          <details>
            <summary>Select your services:</summary>
              <ul>
                <li>Opcion1</li>
                <li>Opcion2</li>
                <li>Quimica</li>  
                <li>Opcion3</li>
                <li>Opcion4</li>
                <li>Opcion6</li>
              </ul>
            </details>
        </div>

        <div class="top">
          <details>
            <summary>Select time:</summary>
              <ul>
                <li>12pm</li>
                <li>1pm</li>
                <li>2pm</li>
                <li>3pm</li>
                <li>4pm</li>
                <li>5pm</li>
              </ul>
          </details>
        </div>
      </div>

      <button>Leave a Request</button>
    </div>

    <div>
    </div>
  </form>
  
</div>

<br><br><br><br><br><br>

<!-- pie de pagina -->
 <?php 
 include("pie.php");
 ?>
</body>
</html>