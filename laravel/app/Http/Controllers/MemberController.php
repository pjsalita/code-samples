<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberStoreRequest;
use App\Models\Dialog;
use App\Models\Member;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = Member::query()
            ->orderBy($request->get('order_by', 'first_name'), $request->get('order_direction', 'ASC'))
            ->filter($request->only('search'))
            ->paginate($request->get('per_page'))
            ->withQueryString()
            ->through(fn($item) => [
                'id' => $item->id,
                'first_name' => $item->first_name,
                'last_name' => $item->last_name,
                'email' => $item->email,
            ]);

        return Inertia::render('Members/Index', [
            'filters' => $request->all('search'),
            'data' => $data,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MemberStoreRequest $request)
    {
        $member = Member::create([
            'first_name' => $request->get('first_name'),
            'middle_name' => $request->get('middle_name'),
            'last_name' => $request->get('last_name'),
            'email' => $request->get('email'),
        ]);

        return to_route('members.show.info', $member);
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        return to_route('members.show.info', $member);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $member->update($request->only([
            'salutation',
            'first_name',
            'middle_name',
            'last_name',
            'suffix',
            'position',
            'company',
            'website',
            'product_service',
            'notes',
        ]));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        $member->delete();

        return to_route('members.index');
    }

    public function info(Member $member, Request $request)
    {
        return Inertia::render('Members/Info', [
            'data' => Inertia::always($member),
        ]);
    }

    public function attendance(Member $member, Request $request)
    {
        return Inertia::render('Members/Attendance', [
            'data' => Inertia::always($member),
        ]);
    }

    public function bio(Member $member, Request $request)
    {
        return Inertia::render('Members/Bio', [
            'data' => Inertia::always($member),
        ]);
    }

    public function membership(Member $member, Request $request)
    {
        return Inertia::render('Members/Membership', [
            'data' => Inertia::always($member),
        ]);
    }

    public function prospect(Member $member, Request $request)
    {
        return Inertia::render('Members/Prospect', [
            'data' => Inertia::always($member),
        ]);
    }

    public function email(Member $member, Request $request)
    {
        return Inertia::render('Members/Email', [
            'data' => Inertia::always($member),
        ]);
    }

    public function dialog(Member $member, Request $request)
    {
        $data = Dialog::query()
            ->where('member_id', $member->id)
            ->orderBy($request->get('order_by', 'date'), $request->get('order_direction', 'ASC'))
            // ->filter($request->only('search'))
            ->paginate($request->get('per_page'))
            ->withQueryString()
            ->through(fn($item) => [
                'id' => $item->id,
                'member_id' => $item->member_id,
                'type' => $item->type,
                'date' => $item->date,
                'edited_by' => $item->edited_by,
                'follow_up_date' => $item->follow_up_date,
                'followed_up_by' => $item->followed_up_by,
                'goal' => $item->goal,
                'discussion' => $item->discussion,
            ]);

        return Inertia::render('Members/Dialog', [
            'member' => Inertia::always($member),
            'data' => Inertia::always($data),
        ]);
    }

    public function notes(Member $member, Request $request)
    {
        return Inertia::render('Members/Notes', [
            'data' => Inertia::always($member),
        ]);
    }

    public function checklist(Member $member, Request $request)
    {
        return Inertia::render('Members/Checklist', [
            'data' => Inertia::always($member),
        ]);
    }
}
