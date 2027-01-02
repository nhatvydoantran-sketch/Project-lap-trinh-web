<?php

namespace Modules\CRM\Http\Controllers;

use Illuminate\View\View;

class QualificationController
{
    public function show(int $lead): View
    {
        // Chưa có bảng crm_leads và model Lead. Khi có, thay null bằng truy vấn lead
        // trong phạm vi người dùng và trả 404 nếu không thuộc phạm vi đó.
        return view('crm::qualification.show', [
            'lead' => null,
            'histories' => [],
        ]);
    }
}
