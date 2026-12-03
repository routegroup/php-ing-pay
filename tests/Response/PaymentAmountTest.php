<?php

declare(strict_types=1);

namespace Routegroup\IngPay\Tests\Response;

use Routegroup\IngPay\Http\Response as HttpResponse;
use Routegroup\IngPay\Response\CancelPaymentResponse;
use Routegroup\IngPay\Response\GetPaymentResponse;

/**
 * The gateway moved `amount` on the payment endpoints from a JSON number to a
 * JSON string, still counted in the smallest unit of the currency. The declared
 * type keeps the package's side of that seam an int either way.
 */
function paymentBody(int|string $amount): string
{
    return json_encode([
        'id' => '00000000-0000-4000-8000-000000000001',
        'url' => 'https://paywall.sandbox.pay.ing.pl/s/ev3rBoIc3v',
        'serviceId' => '00000000-0000-4000-8000-000000000002',
        'orderId' => 'WIDGET-5eed3399',
        'title' => '',
        'simp' => '',
        'amount' => $amount,
        'currency' => 'PLN',
        'status' => 'cancelled',
        'isActive' => true,
        'validTo' => null,
        'created' => 1793091700,
        'modified' => 1793091786,
        'isGenerated' => false,
        'isUsed' => false,
        'usedAt' => null,
        'isConfirmVisited' => false,
        'confirmVisitedAt' => null,
        'returnUrl' => 'https://example.test/return',
        'failureReturnUrl' => 'https://example.test/failure',
        'successReturnUrl' => 'https://example.test/success',
        'notificationUrl' => 'https://example.test/notify',
        'customer' => ['firstName' => 'Jan', 'lastName' => 'Kowalski'],
        'transactions' => [],
    ], JSON_THROW_ON_ERROR);
}

it('reads the amount a cancel answers with as grosze', function (int|string $amount): void {
    $response = new CancelPaymentResponse(new HttpResponse(200, paymentBody($amount)));

    expect($response->amount)->toBe(10000);
})->with([10000, '10000']);

it('reads the amount a payment answers with as grosze', function (int|string $amount): void {
    $response = new GetPaymentResponse(new HttpResponse(200, paymentBody($amount)));

    expect($response->amount)->toBe(10000);
})->with([10000, '10000']);

it('hands the amount on as a number, whichever the gateway sent', function (): void {
    $response = new CancelPaymentResponse(new HttpResponse(200, paymentBody('10000')));

    expect($response->toArray()['amount'])->toBe(10000);
});
