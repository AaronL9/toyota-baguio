<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PhotoModel;
use App\Models\VariantsModel;
use App\Models\VehicleModel;
use CodeIgniter\HTTP\ResponseInterface;

class VehicleGallery extends AdminBaseController
{
    /**
     * Show Vehicle Gallery View
     *
     * @param string|int $id
     * @return void
     */
    public function index($id)
    {
        $model = model(VariantsModel::class);
        $vehicleModel = model(VehicleModel::class);

        // pretty_print($data['v']);

        // $data['cc'] = $model
        //     ->select('photos.variant_filename, variants.*, vehicles.vehicle_title')
        //     ->join('photos', 'variants.variant_no = photos.variant_no', 'left')
        //     ->join('vehicles', 'variants.vehicle_no = vehicles.vehicle_no', 'left')
        //     ->find($id);

        $data['cc'] = $vehicleModel->find($id);

        $data['gallery'] = $vehicleModel->getVehicleGallery($id);

        return view('admin/vehicle-gallery', $data);
    }

    /**
     * Upload Image for Vehicle Gallery
     * 
     * @param string|int $id
     *
     * @return string
     */
    public function create($id)
    {

        $validationRule = [
            'userfile' => [
                'label' => 'Image File',
                'rules' => [
                    'uploaded[userfile]',
                    'is_image[userfile]',
                    'mime_in[userfile,image/jpg,image/jpeg,image/gif,image/png,image/webp]',
                    'max_size[userfile,10000]',
                ],
            ],
        ];

        if (!$this->validateData([], $validationRule)) {
            $msg = $this->validator->getError('userfile');

            return redirect()
                ->back()
                ->with("userfile_error", $msg);
        }

        $img = $this->request->getFile('userfile');

        // 1. Delete existing files with same base name (any extension)
        foreach (glob(FCPATH . "img/gallery/{$id}.*") as $existingFile) {
            unlink($existingFile);
        }

        $photoModel = model(PhotoModel::class);

        if (!$img->hasMoved()) {
            $filetype = $img->getMimeType();
            $filename = "{$id}-{$img->getFilename()}.{$img->getExtension()}";
            $destDir = FCPATH . 'img/gallery';
            $img->move($destDir, $filename, true);

            $fullPath = $destDir . DIRECTORY_SEPARATOR . $filename;

            $photoModel->insert([
                'variant_no' => $id,
                'variant_filename' => $filename,
                'variant_filenameRaw' => $filename,
                'variant_path' => 'uploads/img/gallery',
                'variant_fullPath' => $fullPath,
                'variant_size' => $img->getSize(),
                'variant_type' => $filetype,
                'variant_isprimary' => 0,
            ]);

            return redirect()->to("/admin/vehicles/{$id}/gallery")->with('success', 'Image has been uploaded successfully');
        }

        return redirect()
            ->to("/admin/vehicles/{$id}/gallery")
            ->with("userfile_error", "The file has already been moved.");
    }
}
