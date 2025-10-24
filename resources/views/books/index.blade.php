 @extends('layout')
 @section('page-content')
  
     <p class="text-end">
         <a class="btn btn-primary" href="{{ route('books.create') }}">New Book</a>
     </p>

    <table class="table table-striped table-bordered">  
        <tr>
            <td>ID</td>
            <td>Title</td>
            <td>Auther</td>
            <td>Details</td>
        </tr>
        @foreach ($books as $book )
        <tr>
              <td>{{ $book -> id }}</td> 
              <td>{{ $book -> title }}</td>
              <td>{{ $book -> author }}</td>
              <td>
                <a href="{{ route('books.show',$book->id) }}">Details</a> |
                <a href="{{ route('books.edit',$book->id) }}">Edit</a> |
                <form method="POST"action="{{route('books.destroy',$book->id)}}" >
                    @csrf
                    @method('DELETE')
                    <input class="btn btn-link" type="submit" value="Delete" onclick="return confirm('Sure?')">               

                </form>
              </td>
        </tr> 
        @endforeach
    </table>
    {{ $books -> links() }}

   @endsection