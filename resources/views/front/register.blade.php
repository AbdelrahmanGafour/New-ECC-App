@extends('front.app')
@section('content')
    <div class="container">
        <div class="col-8 mx-auto my-5">
            <h1>Register Page</h1>
            @if(session('success'))
                <div class="alert alert-success">
                    {{session('success')}}

                </div>

            @endif
            <form action="{{route('auth.create.user')}}" method="POST" class="form border p-3">
                @error("Wrong")
                    <span class="text-danger alert-danger">{{$message}}</span>
                @enderror

                @csrf
                <div class="mb-3">
                    <label for="">Name</label>
                    <input class="form-control" type="text" name="name">


                    @error('name')
                        <span class="text-danger alert-danger">{{$message}}</span>
                    @enderror


                </div>
                <div class="mb-3">
                    <label for="">Email</label>
                    <input class="form-control" type="text" name="email">


                    @error('email')
                        <span class="text-danger alert-danger">{{$message}}</span>
                    @enderror


                </div>

                <div class="mb-3">
                    <label for="">Password</label>
                    <input class="form-control" type="password" name="password">


                    @error('password')
                        <span class="text-danger alert-danger">{{$message}}</span>
                    @enderror

                </div>

                <input type="submit" value="Login" class="form-control btn btn-dark">
            </form>

        </div>
    </div>
@endsection