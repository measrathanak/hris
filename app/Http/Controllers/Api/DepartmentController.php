<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        return Department::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:departments',
            'name' => 'required',
            'parent_id' => 'nullable',
            'description' => 'nullable',
            'status' => 'nullable',
        ]);

        return Department::create($data);
    }

    public function show($id)
    {
        return Department::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        $department->update($request->all());

        return $department;
    }

    public function destroy($id)
    {
        Department::findOrFail($id)->delete();

        return response()->json(['message' => 'Department deleted']);
    }

    public function tree()
{
    $departments = Department::all();

    return $this->buildTree($departments);
}

    private function buildTree($items, $parentId = null)
    {
        $branch = [];

        foreach ($items as $item) {
            if (($item->parent_id ?? null) == $parentId) {
                $children = $this->buildTree($items, (string)$item->_id);
                if ($children) {
                    $item->children = $children;
                }
                $branch[] = $item;
            }
        }

        return $branch;
    }

}
