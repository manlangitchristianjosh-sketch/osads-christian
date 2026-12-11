<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FinancialReport extends Model
{
    protected $guarded = [];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}