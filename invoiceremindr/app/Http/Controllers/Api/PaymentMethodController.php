<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentMethodController extends Controller
{
    public function __construct(
        protected StripeService $stripeService
    ) {
    }

    /**
     * List user's payment methods
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->stripe_customer_id) {
            return response()->json([
                'data' => [],
            ]);
        }

        try {
            $paymentMethods = $this->stripeService->getPaymentMethods($user->stripe_customer_id);

            $data = array_map(function ($pm) {
                return [
                    'id' => $pm->id,
                    'type' => $pm->type,
                    'card' => $pm->card ? [
                        'brand' => $pm->card->brand,
                        'last4' => $pm->card->last4,
                        'exp_month' => $pm->card->exp_month,
                        'exp_year' => $pm->card->exp_year,
                    ] : null,
                    'created' => $pm->created,
                ];
            }, $paymentMethods);

            return response()->json([
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve payment methods.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Set default payment method
     */
    public function setDefault(Request $request, string $id): JsonResponse
    {
        $user = $request->user();

        if (!$user->stripe_customer_id) {
            return response()->json([
                'message' => 'Customer not found.',
            ], 404);
        }

        try {
            $this->stripeService->setDefaultPaymentMethod($user->stripe_customer_id, $id);

            return response()->json([
                'message' => 'Default payment method updated successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update default payment method.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove payment method
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        try {
            $this->stripeService->detachPaymentMethod($id);

            return response()->json([
                'message' => 'Payment method removed successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to remove payment method.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}


