<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid d-flex justify-between">
    <a class="navbar-brand" href="#">E-Commerce App</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link @if(Request::segment(1) == "/") active @endif" aria-current="page" href="{{url('/')}}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(Request::segment(1) == "products") active @endif" href="{{url('/products')}}">Prdoucts</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(Request::segment(1) == "contact")active @endif" href="{{url('/contact')}}">Contact</a>
        </li>
        @if(!auth()->check())
       <li class="nav-item">
          <a class="nav-link @if(Request::segment(1) == "login")active @endif" href="{{route('auth.login')}}">login</a>
        </li>
     <li class="nav-item">
          <a class="nav-link @if(Request::segment(1) == "register")active @endif" href="{{route('auth.register')}}">register</a>
        </li>
          
        @else
         <li class="nav-item">
          <form action="{{route('Submit.logout')}}" method="post">
            @csrf
            <button class="btn btn-danger" type="submit">Logout</button>
          </form>
        </li>
         @if(auth()->user()->role === "admin")
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Manage Products
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('admin-product.create')}}">Add New</a></li>
            <li><a class="dropdown-item" href="{{route('admin-product.index')}}" >View Products</a></li>

          </ul>
        </li>

@endif
        @endif
       
      </ul>
    </div>
    <div >
        <form class="d-flex" role="search">
      <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
      <button class="btn btn-outline-success" type="submit">Search</button>
    </form>
    </div>
  </div>
</nav>
@yield("content")
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>