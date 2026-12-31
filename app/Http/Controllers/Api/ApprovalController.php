<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Approval;
use App\Http\Requests\StoreApprovalRequest;
use App\Http\Requests\UpdateApprovalRequest;

class ApprovalController extends Controller
{
    public function index()
    {
        $approvals = Approval::all();

        return response()->json([
            'message' => 'Data persetujuan berhasil diambil',
            'data' => $approvals
        ], 200);
    }

    public function store(StoreApprovalRequest $request)
    {
        $approval = Approval::create($request->validated());

        return response()->json([
            'message' => 'Persetujuan berhasil ditambahkan',
            'data' => $approval
        ], 201);
    }

    public function show($id)
    {
        $approval = Approval::findOrFail($id);

        return response()->json([
            'message' => 'Data persetujuan berhasil ditemukan',
            'data' => $approval
        ], 200);
    }

    public function update(UpdateApprovalRequest $request, $id)
    {
        $approval = Approval::findOrFail($id);
        $approval->update($request->validated());

        return response()->json([
            'message' => 'Persetujuan berhasil diperbarui',
            'data' => $approval
        ], 200);
    }

    public function destroy($id)
    {
        $approval = Approval::findOrFail($id);
        $approval->delete();

        return response()->json([
            'message' => 'Persetujuan berhasil dihapus'
        ], 200);
    }
}