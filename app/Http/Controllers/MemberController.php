<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::all();
        return view('member_index', compact('members'));
    }

    // Fungsi update untuk Web (Redirect)
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        
        // Update data berdasarkan input dari modal
        $member->update([
            'name' => $request->name,
            'telephone' => $request->telephone,
            'points' => $request->points,
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Data member berhasil diupdate');
    }

    // Fungsi destroy untuk Web (Redirect)
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->back()->with('success', 'Member berhasil dihapus');
    }
}