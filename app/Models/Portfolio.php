<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Portfolio extends Model {
    protected $guarded = ['id'];
    protected function casts(): array {return ['published'=>'boolean','featured'=>'boolean','work_date'=>'date:Y-m-d'];}
    public function service() {return $this->belongsTo(Service::class);}
    public function images() {return $this->hasMany(PortfolioImage::class);}
}
