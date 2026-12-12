<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreInquiryRequest;
use App\Services\InquiryService;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\JsonResponse;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request, InquiryService $inquiries, WhatsAppNotificationService $whatsapp): JsonResponse
    {
        if ($request->looksAutomated()) {
            return response()->json(['message' => 'Submission rejected. Please try again or contact us on WhatsApp.'], 422);
        }

        $inquiry = $inquiries->submit(
            $request->inquiryData(),
            $request->requisitionFile(),
            ['ip' => $request->ip(), 'user_agent' => $request->userAgent()],
        );

        // Echo back only what the client already submitted, plus the ticket and WhatsApp link.
        return response()->json(['data' => [
            'ticket_id' => $inquiry->ticket_id,
            'status' => $inquiry->status->label(),
            'urgency' => $inquiry->urgency->label(),
            'kind' => $inquiry->kindLabel(),
            'vessel_name' => $inquiry->vessel_name,
            'port_of_call' => $inquiry->port_of_call,
            'whatsapp_url' => $whatsapp->clientRfqLink($inquiry),
        ]], 201);
    }
}
