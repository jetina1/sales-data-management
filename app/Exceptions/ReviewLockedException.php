<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewLockedException extends Exception
{
    public function __construct(
        public readonly ?string $reviewerName = null,
        string $message = 'This item is currently being reviewed by another user.',
    ) {
        parent::__construct($message);
    }

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->getMessage(),
                'reviewer_name' => $this->reviewerName,
            ], 409);
        }

        return redirect()->back()->with('error', $this->getMessage());
    }
}
