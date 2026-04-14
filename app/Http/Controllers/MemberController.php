<?php

namespace App\Http\Controllers;

use App\Models\TrMember;
use Illuminate\Http\Request;

class TrMemberController extends Controller
{
    public function index()
    {
        return TrMember::all();
    }

    public function store(Request $request)
    {
        return TrMember::create($request->all());
    }

    public function show($id)
    {
        return TrMember::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $member = TrMember::findOrFail($id);
        $member->update($request->all());
        return $member;
    }

    public function destroy($id)
    {
        return TrMember::destroy($id);
    }
}