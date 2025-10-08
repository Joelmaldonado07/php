  <!-- 6. Formulario HTML + PHP -->
  <form action="respuesta.php" method="post"> Nombre: 
    <input type="text" name="nombre"> <input type="submit" value="Enviar"> </form> 
    <?php $nombre = $_POST["nombre"]; echo "Hola, $nombre!"; ?>