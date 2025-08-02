<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\staff;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class staffController extends Controller
{
    public function index()
    {
        $title = "Profile";
        $staff = staff::where('nik', auth()->guard('staff')->user()->nik)->first();
        return view('dashboard.profile.index', compact('title', 'staff'));
    }

    public function update(Request $request)
    {
        $staff = staff::where('nik', auth()->guard('staff')->user()->nik)->first();

        if ($request->hasFile('foto')) {
            $foto = $staff->nik . "." . $request->file('foto')->getClientOriginalExtension();
        } else {
            $foto = $staff->foto;
        }

        if ($request->password != null) {
            $update = staff::where('nik', auth()->guard('staff')->user()->nik)->update([
                'nama_lengkap' => $request->nama_lengkap,
                'telepon' => $request->telepon,
                'password' => Hash::make($request->password),
                'foto' => $foto,
                'updated_at' => Carbon::now(),
            ]);

        } elseif ($request->password == null) {
            $update = staff::where('nik', auth()->guard('staff')->user()->nik)->update([
                'nama_lengkap' => $request->nama_lengkap,
                'telepon' => $request->telepon,
                'foto' => $foto,
                'updated_at' => Carbon::now(),
            ]);
        }

        if ($update) {
            if ($request->hasFile('foto')) {
                $folderPath = "public/unggah/staff/";
                $request->file('foto')->storeAs($folderPath, $foto);
            }
            return redirect()->back()->with('success', 'Profile updated successfully');
        } else {
            return redirect()->back()->with('error', 'Profile updated failed');
        }
    }

    public function indexAdmin(Request $request)
    {
        $title = "Data staff";

        $departemen = Departemen::get();

        $query = staff::join('departemen as d', 'staff.departemen_id', '=', 'd.id')->select('staff.*', 'd.kode')->orderBy('d.kode', 'asc')->orderBy('staff.nama_lengkap', 'asc');
        if ($request->nama_staff) {
            $query->where('staff.nama_lengkap', 'like', '%'.$request->nama_staff.'%');
        }
        if ($request->kode_departemen) {
            $query->where('d.kode', 'like', '%'.$request->kode_departemen.'%');
        }
        $staff = $query->paginate(10);

        return view('admin.staff.index', compact('title', 'staff', 'departemen'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nik' => 'required|unique:staff,nik',
            'departemen_id' => 'required',
            'nama_lengkap' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'jabatan' => 'required|string|max:255',
            'telepon' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:staff,email',
            'password' => 'required',
        ]);
        $data['password'] = Hash::make($data['password']);
        if ($request->hasFile('foto')) {
            $foto = $request->nik . "." . $request->file('foto')->getClientOriginalExtension();
        }

        $create = staff::create($data);

        if ($create) {
            if ($request->hasFile('foto')) {
                $folderPath = "public/unggah/staff/";
                $request->file('foto')->storeAs($folderPath, $foto);
            }
            return to_route('admin.staff')->with('success', 'Data staff berhasil disimpan');
        } else {
            return to_route('admin.staff')->with('error', 'Data staff gagal disimpan');
        }
    }

    public function edit(Request $request)
    {
        $data = staff::where('nik', $request->nik)->first();
        return $data;
    }

    public function updateAdmin(Request $request)
    {
        $staff = staff::where('nik', $request->nik_lama)->first();
        $data = $request->validate([
            'nik' => ['required', Rule::unique('staff')->ignore($staff)],
            'departemen_id' => 'required',
            'nama_lengkap' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'jabatan' => 'required|string|max:255',
            'telepon' => 'required|string|max:15',
            'email' => ['required', 'email', Rule::unique('staff')->ignore($staff)],
        ]);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->nik . "." . $request->file('foto')->getClientOriginalExtension();
        }

        $update = staff::where('nik', $request->nik_lama)->update($data);

        if ($update) {
            if ($request->hasFile('foto')) {
                $folderPath = "public/unggah/staff/";
                $request->file('foto')->storeAs($folderPath, $data['foto']);
            }
            return to_route('admin.staff')->with('success', 'Data staff berhasil diperbarui');
        } else {
            return to_route('admin.staff')->with('error', 'Data staff gagal diperbarui');
        }
    }

    public function delete(Request $request)
    {
        $data = staff::where('nik', $request->nik)->first();
        $delete = staff::where('nik', $request->nik)->delete();
        if ($delete && $data->foto) {
            $folderPath = "public/unggah/staff/";
            Storage::delete($folderPath . $data->foto);
        }

        if ($delete) {
            return response()->json(['success' => true, 'message' => 'Data staff Berhasil dihapus']);
        } else {
            return response()->json(['success' => false, 'message' => 'Data staff Gagal dihapus']);
        }
    }
}
