<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Http\Requests\StoreHolidayRequest;
use App\Http\Requests\UpdateHolidayRequest;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::all();

        return response()->json([
            'message' => 'Data hari libur berhasil diambil',
            'data' => $holidays
        ], 200);
    }

    public function store(StoreHolidayRequest $request)
    {
        $holiday = Holiday::create($request->validated());

        return response()->json([
            'message' => 'Hari libur berhasil ditambahkan',
            'data' => $holiday
        ], 201);
    }

    public function show($id)
    {
        $holiday = Holiday::findOrFail($id);

        return response()->json([
            'message' => 'Data hari libur berhasil ditemukan',
            'data' => $holiday
        ], 200);
    }

    public function update(UpdateHolidayRequest $request, $id)
    {
        $holiday = Holiday::findOrFail($id);
        $holiday->update($request->validated());

        return response()->json([
            'message' => 'Hari libur berhasil diperbarui',
            'data' => $holiday
        ], 200);
    }

    public function destroy($id)
    {
        $holiday = Holiday::findOrFail($id);
        $holiday->delete();

        return response()->json([
            'message' => 'Hari libur berhasil dihapus'
        ], 200);
    }
}