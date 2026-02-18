<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class BookController extends Controller
{
    public function index(Request $request) {
        $query = trim((string) $request->input('query'));

        $books = Book::query()
            ->when($query, function ($builder) use ($query) {
                $builder->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('author', 'LIKE', "%{$query}%");
            })
            ->latest()
            ->get();

        return view('home', compact('books'));
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('books.create');
    }

    public function store(Request $request) {
        $this->ensureAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn',
            'price' => 'required|numeric|min:0.01',
            'stock_count' => 'required|integer|min:1',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = time().'_'.$request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('assets'), $imageName);

        Book::create([
            'name' => $request->name,
            'author' => $request->author,
            'country' => $request->country,
            'isbn' => $request->isbn,
            'price' => $request->price,
            'image_path' => $imageName,
            'stock_count' => $request->stock_count,
        ]);

        return redirect()->route('home')->with('success', 'Book added successfully.');
    }

    public function search(Request $request) {
        $query = trim((string) $request->input('query'));
        $books = Book::query()
            ->when($query, function ($builder) use ($query) {
                $builder->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('author', 'LIKE', "%{$query}%");
            })
            ->latest()
            ->get();

        return view('home', compact('books'));
    }

    public function edit(Book $book)
    {
        $this->ensureAdmin();

        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $this->ensureAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn,'.$book->id,
            'price' => 'required|numeric|min:0.01',
            'stock_count' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = $book->image_path;
        if ($request->hasFile('image')) {
            if ($book->image_path && File::exists(public_path('assets/'.$book->image_path))) {
                File::delete(public_path('assets/'.$book->image_path));
            }

            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets'), $imageName);
        }

        $book->update([
            'name' => $request->name,
            'author' => $request->author,
            'country' => $request->country,
            'isbn' => $request->isbn,
            'price' => $request->price,
            'stock_count' => $request->stock_count,
            'image_path' => $imageName,
        ]);

        return redirect()->route('home')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $this->ensureAdmin();

        if ($book->image_path && File::exists(public_path('assets/'.$book->image_path))) {
            File::delete(public_path('assets/'.$book->image_path));
        }

        $book->delete();

        return redirect()->route('home')->with('success', 'Book deleted successfully.');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }
    }
}