<?php

namespace App\Http\Controllers;

use App\Http\Requests\Schedule\ScheduleStoreRequest;
use App\Http\Resources\Schedule\ScheduleIndexResource;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use function Symfony\Component\Clock\now;

class ScheduleController extends Controller
{
    public function index(Request $request) {
        $validator = Validator::make($request->query(), [
            'page' => 'nullable|min:0|integer',
            'size' => 'nullable|min:1|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid field',
                'errors' => $validator->errors()
            ], 400);
        }

        $page = $request->query('page', 0);
        $size = $request->query('size', 10);
        
        $schedules = Schedule::with('doctor', 'department')->offset($page * $size)->limit($size)->get();

        return response()->json([
            'page' => $page,
            'size' => $size,
            'schedules' => ScheduleIndexResource::collection($schedules)
        ], 200);
    }

    public function store(ScheduleStoreRequest $request)
    {
        $validated = $request->validated();

        Schedule::create([
            'doctor_id' => $validated['doctorID'],
            'department_id' => $validated['departmentID'],
            'schedule_date' => $validated['date'],
            'schedule_start' => $validated['startTime'],
            'schedule_end' => $validated['endTime'],
        ]);
        
        return response()->json([
            'messages' => 'Schedule created'
        ]);
    }

    public function update(ScheduleStoreRequest $request, $id) {
        $validated = $request->validated();

        $schedule = Schedule::where('schedule_id', $id)->first();

        if (!$schedule) {
            return response()->json([
                'message' => 'Schedule not found'
            ], 404);
        }

        $schedule->update([
            'doctor_id' => $validated['doctorID'],
            'department_id' => $validated['departmentID'],
            'schedule_date' => $validated['date'],
            'schedule_start' => $validated['startTime'],
            'schedule_end' => $validated['endTime'],
        ]);

        return response()->json([
            'message' => 'Schedule modified'
        ]);
    }

    public function destroy($id) {
        $checkAlready = Schedule::where('schedule_id', $id)->first();

        if (!$checkAlready) {
            return response()->json([
                'message' => 'Schedule not found'
            ], 404);
        }

        $scheduleDate = Carbon::parse($checkAlready->schedule_date);

        if ($scheduleDate->greaterThanOrEqualTo(now())) {
            return response()->json([
                'message' => 'Schedule cannot deleted'
            ], 422);
        }

        $checkAlready->delete();

        return response()->json(['now' => now()], 204);
    }
}
