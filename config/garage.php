<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Tax Rate
    |--------------------------------------------------------------------------
    |
    | Thuế suất VAT mặc định (%) áp dụng khi tạo hóa đơn mới.
    |
    */
    'default_tax_rate' => (float) env('GARAGE_DEFAULT_TAX_RATE', 10.0),
];
