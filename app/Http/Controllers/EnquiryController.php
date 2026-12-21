<?php

namespace App\Http\Controllers;

use App\Actions\CreateEnquiry;
use App\Http\Requests\StoreEnquiryRequest;
use Illuminate\Http\JsonResponse;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request, CreateEnquiry $create): JsonResponse
    {
        $enquiry = $create($request->validated(), $request);

        $request->session()->put('last_enquiry_id', $enquiry->id);

        return response()->json([
            'reference' => $enquiry->reference,
            'name' => $enquiry->name,
            'whatsapp_url' => wa_link('quote-form', $enquiry->service?->slug),
        ]);
    }
}
