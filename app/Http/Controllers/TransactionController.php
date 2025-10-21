<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index()
    {
    $transactions = Transaction::all();

    if ($transactions->isEmpty()) {
        return response()->json([
            "success" => true,
            "message" => "Resource data not found!"
        ], 200);
    }

    return response()->json([
        "success" => true,
        "message" => "Get all resources",
        "data" => $transactions
    ]);
    }

    public function show($id)
    {
        $transaction = Transaction::with(['customer', 'book'])->find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        return response()->json([
            'message' => 'Detail transaksi',
            'data' => $transaction
        ]);
    }


    public function store(Request $request){
    // 1. validator & cek validator
    $validator = Validator::make($request->all(), [
        'book_id' => 'required|exists:books,id',
        'quantity' => 'required|integer|min:1'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation error',
            'data' => $validator->errors()
        ], 422);
    }

    // 2. generate orderNumber -> unique | ORD-022048302
    $uniqueCode = "ORD-" . strtoupper(uniqid());

    // 3. ambil user yang sedang login & cek login (apakah ada data user?)
    $user = auth('api')->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized!'
        ], 401);
    }

    $book = Book::find($request->book_id);

    // 5. cek stok buku
    if ($book->stock < $request->quantity) {
        return response()->json([
            'success' => false,
            'message' => 'Stok barang tidak cukup!'
        ], 400);
    }

    // 6. hitung total harga = price * quantity
    $totalAmount = $book->price * $request->quantity;

    // 7. kurangi stok buku (update)
    $book->stock -= $request->quantity;
    $book->save();

    // 8. simpan data transaksi
    $transactions = Transaction::create([
        'order_number' => $uniqueCode,
        'customer_id' => $user->id,
        'book_id' => $request->book_id,
        'total_amount' => $totalAmount
    ]);

    return response()->json([
        'success' => true,
        'message' => "Transaction created successfully!",
        'data' => $transactions
    ], 201);
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }

        // Validasi input
        $request->validate([
            'order_number' => 'required|string|max:255',
            'customer_id' => 'required|integer|exists:users,id',
            'book_id' => 'required|integer|exists:books,id',
            'total_amount' => 'required|numeric'
        ]);

        // Update data
        $transaction->update([
            'order_number' => $request->order_number,
            'customer_id' => $request->customer_id,
            'book_id' => $request->book_id,
            'total_amount' => $request->total_amount
        ]);

        return response()->json([
            'message' => 'Data transaksi berhasil diperbarui',
            'data' => $transaction
        ]);
    }

    public function destroy($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            'message' => 'Data transaksi berhasil dihapus'
        ]);
    }


}