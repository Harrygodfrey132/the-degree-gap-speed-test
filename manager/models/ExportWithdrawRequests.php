<?php

class ExportWithdrawRequests extends Export
{

    public function __construct(int $langId, int $exportId = 0)
    {
        $this->type = static::WITHDRAW_REQUESTS;
        parent::__construct($langId, $exportId);
    }

    public function getFields(): array
    {
        $this->headers = [
            'withdrawal_id' => Label::getLabel('LBL_ID'),
            'user_name' => Label::getLabel('LBL_USER'),
            'user_email' => Label::getLabel('LBL_EMAIL'),
            'withdrawal_transaction_fee' => Label::getLabel('LBL_TXN_FEE'),
            'withdrawal_amount' => Label::getLabel('LBL_AMOUNT'),
            'withdrawal_request_date' => Label::getLabel('LBL_DATE'),
            'withdrawal_status' => Label::getLabel('LBL_STATUS'),
            'withdrawal_comments' => Label::getLabel('LBL_COMMENTS'),
            'withdrawal_paypal_email_id' => Label::getLabel('LBL_PAYPAL_EMAIL'),
            'withdrawal_bank' => Label::getLabel('LBL_BANK'),
            'withdrawal_account_holder_name' => Label::getLabel('LBL_ACCOUNT_HOLDER'),
            'withdrawal_account_number' => Label::getLabel('LBL_ACCOUNT_NUMBER'),
            'withdrawal_ifc_swift_code' => Label::getLabel('LBL_IFSC/SWIFT'),
            'withdrawal_bank_address' => Label::getLabel('LBL_ADDRESS'),
        ];
        return [
            'user_first_name', 'user_last_name', 'user_email', 'withdrawal_id',
            'withdrawal_transaction_fee', 'withdrawal_amount', 'withdrawal_comments',
            'withdrawal_request_date', 'withdrawal_status', 'withdrawal_paypal_email_id',
            'withdrawal_bank', 'withdrawal_account_holder_name', 'withdrawal_account_number',
            'withdrawal_ifc_swift_code', 'withdrawal_bank_address',
        ];
    }

    public function writeData($fh, $rs): int
    {
        $count = 0;
        fputcsv($fh, array_values($this->headers));
        while ($row = FatApp::getDb()->fetch($rs)) {
            fputcsv($fh, [
                'withdrawal_id' => WithdrawRequest::formatRequestNumber($row["withdrawal_id"]),
                'user_name' => $row["user_first_name"] . ' ' . $row["user_last_name"],
                'user_email' => $row["user_email"],
                'withdrawal_transaction_fee' => MyUtility::formatMoney($row['withdrawal_transaction_fee']),
                'withdrawal_amount' => MyUtility::formatMoney($row['withdrawal_amount']),
                'withdrawal_request_date' => MyDate::formatDate($row['withdrawal_request_date']),
                'withdrawal_status' => WithdrawRequest::getStatuses($row['withdrawal_status']),
                'withdrawal_comments' => $row['withdrawal_comments'],
                'withdrawal_paypal_email_id' => $row['withdrawal_paypal_email_id'],
                'withdrawal_bank' => $row['withdrawal_bank'],
                'withdrawal_account_holder_name' => $row['withdrawal_account_holder_name'],
                'withdrawal_account_number' => $row['withdrawal_account_number'],
                'withdrawal_ifc_swift_code' => $row['withdrawal_ifc_swift_code'],
                'withdrawal_bank_address' => $row['withdrawal_bank_address'],
            ]);
            $count++;
        }
        return $count;
    }

    public static function formatFilter(array $filters): array
    {
        $row = [];
        foreach ($filters as $key => $value) {
            switch ($key) {
                case 'status':
                    $filters[$key] = WithdrawRequest::getStatuses($value);
                    break;
                case 'minprice':
                case 'maxprice':
                    $filters[$key] = MyUtility::formatMoney($value);
                    break;
                case 'date_from':
                case 'date_to':
                    $filters[$key] = MyDate::formatDate($value, 'Y-m-d');
            }
            $label = ucwords(str_replace("_", " ", $key));
            array_push($row, $label . ': ' . $filters[$key]);
        }
        return $row;
    }

}
