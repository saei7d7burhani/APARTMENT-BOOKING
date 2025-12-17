<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApartmentResource;
use App\Models\Apartment;
use Illuminate\Http\Request;

class ApartmentController extends Controller
{
    /**
     * Display a listing of the Apartments.
     */
    public function index()
    {

        $Apartments = ApartmentResource::collection(Apartment::all());     
        return response()->json($Apartments);
    }
}