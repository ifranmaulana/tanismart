<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KeranjangModel;
use App\Models\TransactionModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'price' => 'required|numeric'
        ]);

        $transaction = TransactionModel::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'price' => $request->price,
            'status' => 'pending',
        ]);

        // Midtrans configuration and snap token generation
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = (bool) env('MIDTRANS_IS_PRODUCTION', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . $transaction->id,
                'gross_amount' => $request->price,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $transaction->snap_token = $snapToken;
            $transaction->save();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Midtrans Error: ' . $e->getMessage()
            ], 500);
        }

        return response()->json([
            'success' => true,
            'transaction' => $transaction,
            'snap_token' => $snapToken
        ]);
    }

    public function createOrderFromCart(Request $request)
    {
        $userId = Auth::id();
        $cartItems = KeranjangModel::where('iduser', $userId)
            ->with('produk.produkdetail')
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang Anda kosong'
            ], 400);
        }

        $totalPrice = $this->calculateTotalFromCartItems($cartItems);

        DB::beginTransaction();
        try {
            $productId = $cartItems->first()->produk->id;

            $transaction = TransactionModel::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'price' => $totalPrice,
                'status' => 'pending',
                'payment_method' => null,
                'snap_token' => null,
            ]);

            // Midtrans snap token generation
            \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = (bool) env('MIDTRANS_IS_PRODUCTION', false);

            $params = [
                'transaction_details' => [
                    'order_id' => 'ORDER-' . $transaction->id,
                    'gross_amount' => $totalPrice,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
            ];

            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $transaction->snap_token = $snapToken;
                $transaction->save();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat token pembayaran: ' . $e->getMessage()
                ], 500);
            }

            KeranjangModel::where('iduser', $userId)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'transaction' => $transaction,
                'snap_token' => $snapToken
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkout(TransactionModel $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'transaction' => $transaction->load('product')
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required',
            'payment_method' => 'required'
        ]);

        $transaction = TransactionModel::findOrFail($request->transaction_id);
        
        if ($transaction->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($request->payment_method === 'COD') {
            $transaction->status = 'cod';
            $transaction->payment_method = 'COD';
            $transaction->save();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan COD berhasil dibuat',
                'transaction' => $transaction
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Menunggu pembayaran via Midtrans',
            'transaction' => $transaction
        ]);
    }

    public function success($transactionId)
    {
        $transaction = TransactionModel::where('user_id', Auth::id())
            ->findOrFail($transactionId);

        return response()->json([
            'transaction' => $transaction
        ]);
    }

    public function updateStatusOnSuccess(Request $request, $transactionId)
    {
        try {
            $transaction = TransactionModel::where('user_id', Auth::id())
                ->findOrFail($transactionId);

            $transaction->status = 'success';     
            $transaction->save();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dan status pesanan diperbarui!',
                'transaction' => $transaction
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    // ... calculateTotalFromCartItems method remains the same
}