<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    use ApiResponseTrait;

    public function show()
    {
        $messageModel = Message::first();

        $messageData = [
            'title' => $messageModel->title,
            'description' => $messageModel->description,
            'image' => $messageModel->image_url,
            'created_at' => $messageModel->created_at,
            'updated_at' => $messageModel->updated_at,
        ];

        return $this->successResponse($messageData, 'تم العرض بنجاح', 200);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('messages', 'public');
        }

        $messageModel = Message::first();

        if (!$messageModel) {
            $messageModel = Message::create($validated);
            $messageText = "تم الانشاء بنجاح";
            $status = 201;
        } else {
            $messageModel->update($validated);
            $messageText = "تم التعديل بنجاح";
            $status = 200;
        }

        $messageData = [
            'title' => $messageModel->title,
            'description' => $messageModel->description,
            'image' => $messageModel->image_url,
            'created_at' => $messageModel->created_at,
            'updated_at' => $messageModel->updated_at,
        ];

        return $this->successResponse($messageData, $messageText, $status);
    }
}
