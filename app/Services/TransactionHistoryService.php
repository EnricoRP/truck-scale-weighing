<?php

namespace App\Services;

use App\Models\TTransaction;
use App\Models\TTransactionDataHistory;
use App\Models\TTransactionHistory;
use Illuminate\Support\Facades\Auth;

class TransactionHistoryService
{
    /**
     * Mencatat riwayat perubahan ke `t_transactionhistory` dan snapshot sebelum edit ke `t_transaction_data_history`.
     */
    public function writeHistory(TTransaction $currentData, ?TTransaction $previousSnapshot, string $customReason = ''): bool
    {
        $reason = !empty($customReason) ? $customReason : $currentData->EditReason;

        $histCount = TTransactionHistory::where('TransactionID', $previousSnapshot?->TransactionID ?? $currentData->TransactionID)->count();

        $hist = new TTransactionHistory();
        $hist->TransactionID = $currentData->TransactionID;
        $hist->Sequence = $histCount + 1;
        $hist->Gross = $currentData->Gross;
        $hist->Tare = $currentData->Tare;
        $hist->Nett = $currentData->Nett;
        $hist->EditReason = $reason;
        $hist->EditReasonType = $currentData->EditReasonType;
        $hist->dtModified = date('Y-m-d H:i:s');
        if (Auth::check()) {
            $hist->UserModified = Auth::id();
        }
        $hist->save();

        if ($previousSnapshot === null) {
            return true;
        }

        $dataHistCount = TTransactionDataHistory::where('TransactionID', $previousSnapshot->TransactionID)->count();

        $dataHist = new TTransactionDataHistory();
        $dataHist->history_id = $hist->id;
        $dataHist->index = $dataHistCount + 1;
        $dataHist->id_index = $previousSnapshot->id;
        $dataHist->TransactionID = $previousSnapshot->TransactionID;
        $dataHist->TransactionDate = $previousSnapshot->TransactionDate;
        $dataHist->TransactionDateOut = $previousSnapshot->TransactionDateOut;
        $dataHist->Void = $previousSnapshot->Void;
        $dataHist->Status = $previousSnapshot->Status;
        $dataHist->TruckNo = $previousSnapshot->TruckNo;
        $dataHist->CompanyID = $previousSnapshot->CompanyID;
        $dataHist->MaterialID = $previousSnapshot->MaterialID;
        $dataHist->DriverName = $previousSnapshot->DriverName;
        $dataHist->EditReason = !empty($customReason) ? $customReason : $previousSnapshot->EditReason;
        $dataHist->EditReasonType = $previousSnapshot->EditReasonType;
        $dataHist->Remark1 = $previousSnapshot->Remark1;
        $dataHist->Remark2 = $previousSnapshot->Remark2;
        $dataHist->Gross = $previousSnapshot->Gross;
        $dataHist->Tare = $previousSnapshot->Tare;
        $dataHist->Nett = $previousSnapshot->Nett;
        $dataHist->dtRecord = $previousSnapshot->dtRecord;
        $dataHist->UserRecord = $previousSnapshot->UserRecord;
        $dataHist->dtModified = $previousSnapshot->dtModified;
        $dataHist->UserModified = $previousSnapshot->UserModified;
        if (Auth::check()) {
            $dataHist->user_id = Auth::id();
        }
        $dataHist->save();

        return true;
    }
}
