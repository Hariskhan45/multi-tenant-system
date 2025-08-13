<?php

namespace App\Enums;

use Illuminate\Support\Arr;

enum SubmissionStatus: int
{
    case WaitingDocuments   = 1;
    case WaitingPayment     = 2;
    case PendingApproval    = 3;
    case ChangeRequest      = 4;
    case Rejected           = 5;
    case Approved           = 6;
    case ApprovedVersion    = 7; // Only used temporarly for approve version, and will store in DB as Approved


    public function getLabel($value = null): string
    {
        return match ($this) {
            self::WaitingDocuments  => __('enum.submission_status.waiting_documents', [], $value),
            self::WaitingPayment    => __('enum.submission_status.waiting_payments', [], $value),
            self::PendingApproval   => __('enum.submission_status.pending_approval', [], $value),
            self::ChangeRequest     => __('enum.submission_status.change_request', [], $value),
            self::Rejected          => __('enum.submission_status.rejected', [], $value),
            self::Approved          => __('enum.submission_status.approved', [], $value),
            self::ApprovedVersion   => __('enum.submission_status.approved_version', [], $value),
        };
    }

    public function getString(): string
    {
        return match ($this) {
            self::WaitingDocuments  => 'WaitingDocuments',
            self::WaitingPayment    => 'WaitingPayment',
            self::PendingApproval   => 'PendingApproval',
            self::ChangeRequest     => 'ChangeRequest',
            self::Rejected          => 'Rejected',
            self::Approved          => 'Approved',
            self::ApprovedVersion   => 'ApprovedVersion',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::WaitingDocuments  => 'yellow',
            self::WaitingPayment    => 'orange',
            self::PendingApproval   => 'lime',
            self::ChangeRequest     => 'orange',
            self::Rejected          => 'red',
            self::Approved          => 'green',
            self::ApprovedVersion   => 'green',
        };
    }

    public static function getFilterableOptions(): array
    {
        return collect(self::cases())
            ->filter(fn ($status) => $status != self::ApprovedVersion)
            ->mapWithKeys(fn ($status) => [$status->value => $status->getLabel()])
            ->toArray();
    }

    public function canChange(): bool
    {
        return $this == self::PendingApproval;
    }
}
