<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveType;
use App\Http\Requests\StoreLeaveTypeRequest;
use App\Http\Requests\UpdateLeaveTypeRequest;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leaveTypes = LeaveType::all();

        return response()->json([
            'message' => 'Data jenis cuti berhasil diambil',
            'data' => $leaveTypes
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeaveTypeRequest $request)
    {
        $leaveType = LeaveType::create($request->validated());

        return response()->json([
            'message' => 'Jenis cuti berhasil ditambahkan',
            'data' => $leaveType
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $leaveType = LeaveType::findOrFail($id);

        return response()->json([
            'message' => 'Data jenis cuti berhasil diambil',
            'data' => $leaveType
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLeaveTypeRequest $request, string $id)
    {
        $leaveType = LeaveType::findOrFail($id);

        $leaveType->update($request->validated());

        return response()->json([
            'message' => 'Jenis cuti berhasil diperbarui',
            'data' => $leaveType
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $leaveType = LeaveType::findOrFail($id);

        $leaveType->delete();

        return response()->json([
            'message' => 'Jenis cuti berhasil dihapus'
        ], 200);
    }
}
