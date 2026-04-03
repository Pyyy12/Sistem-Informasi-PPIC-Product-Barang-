<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionPlan extends Model
{
    public function getEfficiencyAttribute() {
    if ($this->target_qty == 0) return 0;
    return ($this->actual_qty / $this->target_qty) * 100;
}
}
