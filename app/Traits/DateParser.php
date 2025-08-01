<?php

namespace App\Traits;

use Carbon\Carbon;

trait DateParser
{
    public $format = 'd-m-Y';
    public $datetimeFormat = 'd-m-Y H:i';
    public function parseDate($date)
    {
        return Carbon::parse($date)->format($this->format);
    }

    public function parseDatetime($date)
    {
        return Carbon::parse($date)->format($this->datetimeFormat);
    }
}
