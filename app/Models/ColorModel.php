<?php

namespace App\Models;

use CodeIgniter\Model;

class ColorModel extends Model
{
    protected $table            = 'colors';
    protected $primaryKey       = 'color_no';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        "color_title",
        "color_hex_value",
        "color_encode",
        "color_encode_date",
        "color_inactive",
        "color_delete"
    ];

    /**
     * Get colors
     */
    public function getColors()
    {
        $sql = <<<SQL
        SELECT * FROM colors
        WHERE color_delete = 0 
            AND color_inactive = 0
            AND color_title IS NOT NULL
            AND color_title != ''
        ORDER BY color_title ASC
        SQL;

        $query = $this->db->query($sql);

        return $query->getResultObject();
    }
}
