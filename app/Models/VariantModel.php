<?php

namespace App\Models;

use CodeIgniter\Model;
use stdClass;

class VariantModel extends Model
{
    protected $table            = 'variants';
    protected $primaryKey       = 'variant_no';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'vehicle_no',
        'variant_model',
        'variant_price',
        'variant_price_month',
        'variant_isshowprice',
        'variant_isdefault',
        'variant_order',
        'variant_encode',
        'variant_encode_date',
        'variant_inactive',
        'variant_delete'
    ];

    /**
     * Get variant photos
     *
     * @param string|int $id
     * @return list<stdClass>
     */
    public function getVariantPhotos($id)
    {
        $sql = <<<SQL
        SELECT 
            a.photo_no,
            a.variant_filename,

            b.variant_no,
            b.variant_model,

            c.color_title,
            c.color_hex_value,

            d.vehicle_no,
            d.vehicle_title
        FROM photos a
        LEFT JOIN variants b ON a.variant_no = b.variant_no
        LEFT JOIN colors c ON a.color_no = c.color_no
        LEFT JOIN vehicles d ON b.variant_no = d.vehicle_no
        WHERE b.variant_no = :variant_no:
            AND a.variant_isprimary = 1
        ORDER BY a.variant_order ASC
        SQL;

        $query = $this->db->query($sql, [
            'variant_no' => $id
        ]);

        $result = $query->getResultObject();

        return $result;
    }

    /**
     * Show variant photo and its details
     *
     * @param string|int $id
     * @return list<stdClass>
     */
    public function getVariantPhotoDetails($id)
    {
        $sql = <<<SQL
        SELECT 
            a.photo_no,
            a.variant_filename,

            b.variant_no,
            b.variant_model,

            c.vehicle_no,
            c.vehicle_title,

            d.color_title,
            d.color_hex_value
        FROM photos a
        LEFT JOIN variants b ON a.variant_no = b.variant_no
        LEFT JOIN vehicles c ON  b.vehicle_no = c.vehicle_no
        LEFT JOIN colors d ON a.color_no = d.color_no
        WHERE a.photo_no = :photo_no:
        SQL;

        $query = $this->db->query($sql, [
            'photo_no' => $id
        ]);

        $result = $query->getRowObject();

        return $result;
    }
}
