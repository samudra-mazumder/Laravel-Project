@extends('layout')
@section('page-content')
    <a href="{{ route("books.index") }}">Back</a>
    <h1>Inside Details</h1>
    <table class="table table-striped table-bordered">
       <tr>
        <td>ID</td>
        <td>{{ $book -> id }}</td>
       </tr>
        <td>Title</td>
        <td>{{ $book -> title }}</td>
       </tr>
        <td>Author</td>
        <td>{{ $book -> author }}</td>
       </tr>
        <td>ISBN</td>
        <td>{{ $book -> isbn }}</td>
       </tr>
        <td>Price</td>
        <td>{{ $book -> price }}</td>
       </tr>
        <td>Stock</td>
        <td>{{ $book -> stock }}</td>
       </tr>
    </table>
@endsection