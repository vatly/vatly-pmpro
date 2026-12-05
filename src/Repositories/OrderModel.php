<?php

declare(strict_types=1);

namespace Vatly\PMPro\Repositories;

use Vatly\Fluent\Contracts\OrderInterface;

/**
 * Read-model wrapper around a row in `pmpro_membership_orders`.
 *
 * Vatly amounts are stored in PMPro orders as decimal totals (matching PMPro's
 * `total`/`subtotal` columns); we round-trip to minor units via Money helpers in the
 * repository when comparing against fluent payloads.
 */
class OrderModel implements OrderInterface {

	public const GATEWAY = 'vatly';

	public function __construct(
		public int $id,
		public int $userId,
		public int $membershipLevelId,
		public string $code,
		public string $vatlyId,
		public string $status,
		public int $total,
		public int $subtotal,
		public int $tax,
		public string $currency,
		public ?string $invoiceNumber,
		public ?string $paymentMethod,
		public ?string $subscriptionTransactionId,
		public bool $testmode = false,
	) {}

	public function getVatlyId(): string {
		return $this->vatlyId;
	}

	public function getStatus(): string {
		return $this->status;
	}

	public function getInvoiceNumber(): ?string {
		return $this->invoiceNumber;
	}

	public function getTotal(): int {
		return $this->total;
	}

	public function getCurrency(): string {
		return $this->currency;
	}

	public function getPaymentMethod(): ?string {
		return $this->paymentMethod;
	}

	public function isPaid(): bool {
		return $this->status === 'success';
	}

	/**
	 * Test vs live, mirrored from PMPro's own per-order `gateway_environment`
	 * (`sandbox` = test) — frozen when the order row was written from the Vatly
	 * webhook, so it reflects the record's mode rather than the current global
	 * PMPro environment setting.
	 */
	public function isTestmode(): bool {
		return $this->testmode;
	}
}
