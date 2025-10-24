<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(){
       
        // $books = Book :: all();
         $books = Book :: paginate(10);
        return view('books.index')
            -> with ('books',$books);
    }
    public function show($id){
        $book = Book :: find($id);
        return view('books.show')->with('book',$book);
    }
    public function create(){
       return view('books.create'); 
    }
    public function store(Request $request){

         $rules=[

            'title'=>'required',
            'author'=>'required',
            'isbn'=>'required|size:13',
            'stock'=>'required|numeric|integer|gte:0',
            'price'=>'required|numeric'
         ];
         $message=[
            'stock.gte' =>'The stock must be greater than or equal to 0',
         ];

         $request -> validate($rules,$message);

         $book = Book :: create($request->all());
         return redirect()->route('books.show',$book->id);
    }
    public function destroy(Request $request,$id){
        $book = Book :: find($id);
        $book -> delete();
        return redirect()->route('books.index');
    }
    public function search(Request $request){
        $title = $request->item;
        $book = DB::table('books')->where('title',$title)->first();
        // print_r($book);
        return view('books.show',['book' => $book]);
    }
    public function edit($id){
         $book = Book :: find($id);
         return view('books.edit',['book'=>$book]);
    }
    public function update(Request $request,$id){
         $rules=[

            'title'=>'required',
            'author'=>'required',
            'isbn'=>'required|size:13',
            'stock'=>'required|numeric|integer|gte:0',
            'price'=>'required|numeric'
         ];
         $message=[
            'stock.gte' =>'The stock must be greater than or equal to 0',
         ];

         $request -> validate($rules,$message);
        DB::table('books')
        ->where('id',$id)
        ->update([
            'isbn' => $request->isbn,
            'title' =>$request->title,
            'author' =>$request->author,
            'stock' =>$request->stock,
            'price' =>$request->price 

        ]);
        return redirect()->route('books.index');
    }
}
