@extends('front.app')
@section('content')
<div class="container">
    <div class="col-8 mx-auto my-5">
        <h1>Contact Page</h1>
                @if(session('success'))
        <div class="alert alert-success"> 
{{session('success')}}

        </div>
    
        @endif
    <form action="{{url('send-message')}}" method="POST" class="form border p-3">

        @csrf
    <div class="mb-3">
        <label for="">Name</label>
        <input class="form-control" type="text" name="Name">
            
         
             @error('Name')
                 <span class="text-danger alert-danger">{{$message}}</span>
             @enderror
                    
       
    </div>
       <div class="mb-3">
        <label for="">Email</label>
        <input class="form-control" type="text" name="Email">
             
   
                @error('Email')
                  <span class="text-danger alert-danger">{{$message}}</span>
                @enderror
              
    </div>
       <div class="mb-3">
        <label for="">Message</label>
        <textarea class="form-control" type="text" name="Message"></textarea>

      
            @error('Message')                  
              <span class="text-danger alert-danger">{{$message}}</span>
            @enderror
      
  
    </div>
    <input type="submit" value="Send Message" class="form-control btn btn-dark">
    </form>

    </div>
</div>
@endsection