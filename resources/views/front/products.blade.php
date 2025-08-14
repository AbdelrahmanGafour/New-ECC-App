@extends('front.app')

@section('content')
    <div class="container ">
        <h1>Products Page</h1>
        <div class="d-flex flex-row col-12 row g-4">

            @foreach($products as $product)


                <div class="col-12 col-md-4 col-lg-4">
                    <div class="col-12 card">
                        <img src='{{$product->imag }}' class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">{{$product->title}}</h5>
                            <p>{{$product->user->name}}</p>
                            <p class="card-text">{{$product->price}}</p>
                            <a href="{{route('product.id', parameters: $product->id) }}" class="btn btn-primary">Product</a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>


@endsection