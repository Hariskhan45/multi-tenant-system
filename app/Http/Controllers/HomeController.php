<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SubmissionStatus;
use App\Enums\SubmissionType;
use App\Models\Registration\Payment;
use App\Models\Registration\Submission;
use App\Models\Registration\User;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __invoke()
    {
        $directorate = auth()->user()->directorate;

        $statistics = cache()->remember('statistics' . $directorate?->id, 60, function () use ($directorate) {
            $query = Submission::query();
            $financialQuery = Payment::where('payments.status', PaymentStatus::Done)
                ->join('submissions as sub', 'payments.submission_id', '=', 'sub.id');

            if ($directorate) {
                $query->where('directorate_id', $directorate->id);
                $financialQuery->where('sub.directorate_id', $directorate->id);
            }

            $submissionStatistics = (clone $query)->whereHas('payments', function ($query) {
                $query->where('status', PaymentStatus::Done);
            })->select('type', DB::raw('count(*) as count'))->groupBy('type')->get();

            $counts = $query
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get();

            $financialStatistics = $financialQuery->select('method', 'sub.type', DB::raw('SUM(price) as total_amount'))->groupBy('method', 'sub.type')
            ->get();

            return [
                'users' => User::count(),
                'total' => $counts->sum('count'),
                'pending' => $counts->filter(function ($item) {
                    return $item['status'] == SubmissionStatus::PendingApproval;
                })->sum('count'),
                'change_request' => $counts->filter(function ($item) {
                    return ($item['status'] == SubmissionStatus::ChangeRequest);
                })->sum('count'),
                'approved' => $counts->filter(function ($item) {
                    return ($item['status'] == SubmissionStatus::Approved);
                })->sum('count'),
                'rejected' => $counts->filter(function ($item) {
                    return ($item['status'] == SubmissionStatus::Rejected);
                })->sum('count'),
                'financial_statistics' => [
                    'total_amount' => $financialStatistics->sum('total_amount'),
                    'methods' => [
                        [
                            'method' => PaymentMethod::Tabadul,
                            'total_amount' => $financialStatistics->filter(function ($item) {
                                return $item['method'] == PaymentMethod::Tabadul;
                            })->sum('total_amount')
                        ],
                        [
                            'method' => PaymentMethod::Zaincash,
                            'total_amount' => $financialStatistics->filter(function ($item) {
                                return $item['method'] == PaymentMethod::Zaincash;
                            })->sum('total_amount')
                        ],
                        [
                            'method' => PaymentMethod::Jizdanik,
                            'total_amount' => $financialStatistics->filter(function ($item) {
                                return $item['method'] == PaymentMethod::Jizdanik;
                            })->sum('total_amount')
                        ],
                        [
                            'method' => PaymentMethod::EVoucher,
                            'total_amount' => $financialStatistics->filter(function ($item) {
                                return $item['method'] == PaymentMethod::EVoucher;
                            })->sum('total_amount')
                        ]
                    ],
                    'submission_types' => [
                        [
                          'type' => SubmissionType::HomeSchooler,
                            'total_amount' => $financialStatistics->filter(function ($item) {
                                return $item['type'] == (int) SubmissionType::HomeSchooler->value;
                            })->sum('total_amount'),
                            'total' => $submissionStatistics->filter(function ($item) {
                                return $item['type'] == SubmissionType::HomeSchooler;
                            })->sum('count'),
                        ],
                        [
                          'type' => SubmissionType::Retrograduate,
                            'total_amount' => $financialStatistics->filter(function ($item) {
                                return $item['type'] == (int) SubmissionType::Retrograduate->value;
                            })->sum('total_amount'),
                            'total' => $submissionStatistics->filter(function ($item) {
                                return $item['type'] == SubmissionType::Retrograduate;
                            })->sum('count'),
                        ],
                    ]
                ]
            ];
        });

        return view('home', [
            'statistics' => $statistics,
            'directorate' => $directorate,
        ]);
    }
}
