<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;

class AddressController extends Controller
{
    public function index(Request $r)
    {
        return Address::where('user_id', $r->user()->id)->latest()->get();
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'label'       => 'nullable|string|max:100',
            'recipient'   => 'required|string|max:120',
            'phone'       => 'required|string|max:30',
            'line1'       => 'required|string|max:255',
            'city'        => 'required|string|max:120',
            'province'    => 'required|string|max:120',
            'postal_code' => 'required|string|max:20',
            'is_default'  => 'boolean',
        ]);

        $data['user_id'] = $r->user()->id;

        if (!empty($data['is_default'])) {
            Address::where('user_id', $r->user()->id)->update(['is_default' => false]);
        }

        $addr = Address::create($data);
        return response()->json($addr, 201);
    }

    public function update(Request $r, Address $address)
    {
        if ($address->user_id !== $r->user()->id) {
            abort(403);
        }

        $data = $r->validate([
            'label'       => 'nullable|string|max:100',
            'recipient'   => 'sometimes|required|string|max:120',
            'phone'       => 'sometimes|required|string|max:30',
            'line1'       => 'sometimes|required|string|max:255',
            'city'        => 'sometimes|required|string|max:120',
            'province'    => 'sometimes|required|string|max:120',
            'postal_code' => 'sometimes|required|string|max:20',
            'is_default'  => 'boolean',
        ]);

        if (array_key_exists('is_default', $data) && $data['is_default']) {
            Address::where('user_id', $r->user()->id)->update(['is_default' => false]);
        }

        $address->update($data);
        return $address;
    }

    public function destroy(Request $r, Address $address)
    {
        if ($address->user_id !== $r->user()->id) {
            abort(403);
        }
        $address->delete();
        return ['message' => 'deleted'];
    }
}
