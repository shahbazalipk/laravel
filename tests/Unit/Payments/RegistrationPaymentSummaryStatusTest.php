<?php

namespace Tests\Unit\Payments;

use App\Payments\Enums\RegistrationPaymentSummaryStatus;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RegistrationPaymentSummaryStatusTest extends TestCase
{
    #[Test]
    public function overpaid_is_labeled_as_excess_payment_and_counts_as_settled_paid(): void
    {
        $this->assertSame('Excess payment', RegistrationPaymentSummaryStatus::Overpaid->label());
        $this->assertTrue(RegistrationPaymentSummaryStatus::Overpaid->isSettledPaid());
        $this->assertTrue(RegistrationPaymentSummaryStatus::Paid->isSettledPaid());
        $this->assertFalse(RegistrationPaymentSummaryStatus::PartiallyPaid->isSettledPaid());
        $this->assertSame(
            ['paid', 'overpaid'],
            RegistrationPaymentSummaryStatus::settledPaidValues()
        );
    }
}
