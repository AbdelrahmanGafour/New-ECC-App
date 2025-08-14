<div>
    @extends('front.app')
    @section('content')
        <div class="container">
            <div class="col-12">
                <h1 class="text-center">Product List</h1>
                @if(session('success'))
                    <h1 class="text-center text-success">{{ session('success') }}</h1>
                @endif
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>User Name</th>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{$product->id}}</td>
                                <td>{{$product->user->name}}</td>
                                <td>{{$product->code}}</td>
                                <td>{{$product->title}}</td>
                                <td>{{$product->price}}</td>
                                <td><img src="{{$product->image}}" width="50" height="80" /></td>
                                <td class="d-flex">
                                    <form method="POST" action="{{route('admin-product.destroy', $product->id)}}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Delete</button>
                                    </form> <a class="btn btn-primary">add</a>
                                    <a class="btn btn-secondary" href="{{route('admin-product.edit', $product->id)}}">Update</a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>
                <div class="col-12 ">
                    {{$products->links()}}
                </div>
            </div>
        </div>
    @endsection
</div>