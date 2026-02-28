<?php

namespace App\Http\Controllers;
use App\Models\Room;
use Illuminate\Http\Request;
use Storage;
class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('category')
        ->where('user_id', auth()->id());

        if($request->filter === 'trashed'){
            $query->onlyTrashed();
        }elseif($request->filter === 'all'){
            $query->withTrashed();
        }
        $rooms = $query->latest()->get();
        return response()->json([
            'rooms' => $rooms
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'price' => 'required|numeric',
            'description' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id'
        ]);
        

        $room = Room::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'user_id' => auth()->id(),
        ]);
        return response()->json([
            'message' => 'room created success',
            'room' => $room
        ]);
    }

    public function update(Request $request, Room $room)
    {
        if($room->user_id !== auth()->id()){
            return response()->json(['message' => 'Unauthorized']);
        }

        $request->validate([
            'name' => 'required|string|max:50',
            'price' => 'required|numeric',
            'description' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $room->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'category_id' => $request->category_id,
        ]);

        return response()->json([
            'message' => 'room updated success',
            'room' => $room
        ]);
    }

    public function destroy(Room $room)
    {
        if($room->user_id !== auth()->id()){
            return response()->json(['message' => 'Unauthorized']);
        }
        
        $room->delete();
        return response()->json([
            'message' => 'room deleted success'
        ]);
    }

    public function restore($room_id)
    {
        $room = Room::onlyTrashed()
        ->where('user_id', auth()->id())
        ->findOrFail($room_id);

        $room->restore();
        return response()->json([
            'message' => 'room restored success'
        ]);
    }

    public function forceDelete($room_id)
    {
        $room = Room::onlyTrashed()
        ->where('user_id', auth()->id())
        ->findOrFail($room_id);

        $room->forceDelete();
        return response()->json([
            'message' => 'room deleted permanently'
        ]);
    }

}
