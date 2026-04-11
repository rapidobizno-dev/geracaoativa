<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin,editor')->except('index');
    }

    public function index()
    {

        $response['users'] = User::orderByDesc('id')->get();

        return view('admin.users.list.index', $response);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'Formato de email inválido.',
            'email.unique' => 'Este email já está cadastrado.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'role' => $request->role,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        if ($user) {
            return redirect()->route('admin.users.list')->with('success', 'Cadastrado com sucesso!');
        } else {
            return redirect()->back()->with('error', 'Erro ao cadastrar!');
        }
    }

    public function show(User $user)
    {
        $response['user'] = $user;
        return view('admin.users.details.index', $response);
    }

    public function edit(User $user)
    {
        $response['user'] = $user;
        return view('admin.users.edit.index', $response);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $user->update([
            'name' => $request->name,
            'role' => $request->role,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.users.list')->with('success', 'Atualizado com sucesso!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Apagado com successo!');
    }

    public function reportPdf()
    {
        $users = User::latest()->get();

        $pdf = Pdf::loadView('admin.users.report.pdf', compact('users'));

        return $pdf->download('relatorio_usuarios.pdf');
    }
}
