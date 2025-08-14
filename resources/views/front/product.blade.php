@extends('front.app')
@section('content')
    <div class="container py-5">
        <div class="d-flex flex-column row g-3 justify-content-center">

            <div class="card p-4 shadow col-md-12 col-lg-12">
                <div class="row g-4 align-items-center">
                    <div class="col-md-5 text-center">
                        <img src="{{ $oneProduct->image }}" alt="Product Image" class="img-fluid rounded">
                    </div>
                    <div class="col-md-7">
                        <div class="d-flex flex-column gap-3">
                            <h4><strong>ID:</strong> {{ $oneProduct->id }}</h4>
                            <h4><strong>Code:</strong> {{ $oneProduct->code }}</h4>
                            <h4><strong>Title:</strong> {{ $oneProduct->title }}</h4>
                            <h4><strong>Price:</strong> ${{ $oneProduct->price }}</h4>
                            <h4><strong>User Name:</strong> {{ $oneProduct->user->name }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-row col-12 row g-3">
                @foreach ($RelatedProducts as $product)

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card gap-4 p-4 shadow col-12">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-5 text-center">
                                    <img src="{{ $oneProduct->image }}" alt="Product Image" class="img-fluid rounded">
                                </div>
                                <div class="col-md-7">
                                    <div class="d-flex flex-column gap-3">
                                        <h4><strong>ID:</strong> {{ $oneProduct->id }}</h4>

                                        <h4><strong>Code:</strong> {{ $oneProduct->code }}</h4>
                                        <h4><strong>Title:</strong> {{ $oneProduct->title }}</h4>
                                        <h4><strong>Price:</strong> ${{ $oneProduct->price }}</h4>
                                        <h4><strong>User:</strong> {{ $oneProduct->user->name }}</h4>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach()
            </div>
        </div>
    </div>
@endsection