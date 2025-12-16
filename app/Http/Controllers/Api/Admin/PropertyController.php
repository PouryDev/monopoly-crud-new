<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $properties = Property::query();
        if ($request->exists('name')) {
            $properties = $properties->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->exists('colorGroup')) {
            $properties = $properties->where('color_group', 'like', '%' . $request->colorGroup . '%');
        }

        $sort = $request->exists('sort') ? $request->sort : 'updated_at';
        $order = $request->exists('order') ? $request->order : 'desc';
        $perPage = $request->exists('perPage') ? $request->perPage : 10;

        $properties = $properties->orderBy($sort, $order)->paginate($perPage)->withQueryString();
        return $this->paginationResponse(
            PropertyResource::collection($properties)->toArray($request),
            $properties->total(),
            $perPage,
            $properties->currentPage(),
            $properties->lastPage(),
        );
    }

    public function show(int $id): JsonResponse
    {
        $property = Property::find($id);
        if (empty($property)) {
            return $this->notFoundResponse();
        }

        return $this->successResponse('Property found', [
            'property' => new PropertyResource($property),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = validator($request->all(), [
            'name' => 'required|string|max:255',
            'colorGroup' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'rent' => 'required|integer|min:0',
            'housePrice' => 'required|integer|min:0',
            'hotelPrice' => 'required|integer|min:0',
            'mortgageValue' => 'required|integer|min:0',
            'rentPerHouse' => 'required|integer|min:0',
            'monopolyRent' => 'required|integer|min:0',
            'hotelRent' => 'required|integer|min:0',
        ]);
        if ($validator->fails()) {
            return $this->validationResponse($validator->errors()->toArray());
        }

        $property = Property::create([
            'name' => $request->name,
            'color_group' => $request->colorGroup,
            'price' => $request->price,
            'rent' => $request->rent,
            'house_price' => $request->housePrice,
            'hotel_price' => $request->hotelPrice,
            'mortgage_value' => $request->mortgageValue,
            'user_id' => $user->id,
            'rent_per_house' => $request->rentPerHouse,
            'monopoly_rent' => $request->monopolyRent,
            'hotel_rent' => $request->hotelRent,
        ]);
        if (empty($property)) {
            return $this->errorResponse('internal server error');
        }

        return $this->successResponse('Property created successfully', [
            'property' => new PropertyResource($property),
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $property = Property::find($id);
        if (empty($property)) {
            return $this->notFoundResponse();
        }

        $validator = validator($request->all(), [
            'name' => 'required|string|max:255',
            'colorGroup' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'rent' => 'required|integer|min:0',
            'housePrice' => 'required|integer|min:0',
            'hotelPrice' => 'required|integer|min:0',
            'mortgageValue' => 'required|integer|min:0',
            'rentPerHouse' => 'required|integer|min:0',
            'monopolyRent' => 'required|integer|min:0',
            'hotelRent' => 'required|integer|min:0',
        ]);
        if ($validator->fails()) {
            return $this->validationResponse($validator->errors()->toArray());
        }

        $property->update([
            'name' => $request->name,
            'color_group' => $request->colorGroup,
            'price' => $request->price,
            'rent' => $request->rent,
            'house_price' => $request->housePrice,
            'hotel_price' => $request->hotelPrice,
            'mortgage_value' => $request->mortgageValue,
            'user_id' => $user->id,
            'rent_per_house' => $request->rentPerHouse,
            'monopoly_rent' => $request->monopolyRent,
            'hotel_rent' => $request->hotelRent,
        ]);

        return $this->successResponse('Updated successfully');
    }
}
