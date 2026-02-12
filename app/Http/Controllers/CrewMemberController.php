<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCrewMemberRequest;
use App\Http\Resources\CrewMemberResource;
use App\Models\CrewMember;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CrewMemberController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return CrewMemberResource::collection(CrewMember::all());
    }

    public function store(StoreCrewMemberRequest $request): CrewMemberResource
    {
        $crewMember = CrewMember::create($request->validated());

        return new CrewMemberResource($crewMember);
    }
}
