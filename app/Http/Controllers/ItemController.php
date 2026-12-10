<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // The "Item $item" parameters use route model binding: Laravel finds the item
    // by the id in the URL and answers 404 by itself when it does not exist.

    // GET /api/items
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::orderBy('id')->get()]);
    }

    // POST /api/items
    public function store(Request $request): JsonResponse
    {
        $item = Item::create($this->validateItem($request));

        return response()->json(['data' => $item], 201);
    }

    // GET /api/items/{item}
    public function show(Item $item): JsonResponse
    {
        return response()->json(['data' => $item]);
    }

    // PUT /api/items/{item}
    public function update(Request $request, Item $item): JsonResponse
    {
        $item->update($this->validateItem($request));

        return response()->json(['data' => $item]);
    }

    // DELETE /api/items/{item}
    public function destroy(Item $item): JsonResponse
    {
        $item->delete();

        return response()->json(['message' => 'Item deleted']);
    }

    // Shared by store and update. When a rule fails, Laravel answers 422 with the errors.
    private function validateItem(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]);
    }
}
