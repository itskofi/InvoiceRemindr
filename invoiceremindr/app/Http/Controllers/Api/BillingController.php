<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BillingController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService,
        protected StripeService $stripeService
    ) {
    }

    /**
     * Get payment history
     */
    public function history(Request $request): JsonResponse
    {
        $user = $request->user();
        $limit = $request->get('limit', 10);

        $payments = $this->paymentService->getPaymentHistory($user, $limit);

        return response()->json([
            'data' => $payments,
        ]);
    }

    /**
     * Get upcoming invoice
     */
    public function upcoming(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->stripe_customer_id) {
            return response()->json([
                'invoice' => null,
            ]);
        }

        try {
            $invoice = $this->stripeService->getUpcomingInvoice($user->stripe_customer_id);

            return response()->json([
                'invoice' => [
                    'amount_due' => $invoice->amount_due / 100,
                    'currency' => strtoupper($invoice->currency),
                    'period_start' => $invoice->period_start,
                    'period_end' => $invoice->period_end,
                    'lines' => array_map(function ($line) {
                        return [
                            'description' => $line->description,
                            'amount' => $line->amount / 100,
                            'currency' => strtoupper($line->currency),
                        ];
                    }, $invoice->lines->data),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'invoice' => null,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Generate customer portal session URL
     */
    public function portal(Request $request): JsonResponse
    {
        $request->validate([
            'return_url' => 'required|url',
        ]);

        $user = $request->user();

        if (!$user->stripe_customer_id) {
            return response()->json([
                'message' => 'Customer not found.',
            ], 404);
        }

        try {
            $url = $this->stripeService->createPortalSession(
                $user->stripe_customer_id,
                $request->return_url
            );

            return response()->json([
                'url' => $url,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create portal session.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}


