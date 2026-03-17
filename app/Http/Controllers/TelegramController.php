<?php

namespace App\Http\Controllers;

use App\Models\ProductType;
use App\Models\TelegramLog;
use Illuminate\Http\Request;
use \Illuminate\Support\Facades\DB;

class TelegramController extends Controller
{
    public function log(Request $request)
    {
        $validated = $request->validate([
            'username' => ['nullable', 'string', 'max:255'],
            'full_name' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
        ]);

        TelegramLog::create($validated);

        return response()->json([
            'status' => 'saved'
        ]);
    }

    public function productTypes()
    {
        $productTypes = ProductType::query()
            ->with('latestProduct')
            ->orderBy('name')
            ->get()
            ->map(function (ProductType $type) {
                return [
                    'name' => $type->name,
                    'price' => $type->latestProduct?->price,
                ];
            })
            ->values();
        return response()->json([
            'product_types' => $productTypes,
        ]);
    }
    public function storeBuyOrder(Request $request)
    {
        DB::table('telegram_orders')->insert([
            'telegram_user_id' => $request->telegram_user_id,
            'username' => $request->username,
            'full_name' => $request->full_name,
            'item' => $request->item,
            'command' => $request->command,
            'chat_id' => $request->chat_id,
            'message_id' => $request->message_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'saved']);
    }
}
