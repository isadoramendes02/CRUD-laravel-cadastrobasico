<?php

use App\Http\Controllers\Controller;
use App\Models\Register;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    // 📋 LISTAR
    public function index() {
        $registers = Register::all();
        return view('registros.index', compact('registers'));
    }

    // ➕ FORMULÁRIO DE CRIAÇÃO
    public function create() {
        return view('registros.create');
    }

    // 💾 SALVAR
    public function store(Request $request) {
        $register = new Register();
        $register->name = $request->name;
        $register->email = $request->email;
        $register->phone = $request->phone;
        $register->save();

        return redirect()->route('registros.index');
    }

    // ✏️ EDITAR
    public function edit(string $id) {
        $register = Register::find($id);
        return view('registros.edit', compact('register'));
    }

    // 🔄 ATUALIZAR
    public function update(Request $request, string $id) {
        $register = Register::find($id);
        $register->name = $request->name;
        $register->email = $request->email;
        $register->phone = $request->phone;
        $register->save();

        return redirect()->route('registros.index');
    }

    // ❌ DELETAR
    public function destroy(string $id) {
        $register = Register::find($id);
        $register->delete();

        return redirect()->route('registros.index');
    }
}

