<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransactionModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $lastLogin = $user->last_login_at ?? $user->created_at;
        
        $recentOrders = TransactionModel::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $orderCount = TransactionModel::where('user_id', $user->id)->count();
        $completedOrders = TransactionModel::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();
        $pendingOrders = TransactionModel::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->count();

        return response()->json([
            'user' => $user,
            'last_login' => $lastLogin,
            'recent_orders' => $recentOrders,
            'order_count' => $orderCount,
            'completed_orders' => $completedOrders,
            'pending_orders' => $pendingOrders,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,'.$user->id,
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
        ]);
        
        $user->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);
        
        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 422);
        }
        
        $user->password = Hash::make($request->new_password);
        $user->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }

    public function orders()
    {
        $orders = TransactionModel::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return response()->json($orders);
    }

    public function showOrder($id)
    {
        $order = TransactionModel::with('product')
            ->where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
            
        return response()->json($order);
    }

    public function wishlist()
    {
        $wishlistItems = TransactionModel::with('product')
            ->where('user_id', Auth::id())
            ->paginate(12);
            
        return response()->json($wishlistItems);
    }

    public function addToWishlist(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);
        
        $wishlist = TransactionModel::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist',
            'wishlist_item' => $wishlist
        ]);
    }

    public function removeFromWishlist($id)
    {
        $wishlistItem = TransactionModel::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
            
        $wishlistItem->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Product removed from wishlist'
        ]);
    }
}