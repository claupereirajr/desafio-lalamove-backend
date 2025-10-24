<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     * Url path: /orders?page=:page&limit=:limit
     * Response: Header: HTTP 200 Body:
     * [
     * {
     * "id": <order_id>,
     * "distance": <total_distance>,
     * "status": <ORDER_STATUS>
     * },
     * ...
     * ]
     */
    public function index(Request $request)
    {
        $page = $request->page ?? 1;
        $limit = $request->limit ?? 10;
        $orders = Order::skip(($page - 1) * $limit)->take($limit)->get();
        $response = [];
        foreach ($orders as $order) {
            $response[] = [
                "id" => $order->id,
                "distance" => $order->distance,
                "status" => $order->status
            ];
        }
        return response()->json($response, 200);
    }

    /**
     * Store a newly created resource in storage.
     * OrderRequest $request
     * Response {
     * "id": <order_id>,
     * "distance": <total_distance> in meters,
     * "status": "UNASSIGNED"
     * }
     */
    public function store(OrderRequest $request)
    {
        $data = $request->validated();
        $data['distance'] = (int) $this->getDistanceInMetersByMetricSystem($data['origin'][0], $data['origin'][1], $data['destination'][0], $data['destination'][1]);
        $order = Order::create($data);
        return response()->json([
            "id" => $order->id,
            "distance" => $order->distance,
            "status" => "UNASSIGNED"
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     * must be taken by a driver
     * validate the status only to accept "TAKEN"
     * Request body {
     * "status": "TAKEN"
     * }
     */
    public function update(Request $request, string $id)
    {
        if ($request->status != 'TAKEN') {
            return response()->json([
                "erro" => "Invalid status"
            ], 400);
        }
        $order = Order::find($id);
        if ($order) {
            if ($order->status == 'UNASSIGNED') {
                $order->status = $request->status;
                $order->save();
                return response()->json([
                    "status" => "SUCCESS"
                ], 200);
            } else {
                return response()->json([
                    "error" => "Order already taken"
                ], 400);
            }
        } else {
            return response()->json([
                "error" => "Order not found"
            ], 404);
        }
    }

    private function getDistanceInMetersByMetricSystem($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        $unit = strtoupper('K');
        if ($unit == "K") {
            return ($miles * 1.609344) * 1000;
        } else if ($unit == "N") {
            return ($miles * 0.8684) * 1000;
        } else {
            return $miles * 1000;
        }
    }
}
