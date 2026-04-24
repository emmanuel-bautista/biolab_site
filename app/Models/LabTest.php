<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'slug', 'price', 'processing_time', 'short_description', 'description', 'preparation_instructions', 'contraindications', 'featured_image', 'category', 'is_active'])]
class LabTest extends Model
{
    //
}
