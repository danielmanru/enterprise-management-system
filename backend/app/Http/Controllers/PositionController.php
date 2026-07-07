<?php

namespace App\Http\Controllers;

use App\Http\Requests\Postion\StorePositionRequest;
use App\Http\Requests\Postion\UpdatePositionRequest;
use App\Http\Resources\PositionResource;
use App\Models\Department;
use App\Models\Position;
use Exception;

class PositionController extends Controller
{
    public function storePosition(StorePositionRequest $request, Department $department)
    {
        try {
            $data = $request->validated();
            $position = $department->positions()->create($data);

            return response()->json([
                'success' => true,
                'message' => 'Position stored successfully',
                'data' => new PositionResource($position),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getPositionById(Position $position)
    {
        try {
            $position->load([
                'department.branch.company',
                'department.company',
                'department.mainDepartment',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully get position data',
                'data' => new PositionResource($position),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getPositionDepartment(Position $position)
    {
        try {
            $position->load('department');

            return response()->json([
                'success' => true,
                'message' => "Successfully position's department",
                'data' => new PositionResource($position),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getPositionEmployees(Position $position)
    {
        try {
            $position->load('employees');

            return response()->json([
                'success' => true,
                'message' => "Success get position's employees",
                'data' => new PositionResource($position),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updatePosition(UpdatePositionRequest $request, Position $position)
    {
        try {
            $data = $request->validated();
            $position->update($data);
            $position->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Success update position data',
                'data' => new PositionResource($position),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deletePosition(Position $position)
    {
        try {
            $position->delete();

            return response()->json([
                'success' => true,
                'message' => 'Position deleted successfully',
                'data' => null,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
