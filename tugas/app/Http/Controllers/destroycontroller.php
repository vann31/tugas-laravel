<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('home', compact('users'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();
        return redirect()->route('home');
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect()->route('home');
        } else {
            return redirect()->route('home')->with('error', 'Data user tidak ditemukan');
        }
    }
}


// TransactionController.php
namespace App\Http\Controllers;

use App\Models\Transaction;

class TransactionController extends Controller
{
    public function destroy($id)
    {
        $transaction = Transaction::find($id);
        $transaction->delete();
        return redirect('/transactions')->with('success', 'Transaction deleted successfully!');
    }
}