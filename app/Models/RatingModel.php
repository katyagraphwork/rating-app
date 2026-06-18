<?php
namespace App\Models;
use CodeIgniter\Model;

class RatingModel extends Model {
    protected $table = 'rating'; // Проверь, что имя таблицы верное
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'description', 'user_id'];

    public function getRatings($user_id = null, $search = "", $per_page = 5) {
        $model = $this->like('name', $search, 'both');
        if ($user_id) $model = $model->where('user_id', $user_id);
        
        return $model->paginate($per_page, 'group1');
    }
}