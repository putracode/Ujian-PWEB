<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class PetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Petugas::with('user')->select('petugas.*');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('email', function ($row) {
                    return $row->user->email ?? '-';
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '<a href="' . route('petugas.edit', $row->id) . '" class="btn btn-warning btn-sm btn-round me-1 text-white"><i class="fas fa-edit"></i> Edit</a>';

                    $deleteBtn = '
                        <form action="' . route('petugas.destroy', $row->id) . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger btn-sm btn-round"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    ';

                    return $editBtn . $deleteBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('back.petugas.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back.petugas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'telp'     => 'required|numeric',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'petugas',
        ]);

        Petugas::create([
            'user_id' => $user->id,
            'nama'    => $request->nama,
            'telp'    => $request->telp,
        ]);

        return redirect()->route('petugas.index')->with('success', 'Data Petugas berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('back.petugas.edit', ['petugas' => Petugas::with('user')->findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $petugas = Petugas::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:255',
            'telp'     => 'required|numeric',
            'email'    => 'required|email|unique:users,email,' . $petugas->user_id,
            'password' => 'nullable|min:6',
        ]);

        $userData = ['email' => $request->email];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $petugas->user()->update($userData);

        $petugas->update([
            'nama' => $request->nama,
            'telp' => $request->telp,
        ]);

        return redirect()->route('petugas.index')->with('success', 'Data Petugas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $petugas = Petugas::findOrFail($id);
        $petugas->user()->delete();
        
        return redirect()->route('petugas.index')->with('success', 'Data Petugas berhasil dihapus.');
    }
}
