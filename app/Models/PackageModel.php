<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table            = 'packages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'name', 'slug', 'category', 'duration', 'price', 'price_note',
        'description', 'inclusions', 'exclusions', 'itinerary',
        'image_main', 'image_2', 'image_3', 'image_4', 'image_5', 'image_6', 'image_7',
        'is_featured', 'is_active', 'sort_order', 'currency'
    ];

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',
        'name'        => 'required|min_length[3]|max_length[150]',
        'slug'        => 'required|is_unique[packages.slug,id,{id}]',
        'category'    => 'required|in_list[adventure,cultural,beach,nature,family]',
        'duration'    => 'required',
        'price'       => 'permit_empty|decimal',
        'description' => 'required',
    ];

    public function getActive(): array
    {
        return $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll();
    }

    public function getFeatured(int $limit = 6): array
    {
        return $this->where('is_active', 1)
                    ->where('is_featured', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->orderBy('id', 'DESC')
                    ->findAll($limit);
    }

    public function getBySlug(string $slug): ?array
    {
        return $this->where('is_active', 1)->where('slug', $slug)->first();
    }

    public function getByCategory(string $category): array
    {
        return $this->where('is_active', 1)
                    ->where('category', $category)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }

    public static function generateSlug(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        return trim($slug, '-');
    }
}
