<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with('room')
        ->where('user_id', auth()->id());
        if($request->filter === 'trashed'){
            $query->onlyTrashed();
        }elseif($request->filter === 'all'){
            $query->withTrashed();
        }

        $clients = $query->latest()->get();
        return response()->json([
            'clients' => $clients
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:50',
            'address' => 'required|string|max:100',
            'room_id' => 'required|exists:rooms,id'
        ]);
        $client = Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'room_id' => $request->room_id,
            'user_id' => auth()->id(),
        ]);
        return response()->json([
            'message' => 'client created success',
            'client' => $client
        ]);
    }

    public function update(Request $request, Client $client)
    {
        if($client->user_id !== auth()->id()){
            return response()->json(['message' => 'Unauthorized']);
        }
        $request->validate([
             'name' => 'required|string|max:100',
            'email' => 'required|email|max:50',
            'address' => 'required|string|max:100',
            'room_id' => 'required|exists:rooms,id',
        ]);
        $client->update([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'room_id' => $request->room_id,
        ]);
        return response()->json([
            'message' => 'client updated success',
            'client' => $client
        ]);
    }

    public function destroy(Client $client)
    {
        if($client->user_id !== auth()->id()){
            return response()->json(['message' => 'Unauthorized']);
        }

        $client->delete();
        return response()->json([
            'message' => 'client deleted success'
        ]);
    }

    public function restore($client_id)
    {
        $client = Client::onlyTrashed()
        ->where('user_id', auth()->id())
        ->findOrFail($client_id);

        $client->restore();
        return response()->json([
            'message' => 'client restored success'
        ]);
    }

    public function forceDelete($client_id)
    {
        $client = Client::onlyTrashed()
        ->where('user_id', auth()->id())
        ->findOrFail($client_id);

        $client->forceDelete();
        return response()->json([
            'message' => 'client deleted permanently'
        ]);
    }
}
