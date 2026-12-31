<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveBalance;
use App\Http\Requests\StoreLeaveBalanceRequest;
use App\Http\Requests\UpdateLeaveBalanceRequest;

class LeaveBalanceController extends Controller
{
    // Menampilkan semua data jatah cuti
    public function index()
    {
        $leaveBalances = LeaveBalance::all();

        return response()->json([
            'message' => 'Data jatah cuti berhasil diambil',
            'data' => $leaveBalances
        ], 200);
    }

    // Menambahkan data jatah cuti
    public function store(StoreLeaveBalanceRequest $request)
    {
        $leaveBalance = LeaveBalance::create($request->validated());

        return response()->json([
            'message' => 'Jatah cuti berhasil ditambahkan',
            'data' => $leaveBalance
        ], 201);
    }

    // Menampilkan detail jatah cuti
    public function show($id)
    {
        $leaveBalance = LeaveBalance::findOrFail($id);

        return response()->json([
            'message' => 'Data jatah cuti berhasil ditemukan',
            'data' => $leaveBalance
        ], 200);
    }

    // Memperbarui data jatah cuti
    public function update(UpdateLeaveBalanceRequest $request, $id)
    {
        $leaveBalance = LeaveBalance::findOrFail($id);
        $leaveBalance->update($request->validated());

        return response()->json([
            'message' => 'Jatah cuti berhasil diperbarui',
            'data' => $leaveBalance
        ], 200);
    }

    // Menghapus data jatah cuti
    public function destroy($id)
    {
        $leaveBalance = LeaveBalance::findOrFail($id);
        $leaveBalance->delete();

        return response()->json([
            'message' => 'Jatah cuti berhasil dihapus'
        ], 200);
    }
}