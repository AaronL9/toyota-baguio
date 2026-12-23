<?php

namespace App\Models;

use CodeIgniter\Model;
use stdClass;

class VehicleModel extends Model
{
    protected $table            = 'vehicles';
    protected $primaryKey       = 'vehicle_no';
    protected $returnType       = 'object';
    protected $allowedFields    = [
        "vcat_no",
        "vehicle_title",
        "vehicle_tagline",
        "vehicle_encode",
        "vehicle_encode_date",
        "vehicle_inactive",
        "vehicle_delete"
    ];

    /**
     * Query Vehicle Gallery
     *
     * @param string|int $vehicle_no
     * 
     * @return list<stdClass>
     */
    public function getVehicleGallery($vehicle_no)
    {
        $sql = <<<SQL
        SELECT
            photos.photo_no,
            photos.variant_filename,
            
            variants.variant_no,
            variants.variant_model,
            
            vehicles.vehicle_no,
            vehicles.vehicle_title
        FROM photos
        LEFT JOIN variants ON variants.variant_no = photos.variant_no
        LEFT JOIN vehicles ON vehicles.vehicle_no = variants.vehicle_no
        WHERE variants.vehicle_no = :vehicle_no: 
            AND photos.variant_isprimary = 0;
        SQL;

        $query = $this->db->query($sql, [
            'vehicle_no' => $vehicle_no
        ]);

        $result = $query->getResultObject();

        return $result;
    }
}
