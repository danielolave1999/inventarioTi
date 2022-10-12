<style>
        nav.navbar {background-color: #0275d8; max-height: 80px; }
        a.navbar-brand {color: white;font-size: 2.3em;font-weight:bold; }
        input.btn{background-color: #0d6efd;border:none;}
        .btn button:hover{background-color:white;}
        .navbar a:hover{color: white;}
        .d-grid input.btn:hover{background-color: #0275d8;}
        a.nav-link.me-2{color:white;font-size: 1.2em;}
        a.nav-link.me-2:hover{font-size: 1.2em;text-shadow: 1px 1px 9px white;}
        a:hover{color:#0275d8 ;}
        #navbar img {margin-right:20px ;}
        .single-line {width: 100%;text-overflow: ellipsis;white-space: nowrap;overflow: hidden;}
        #div_noFlex{display:block;}
    
    </style>
<!-- FONTS ICON GOOGLE  -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,800,0,0" />
<nav class='navbar navbar-expand-lg text-center'>
  <div id='div_noFlex' class=" container single-line">
    <div class="row grid">
      <div class="col-sm text-start">
        <img src="../inventarioTi/img/logo_hpm.jpg"  alt="Logo image"  width="90" height="70">
      </div>
      <div class="col-sm text-center">
        <div class=" d-flex p-2">            
          <a href="home.php" class='navbar-brand h1'>Sistema de Gestión de Inventario TI</a>
        </div>
      </div>
      <div class="col-sm text-end">
        <ul class="navbar-nav">
          <li>
            <a class="nav-link mt-4 me-2 d-flex align-items-center " href="includes/cerrarSesion.php">cerrar sesión<span class="material-symbols-outlined">mode_off_on</span>
          </li>
        </ul>
        </a>
      </div>
    </div>
  </div>
  
</nav>
<div class="container text-center">
  <div class="row align-items-start">
  <div class="col">
      <a class="nav-link" href="../inventarioti/home.php">Inicio</a>
    </div>
    <div class="col">
      <a class="nav-link" href="../inventarioti/pantallas/ingresarModelo.php">Ingresar Modelo</a>
    </div>
    <div class="col">
      <a class="nav-link" href="../inventarioti/pantallas/ingresarMarca.php">Ingresar Marca</a>
    </div>
    <div class="col">
      <a class="nav-link" href="../inventarioti/pantallas/ingresarProveedor.php">Ingresar Proveedor</a>
    </div>
    <div class="col">
      <a class="nav-link" href="../inventarioti/filtrar_exportar.php">Exportar/Filtrar</a>
    </div>
    <div class="col">
      <a class="nav-link" href="../inventarioti/ordenCompra.php">Registrar Oc</a>
    </div>

  </div>
</div>



