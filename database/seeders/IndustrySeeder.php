<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Industry;

class IndustrySeeder extends Seeder
{
    public function run()
    {
        $industries = [
            ['name_en' => 'Industrial', 'name_ar' => 'الصناعي', 'slug' => 'industrial', 'icon' => 'factory', 'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['name_en' => 'Commercial', 'name_ar' => 'التجاري', 'slug' => 'commercial', 'icon' => 'shopping-bag', 'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['name_en' => 'Construction', 'name_ar' => 'المقاولات', 'slug' => 'construction', 'icon' => 'hard-hat', 'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['name_en' => 'Technology', 'name_ar' => 'التكنولوجيا', 'slug' => 'technology', 'icon' => 'cpu', 'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['name_en' => 'Healthcare', 'name_ar' => 'الرعاية الصحية', 'slug' => 'healthcare', 'icon' => 'heart-pulse', 'image' => 'https://images.unsplash.com/photo-1538108149393-fbbd81895907?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['name_en' => 'Education', 'name_ar' => 'التعليم', 'slug' => 'education', 'icon' => 'graduation-cap', 'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['name_en' => 'Logistics', 'name_ar' => 'اللوجستيات', 'slug' => 'logistics', 'icon' => 'truck', 'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'],
            ['name_en' => 'Services', 'name_ar' => 'الخدمي', 'slug' => 'services', 'icon' => 'briefcase', 'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'],
        ];

        foreach ($industries as $index => $ind) {
            Industry::create(array_merge($ind, ['order' => $index + 1, 'is_active' => true]));
        }
    }
}
