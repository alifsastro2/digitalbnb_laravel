@extends('admin.maindesign')

<base href="/public">
@section('add_product')

    @if(session('product_message'))
    <div style="border: 1px solid blue; color: white; border-radius: 4px rounded; padding: 10px; background-color: green; margin-bottom: 10px;">
            {{ session('product_message') }}
    </div>
    @endif
    <div class="container-fluid" style="margin-left: 400px;">
        <form action="{{route('admin.postupdateproduct',$product->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="product_title" value="{{$product->product_title}}"><br> <br>
            <textarea name="product_description" value="{{$product->product_description}}">
                {{$product->product_description}}
            </textarea><br> <br>
            <input type="number" name="product_quantity" value="{{$product->product_quantity}}"><br> <br>
            <input type="number" name="product_price" value="{{$product->product_price}}"><br> <br>
            <img style="width: 100px;" src="{{asset('products/'.$product->product_image)}}"><label>Recent Image</label><br> <br>
            <input type="file" name="product_image"><label>Add new Image Here!</label><br> <br>
            <select name="product_category">
                <option value="{{$product->product_category}}">
                    {{$product->product_category}}
                </option>
                @foreach($categories as $category)
                <option value="{{$category->product_category}}">{{$category->category}}</option>
                @endforeach<label>Select a Category</label><br> <br>
            <input type="submit" name="submit" value="Update Product">
        </form>
    </div>
@endsection