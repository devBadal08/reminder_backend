<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reminder;

class ReminderController extends Controller
{
    public function store(Request $request)
    {
        $reminder = Reminder::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'reminder_datetime' => $request->reminder_datetime,
            'table_data' => $request->table_data,
            'attachment_path' => $request->attachment_paths,
            'alarm_id' => $request->alarm_id,
        ]);

        return response()->json([
            'success' => true,
            'reminder' => $reminder
        ]);
    }

    public function index()
    {
        $reminders = Reminder::where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'reminders' => $reminders
        ]);
    }

    public function destroy($id)
    {
        $reminder = Reminder::find($id);

        if (!$reminder) {
            return response()->json([
                'success' => false,
                'message' => 'Reminder not found'
            ], 404);
        }

        $reminder->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reminder deleted successfully'
        ]);
    }

    public function show($id)
    {
        $reminder = Reminder::find($id);

        if (!$reminder) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($reminder);
    }

    public function findByAlarm($alarmId)
    {
        $reminder = Reminder::where('alarm_id', $alarmId)->first();

        if (!$reminder) {
            return response()->json([
                'message' => 'Reminder not found'
            ], 404);
        }

        return response()->json($reminder);
    }
}
