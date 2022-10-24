<!-- FONTS ICON GOOGLE  -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,800,0,0" />
<!-- <nav class='navbar navbar-expand-lg text-center'>
  <div id='div_noFlex' class=" container single-line">
    <div class="row grid">
      <div class="col-sm text-start">
        <img src="./img/logo_hpm.jpg"  alt="Logo image"  width="90" height="70">
      </div>
      <div class="col-sm text-center">
        <div class=" d-flex p-2">            
          <a href="home.php" class='navbar-brand h1'>Sistema de Gestión de Inventario TI</a>
        </div>
      </div>
      <div class="col-sm text-end">
        <ul class="navbar-nav">
          <li>
            <a class="nav-link mt-4 me-2 d-flex align-items-center " href="/inventarioti/includes/cerrarSesion.php">cerrar sesión<span class="material-symbols-outlined">mode_off_on</span>
          </li>
        </ul>
        </a>
      </div>
    </div>
  </div>
</nav> -->
<!-- <div id="header" class="container text-center"> -->

<nav class="responsive">
  <input type="checkbox"  id="check">
  <label for="check" class="checkbtn">
    <i class="fas fa-bars"></i>
  </label>
  <label class="logo">Sistema de Gestión de Inventario TI</label>
  <img src="./logoHPM.jpg" alt="ASDASD">
  <ul class="nav">
    <li><a class="active" href="../../inventarioti/pantallas/home.php">Inicio</a></li>
    <li><a  href="../pantallas/ingresarSerie.php">Registrar Oc</a></li>
    <li id="submenu" ><a  href="#">Ingresar Datos</a>
      <ul>
        <li><a class="" href="../pantallas/ingresarModelo.php">Ingresar Modelo</a></li>
        <li><a  href="../pantallas/ingresarMarca.php">Ingresar Marca</a></li>
        <li><a  href="../pantallas/ingresarProveedor.php">Ingresar Proveedor</a></li>
      </ul>
    </li>
  </ul>
    <li>
      <a  id="cerrar_sesion" href="/inventarioti/includes/cerrarSesion.php">
        cerrar sesión<span class="material-symbols-outlined">mode_off_on</span></a>
    </li>
</nav>
