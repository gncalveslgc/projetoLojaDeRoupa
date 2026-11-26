<?php
    namespace Loja\Projeto\Componentes;
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>

<nav class="navbar md:navbar-expand bg-1">
  <div class="container-fluid">
    <a class="navbar-brand bg-transparent p-0" href="./index.php">
    </a>

    <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" aria-hidden="true"></span>
    </button>

    <dialog class="drawer drawer-end" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
      <div class="drawer-header">
        <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
      </div>
      <div class="drawer-body mb-2 md:mb-0">
        <ul class="nav navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="./index.php">      <img src="./imagens/LOGO.PNG" alt="Logo" style="height: 45px; width: auto; object-fit: contain; display: block;">
</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Coleção</a>
          </li>
          <li class="nav-item">
            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
              Masculino
            </button>
            <div class="menu">
              <a class="menu-item" href="#">Camisetas</a>
              <a class="menu-item" href="#">Calças</a>   
              <hr class="menu-divider">
              <a class="menu-item" href="#">Ver tudo</a> 
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Feminino</a>
          </li>
        </ul>

        <form class="hstack gap-2" role="search">
          <input class="form-control" type="search" placeholder="Pesquisar" aria-label="Pesquisar"/>
          <button class="btn-solid btn-icon theme-secondary" type="submit">
            <svg class="bi" width="16" height="16"><use href="#search" /></svg>
          </button>
        </form>
      </div>
    </dialog>
  </div>

  
</nav>