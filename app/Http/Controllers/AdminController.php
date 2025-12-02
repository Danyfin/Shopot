<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'orders_count' => Order::count(),
            'products_count' => Product::count(),
            'total_revenue' => Order::sum('total'),
        ];
        
        $recent_orders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        return view('admin.index', compact('stats', 'recent_orders'));
    }

    public function orders(Request $request)
    {
        $status = $request->input('status');
        
        $query = Order::with(['user', 'items.product']);
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $orders = $query->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.orders', compact('orders', 'status'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Новая,В работе,Отменена'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Статус заказа обновлен');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Нельзя удалить самого себя');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Пользователь удален');
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,admin,seller'
        ]);

        if ($user->id === auth()->id() && $request->role !== 'admin') {
            return redirect()->back()->with('error', 'Нельзя изменить свою роль с администратора');
        }

        $user->update(['role' => $request->role]);

        return redirect()->back()->with('success', 'Роль пользователя обновлена');
    }
    
    public function users()
    {
        $users = User::withCount('orders')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('admin.users', compact('users'));
    }
}