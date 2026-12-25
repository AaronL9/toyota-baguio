<?php

namespace App\Models;

use CodeIgniter\Model;

class VehiclesModel extends Model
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

    public function getVehiclePhotos()
    {
        $data = $this
            ->select(
                [
                    'vehicles.vehicle_title',
                    'vehicles.vehicle_tagline',
                    'photos.*, variants.*',
                ]
            )
            ->join("variants", "vehicles.vehicle_no = variants.vehicle_no", "left")
            ->join("photos", "photos.variant_no = variants.variant_no", "left")
            ->where([
                'vehicles.vehicle_delete' => 0,
                'vehicles.vehicle_inactive' => 0
            ])
            ->groupBy('vehicles.vehicle_no')
            ->orderBy('RAND()')
            ->findAll(4);

        return $data;
    }

    /**
     * Retrieve active vehicles with their default variants and primary photos.
     *
     * Retrieves vehicle details, category information, default variant,
     * and associated primary photo.
     *
     * Only active and non-deleted vehicles and variants are included.
     * Photos must be marked as primary and have a variant order of 1
     * or NULL.
     *
     * Results are grouped by vehicle and category.
     *
     * @return array<int, object> Vehicle records containing vehicle,
     *                            category, variant, and photo information.
     */
    public function getVehiclesWithPrimaryPhotos(): array
    {
        $sql = <<<SQL
            SELECT
                vehicles.vehicle_no,
                vehicles.vehicle_title,
                vehicles_category.cat_no,
                categories.cat_title,
                variants.variant_no,
                picture.variant_filename
            FROM vehicles_category
            LEFT JOIN vehicles ON vehicles.vehicle_no = vehicles_category.vehicle_no
            INNER JOIN categories ON categories.cat_no = vehicles_category.cat_no
            INNER JOIN variants ON variants.vehicle_no = vehicles.vehicle_no
            INNER JOIN (
                SELECT
                    p.photo_no,
                    p.variant_filename,
                    p.variant_no,
                    p.variant_order
                FROM photos p
                WHERE p.variant_isprimary = 1 AND ( p.variant_order = 1 OR p.variant_order IS NULL )
            ) picture ON picture.variant_no = variants.variant_no
            WHERE vehicles.vehicle_inactive = 0
              AND vehicles.vehicle_delete = 0
              AND variants.variant_inactive = 0
              AND variants.variant_delete = 0
              AND variants.variant_isdefault = 1
            GROUP BY
                vehicles.vehicle_no,
                vehicles_category.cat_no
            SQL;

        return $this->db->query($sql)->getResultObject();
    }
}
