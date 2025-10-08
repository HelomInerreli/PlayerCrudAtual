<?php

namespace App\Http\Controllers;

use App\Player;
use Illuminate\Http\Request;
use App\Exports\PlayersExport;
use App\Imports\PlayersImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $players = Player::paginate(10);
        return view('pages.players.index',['players' => $players]);
    }

    public function export()
    {
        // $players = Player::all();

        return Excel::download(new PlayersExport(), 'playersExport.xlsx');

    }

public function import() 
{
    $file = request()->file('file');
    
    // // Check if file was uploaded
    // if (!$file) {
    //     return redirect('players')->with('error', 'Nenhum arquivo foi selecionado para importação.');
    // }

    // // Check if file upload was successful
    // if (!$file->isValid()) {
    //     return redirect('players')->with('error', 'Erro no upload do arquivo. Tente novamente.');
    // }
    
    // // Validate file extension
    // $allowedExtensions = ['xlsx', 'xls', 'csv'];
    // $extension = $file->getClientOriginalExtension();
    
    // if (!in_array(strtolower($extension), $allowedExtensions)) {
    //     return redirect('players')->with('error', 'Formato de arquivo não suportado. Use apenas: xlsx, xls ou csv');
    // }

    // // Validate file size (optional - max 10MB)
    // if ($file->getSize() > 10485760) { // 10MB in bytes
    //     return redirect('players')->with('error', 'Arquivo muito grande. Tamanho máximo: 10MB');
    // }

    try {
        Excel::import(new PlayersImport, $file);
        return redirect('players')->with('status', 'File imported successfully!');
    } catch (\Exception $e) {
        return redirect('players')->with('error', 'Error importing file: ' . $e->getMessage());
    }
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.players.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'address' => 'nullable',
            'description' => 'nullable',
            'retired' => 'boolean',
            'image' => 'required',
            // 'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        // Player::create(
        //     [
        //         'name' => $request->name
        //     ]
        // );
        $player = new Player;
        $player->name = $request->name;
        $player->address = $request->address;
        $player->description = $request->description;
        $player->retired = $request->retired ? 1 : 0;
        $player->save();

        if ($request->file('image')) {
            $imagePath = $request->file('image');
            $imageName = $player->id . '_' .time().'_'.$imagePath->getClientOriginalName();
            $path = $request->file('image')->storeAs('images/players/'.$player->id, $imageName, 'public');
            $player->image = $path;
        }
        $player->save();

        return redirect('players')->with('status', 'Item created successfully! User ID: '.$player->id);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Player  $player
     * @return \Illuminate\Http\Response
     */
    public function show(Player $player)
    {
        return view('pages.players.show', ['player' => $player]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Player  $player
     * @return \Illuminate\Http\Response
     */
    public function edit(Player $player)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Player  $player
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Player $player)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Player  $player
     * @return \Illuminate\Http\Response
     */
    public function destroy(Player $player)
    {
        Storage::delete('public/'.$player->image);
        Player::destroy($player->id);
        return redirect('players')->with('status', 'Item deleted successfully! User ID: '.$player->id);
    }
}
