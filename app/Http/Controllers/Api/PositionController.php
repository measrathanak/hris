<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        return Position::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:positions',
            'name' => 'required',
            'department_id' => 'nullable',
            'description' => 'nullable',
            'status' => 'nullable',
        ]);

        return Position::create($data);
    }

    public function show($id)
    {
        return Position::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $position = Position::findOrFail($id);
        $position->update($request->all());

        return $position;
    }

    public function destroy($id)
    {
        Position::findOrFail($id)->delete();

        return response()->json(['message' => 'Position deleted']);
    }
}

