<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Http\Requests\StoreLeaveRequestRequest;
use App\Http\Requests\UpdateLeaveRequestRequest;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $leaveRequests = LeaveRequest::all();

        return response()->json([
            'message' => 'Data pengajuan cuti berhasil diambil',
            'data' => $leaveRequests
        ], 200);
    }

    public function store(StoreLeaveRequestRequest $request)
    {
        $leaveRequest = LeaveRequest::create($request->validated());

        return response()->json([
            'message' => 'Pengajuan cuti berhasil ditambahkan',
            'data' => $leaveRequest
        ], 201);
    }

    public function show($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        return response()->json([
            'message' => 'Data pengajuan cuti berhasil ditemukan',
            'data' => $leaveRequest
        ], 200);
    }

    public function update(UpdateLeaveRequestRequest $request, $id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveRequest->update($request->validated());

        return response()->json([
            'message' => 'Pengajuan cuti berhasil diperbarui',
            'data' => $leaveRequest
        ], 200);
    }

    public function destroy($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveRequest->delete();

        return response()->json([
            'message' => 'Pengajuan cuti berhasil dihapus'
        ], 200);
    }
}