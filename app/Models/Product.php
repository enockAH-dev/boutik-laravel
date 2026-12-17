<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model { protected $fillable = ['name', 'sku', 'buy_price', 'price', 'stock', 'alert_threshold']; }
