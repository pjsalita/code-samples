<?php

namespace App\Http\Controllers;

use App\Models\Dialog;
use Illuminate\Http\Request;
use App\Http\Requests\DialogStoreRequest;

class DialogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DialogStoreRequest $request)
    {
        $dialog = Dialog::create([
            'member_id' => $request->get('member_id'),
            'type' => $request->get('type'),
            'date' => $request->get('date'),
            'edited_by' => $request->get('edited_by'),
            'follow_up_date' => $request->get('follow_up_date'),
            'followed_up_by' => $request->get('followed_up_by'),
            'goal' => $request->get('goal'),
            'discussion' => $request->get('discussion'),
        ]);

        return to_route('members.show.dialog', $request->get('member_id'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Dialog $dialog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dialog $dialog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dialog $dialog)
    {
        $dialog->update($request->only([
            'member_id',
            'type',
            'date',
            'edited_by',
            'follow_up_date',
            'followed_up_by',
            'goal',
            'discussion',
        ]));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dialog $dialog)
    {
        $dialog->delete();
    
        return back();
    }
}
