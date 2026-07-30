<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    use JsonApiResponse;

    public function __invoke()
    {
        try {
            $total = Transaction::query()->where("transaction_type", "outbound")->sum('total_price');
            $monthly_income = Transaction::query()->where("transaction_type", "outbound")->whereMonth('transaction_date', ">=",  now()->month)->sum('total_price');
            $monthly_expenses = Transaction::query()->where("transaction_type", "inbound")->whereMonth('transaction_date', ">=",  now()->month)->sum('total_price');
            $profit = Transaction::query()->where("transaction_type", "outbound")->sum('total_price') - Transaction::query()->where("transaction_type", "inbound")->sum('total_price');

            $data = [
                "total" => $total,
                "monthly_income" => $monthly_income,
                "monthly_expenses" => $monthly_expenses,
                "profit" => $profit
            ];

            return $this->success($data, 'Berhasil mendapatkan data dashboard', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : ' . $e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
